<?php
/**
 * Booking System for Meditation Classes
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class MeditationBookingSystem {
    
    public function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // AJAX hooks for booking functionality
        add_action('wp_ajax_book_class', array($this, 'book_class'));
        add_action('wp_ajax_nopriv_book_class', array($this, 'book_class'));
        
        add_action('wp_ajax_get_available_slots', array($this, 'get_available_slots'));
        add_action('wp_ajax_nopriv_get_available_slots', array($this, 'get_available_slots'));
        
        add_action('wp_ajax_cancel_booking', array($this, 'cancel_booking'));
        
        // Add booking shortcodes
        add_shortcode('class_booking_form', array($this, 'booking_form_shortcode'));
        add_shortcode('class_calendar', array($this, 'calendar_shortcode'));
        
        // Add booking meta box to class posts
        add_action('add_meta_boxes', array($this, 'add_booking_meta_box'));
        add_action('save_post', array($this, 'save_booking_meta'));
    }
    
    public function book_class() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $class_id = intval($_POST['class_id']);
        $date = sanitize_text_field($_POST['date']);
        $time = sanitize_text_field($_POST['time']);
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $phone = sanitize_text_field($_POST['phone']);
        
        // Check if slot is still available
        if (!$this->is_slot_available($class_id, $date, $time)) {
            wp_send_json_error(['message' => 'This time slot is no longer available']);
        }
        
        // Check class capacity
        $capacity = get_post_meta($class_id, '_class_capacity', true) ?: 20;
        $current_bookings = $this->get_bookings_count($class_id, $date, $time);
        
        if ($current_bookings >= $capacity) {
            wp_send_json_error(['message' => 'Class is full']);
        }
        
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_class_bookings';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'class_id' => $class_id,
                'date' => $date,
                'time' => $time,
                'customer_name' => $name,
                'customer_email' => $email,
                'customer_phone' => $phone,
                'status' => 'pending',
                'created_at' => current_time('mysql')
            ),
            array('%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s')
        );
        
        if ($result !== false) {
            $booking_id = $wpdb->insert_id;
            
            // Send confirmation email
            $this->send_booking_notification($booking_id);
            
            wp_send_json_success([
                'booking_id' => $booking_id,
                'message' => 'Booking request submitted successfully!'
            ]);
        } else {
            wp_send_json_error(['message' => 'Failed to create booking']);
        }
    }
    
    public function get_available_slots() {
        $class_id = intval($_POST['class_id']);
        $date = sanitize_text_field($_POST['date']);
        
        // Get class schedule
        $schedule = get_post_meta($class_id, '_class_schedule', true);
        
        if (!$schedule) {
            // Default schedule
            $schedule = array(
                'monday' => array('09:00', '18:00'),
                'tuesday' => array('09:00', '18:00'),
                'wednesday' => array('09:00', '18:00'),
                'thursday' => array('09:00', '18:00'),
                'friday' => array('09:00', '18:00'),
                'saturday' => array('10:00', '16:00'),
                'sunday' => array('10:00', '16:00')
            );
        }
        
        $day_of_week = strtolower(date('l', strtotime($date)));
        
        if (!isset($schedule[$day_of_week])) {
            wp_send_json_success(['slots' => []]);
            return;
        }
        
        // Generate time slots (every hour)
        $start_time = $schedule[$day_of_week][0];
        $end_time = $schedule[$day_of_week][1];
        
        $slots = array();
        $current = strtotime($start_time);
        $end = strtotime($end_time);
        
        while ($current < $end) {
            $slot_time = date('H:i', $current);
            
            // Check if slot is available
            if ($this->is_slot_available($class_id, $date, $slot_time)) {
                $capacity = get_post_meta($class_id, '_class_capacity', true) ?: 20;
                $booked = $this->get_bookings_count($class_id, $date, $slot_time);
                $available = $capacity - $booked;
                
                $slots[] = array(
                    'time' => $slot_time,
                    'display_time' => date('g:i A', $current),
                    'available' => $available,
                    'capacity' => $capacity
                );
            }
            
            $current = strtotime('+1 hour', $current);
        }
        
        wp_send_json_success(['slots' => $slots]);
    }
    
    private function is_slot_available($class_id, $date, $time) {
        // Check if date/time is in the future
        $slot_datetime = strtotime($date . ' ' . $time);
        if ($slot_datetime <= time()) {
            return false;
        }
        
        // Check if instructor is available (simplified)
        return true;
    }
    
    private function get_bookings_count($class_id, $date, $time) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_class_bookings';
        
        $count = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE class_id = %d AND date = %s AND time = %s AND status != 'cancelled'",
            $class_id, $date, $time
        ));
        
        return intval($count);
    }
    
    public function cancel_booking() {
        if (!is_user_logged_in()) {
            wp_send_json_error(['message' => 'Please log in to cancel booking']);
        }
        
        $booking_id = intval($_POST['booking_id']);
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'meditation_class_bookings';
        
        // Get booking details
        $booking = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $booking_id
        ));
        
        if (!$booking) {
            wp_send_json_error(['message' => 'Booking not found']);
        }
        
        // Check cancellation policy (24 hours before class)
        $class_datetime = strtotime($booking->date . ' ' . $booking->time);
        $cancellation_deadline = $class_datetime - (24 * 60 * 60);
        
        if (time() > $cancellation_deadline) {
            wp_send_json_error(['message' => 'Cancellation deadline has passed (24 hours before class)']);
        }
        
        // Update booking status
        $result = $wpdb->update(
            $table_name,
            array('status' => 'cancelled'),
            array('id' => $booking_id),
            array('%s'),
            array('%d')
        );
        
        if ($result !== false) {
            // Process refund if payment was made
            // This would integrate with your payment processor
            
            wp_send_json_success(['message' => 'Booking cancelled successfully']);
        } else {
            wp_send_json_error(['message' => 'Failed to cancel booking']);
        }
    }
    
    public function booking_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'class_id' => 0,
            'show_calendar' => true
        ), $atts);
        
        ob_start();
        ?>
        <div class="booking-form-container">
            <div class="booking-steps">
                <div class="step active" data-step="1">
                    <span class="step-number">1</span>
                    <span class="step-label">Select Date & Time</span>
                </div>
                <div class="step" data-step="2">
                    <span class="step-number">2</span>
                    <span class="step-label">Your Details</span>
                </div>
                <div class="step" data-step="3">
                    <span class="step-number">3</span>
                    <span class="step-label">Payment</span>
                </div>
            </div>
            
            <!-- Step 1: Date & Time Selection -->
            <div class="booking-step step-1 active">
                <h3>Select Your Preferred Date & Time</h3>
                
                <div class="date-selector">
                    <input type="date" id="booking-date" min="<?php echo date('Y-m-d'); ?>" max="<?php echo date('Y-m-d', strtotime('+30 days')); ?>">
                </div>
                
                <div class="time-slots" id="available-slots">
                    <p>Please select a date to see available times.</p>
                </div>
                
                <button class="btn btn-primary" id="continue-to-details" disabled>Continue to Details</button>
            </div>
            
            <!-- Step 2: Customer Details -->
            <div class="booking-step step-2">
                <h3>Your Information</h3>
                
                <form class="booking-details-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_name">Full Name *</label>
                            <input type="text" id="customer_name" name="customer_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="customer_email">Email Address *</label>
                            <input type="email" id="customer_email" name="customer_email" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="customer_phone">Phone Number</label>
                            <input type="tel" id="customer_phone" name="customer_phone">
                        </div>
                        
                        <div class="form-group">
                            <label for="experience_level">Experience Level</label>
                            <select id="experience_level" name="experience_level">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="special_requirements">Special Requirements or Notes</label>
                        <textarea id="special_requirements" name="special_requirements" rows="3"></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="back-to-datetime">Back</button>
                        <button type="button" class="btn btn-primary" id="continue-to-payment">Continue to Payment</button>
                    </div>
                </form>
            </div>
            
            <!-- Step 3: Payment -->
            <div class="booking-step step-3">
                <h3>Complete Your Booking</h3>
                
                <div class="booking-summary">
                    <h4>Booking Summary</h4>
                    <div class="summary-item">
                        <span>Class:</span>
                        <span id="summary-class-name"></span>
                    </div>
                    <div class="summary-item">
                        <span>Date:</span>
                        <span id="summary-date"></span>
                    </div>
                    <div class="summary-item">
                        <span>Time:</span>
                        <span id="summary-time"></span>
                    </div>
                    <div class="summary-item total">
                        <span>Total:</span>
                        <span id="summary-total"></span>
                    </div>
                </div>
                
                <?php echo do_shortcode('[meditation_payment_form type="class" item_id="' . $atts['class_id'] . '" amount="25"]'); ?>
                
                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" id="back-to-details">Back</button>
                </div>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            let selectedDate = '';
            let selectedTime = '';
            let selectedSlot = null;
            
            // Date selection
            $('#booking-date').on('change', function() {
                selectedDate = $(this).val();
                loadAvailableSlots(selectedDate);
            });
            
            function loadAvailableSlots(date) {
                $.ajax({
                    url: meditation_ajax.ajax_url,
                    type: 'POST',
                    data: {
                        action: 'get_available_slots',
                        class_id: <?php echo $atts['class_id']; ?>,
                        date: date,
                        nonce: meditation_ajax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            displayTimeSlots(response.data.slots);
                        } else {
                            $('#available-slots').html('<p>No available times for this date.</p>');
                        }
                    }
                });
            }
            
            function displayTimeSlots(slots) {
                if (slots.length === 0) {
                    $('#available-slots').html('<p>No available times for this date.</p>');
                    return;
                }
                
                let html = '<div class="time-slots-grid">';
                slots.forEach(function(slot) {
                    html += `
                        <div class="time-slot" data-time="${slot.time}">
                            <div class="slot-time">${slot.display_time}</div>
                            <div class="slot-availability">${slot.available}/${slot.capacity} available</div>
                        </div>
                    `;
                });
                html += '</div>';
                
                $('#available-slots').html(html);
                
                // Add click handlers for time slots
                $('.time-slot').on('click', function() {
                    $('.time-slot').removeClass('selected');
                    $(this).addClass('selected');
                    selectedTime = $(this).data('time');
                    selectedSlot = $(this);
                    $('#continue-to-details').prop('disabled', false);
                });
            }
            
            // Step navigation
            $('#continue-to-details').on('click', function() {
                showStep(2);
            });
            
            $('#back-to-datetime').on('click', function() {
                showStep(1);
            });
            
            $('#continue-to-payment').on('click', function() {
                // Validate form
                if (!$('#customer_name').val() || !$('#customer_email').val()) {
                    alert('Please fill in required fields');
                    return;
                }
                
                // Update summary
                updateBookingSummary();
                showStep(3);
            });
            
            $('#back-to-details').on('click', function() {
                showStep(2);
            });
            
            function showStep(stepNumber) {
                $('.booking-step').removeClass('active');
                $('.step').removeClass('active');
                
                $(`.booking-step.step-${stepNumber}`).addClass('active');
                $(`.step[data-step="${stepNumber}"]`).addClass('active');
            }
            
            function updateBookingSummary() {
                $('#summary-class-name').text('<?php echo get_the_title($atts["class_id"]); ?>');
                $('#summary-date').text(new Date(selectedDate).toLocaleDateString());
                $('#summary-time').text(selectedSlot.find('.slot-time').text());
                $('#summary-total').text('$25.00');
            }
        });
        </script>
        <?php
        return ob_get_clean();
    }
    
    public function add_booking_meta_box() {
        add_meta_box(
            'class-booking-settings',
            'Booking Settings',
            array($this, 'booking_meta_box_callback'),
            'meditation_class'
        );
    }
    
    public function booking_meta_box_callback($post) {
        wp_nonce_field('save_booking_meta', 'booking_meta_nonce');
        
        $capacity = get_post_meta($post->ID, '_class_capacity', true) ?: 20;
        $schedule = get_post_meta($post->ID, '_class_schedule', true);
        
        echo '<table class="form-table">';
        echo '<tr><th><label for="class_capacity">Class Capacity</label></th>';
        echo '<td><input type="number" id="class_capacity" name="class_capacity" value="' . esc_attr($capacity) . '" min="1" max="50" /></td></tr>';
        echo '</table>';
    }
    
    public function save_booking_meta($post_id) {
        if (!isset($_POST['booking_meta_nonce']) || !wp_verify_nonce($_POST['booking_meta_nonce'], 'save_booking_meta')) {
            return;
        }
        
        if (isset($_POST['class_capacity'])) {
            update_post_meta($post_id, '_class_capacity', sanitize_text_field($_POST['class_capacity']));
        }
    }
    
    private function send_booking_notification($booking_id) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_class_bookings';
        $booking = $wpdb->get_row($wpdb->prepare(
            "SELECT * FROM $table_name WHERE id = %d",
            $booking_id
        ));
        
        if (!$booking) return;
        
        $class_title = get_the_title($booking->class_id);
        $class_date = date('F j, Y', strtotime($booking->date));
        $class_time = date('g:i A', strtotime($booking->time));
        
        $subject = 'Meditation Class Booking Request - ' . $class_title;
        $message = "
        <html>
        <body>
            <h2>Booking Request Received</h2>
            <p>Dear {$booking->customer_name},</p>
            <p>Thank you for your interest in our meditation classes. We have received your booking request for:</p>
            <ul>
                <li><strong>Class:</strong> {$class_title}</li>
                <li><strong>Date:</strong> {$class_date}</li>
                <li><strong>Time:</strong> {$class_time}</li>
            </ul>
            <p>We will confirm your booking and send payment details shortly.</p>
            <p>Namaste,<br>The Meditation Sanctuary Team</p>
        </body>
        </html>
        ";
        
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>'
        );
        
        wp_mail($booking->customer_email, $subject, $message, $headers);
    }
}

// Initialize booking system
new MeditationBookingSystem();

// Create bookings table on theme activation
function create_meditation_class_bookings_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'meditation_class_bookings';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        class_id int(11) NOT NULL,
        date date NOT NULL,
        time time NOT NULL,
        customer_name varchar(255) NOT NULL,
        customer_email varchar(255) NOT NULL,
        customer_phone varchar(20),
        experience_level varchar(50) DEFAULT 'beginner',
        special_requirements text,
        status varchar(50) DEFAULT 'pending',
        payment_status varchar(50) DEFAULT 'pending',
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY class_id (class_id),
        KEY date (date),
        KEY customer_email (customer_email)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

add_action('after_switch_theme', 'create_meditation_class_bookings_table');
?>