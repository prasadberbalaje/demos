<?php
/**
 * Payment Gateway Integration
 * Handles Stripe payments for class bookings and memberships
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Load Stripe PHP SDK (you would install via Composer in production)
// require_once get_template_directory() . '/vendor/stripe/stripe-php/init.php';

class MeditationPaymentGateway {
    
    private $stripe_secret_key;
    private $stripe_publishable_key;
    
    public function __construct() {
        // Set your Stripe keys (use environment variables in production)
        $this->stripe_secret_key = 'sk_test_your_stripe_secret_key_here';
        $this->stripe_publishable_key = 'pk_test_your_stripe_publishable_key_here';
        
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // AJAX hooks for payment processing
        add_action('wp_ajax_create_payment_intent', array($this, 'create_payment_intent'));
        add_action('wp_ajax_nopriv_create_payment_intent', array($this, 'create_payment_intent'));
        
        add_action('wp_ajax_process_payment_success', array($this, 'process_payment_success'));
        add_action('wp_ajax_nopriv_process_payment_success', array($this, 'process_payment_success'));
        
        add_action('wp_ajax_create_subscription', array($this, 'create_subscription'));
        add_action('wp_ajax_nopriv_create_subscription', array($this, 'create_subscription'));
        
        add_action('wp_ajax_apply_discount_code', array($this, 'apply_discount_code'));
        add_action('wp_ajax_nopriv_apply_discount_code', array($this, 'apply_discount_code'));
        
        // Add payment shortcodes
        add_shortcode('meditation_payment_form', array($this, 'payment_form_shortcode'));
        add_shortcode('membership_plans', array($this, 'membership_plans_shortcode'));
    }
    
    public function create_payment_intent() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $amount = intval($_POST['amount']); // Amount in cents
        $currency = sanitize_text_field($_POST['currency']) ?: 'usd';
        
        try {
            // In production, use the Stripe PHP SDK
            /*
            \Stripe\Stripe::setApiKey($this->stripe_secret_key);
            
            $intent = \Stripe\PaymentIntent::create([
                'amount' => $amount,
                'currency' => $currency,
                'payment_method_types' => ['card'],
                'metadata' => [
                    'site_name' => get_bloginfo('name'),
                    'user_ip' => $_SERVER['REMOTE_ADDR'],
                    'timestamp' => time()
                ]
            ]);
            
            wp_send_json_success([
                'client_secret' => $intent->client_secret
            ]);
            */
            
            // Simulation for demo purposes
            $client_secret = 'pi_demo_' . uniqid() . '_secret_demo';
            
            wp_send_json_success([
                'client_secret' => $client_secret
            ]);
            
        } catch (Exception $e) {
            wp_send_json_error([
                'message' => 'Payment initialization failed: ' . $e->getMessage()
            ]);
        }
    }
    
    public function process_payment_success() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $payment_intent_id = sanitize_text_field($_POST['payment_intent_id']);
        $customer_name = sanitize_text_field($_POST['customer_name']);
        $customer_email = sanitize_email($_POST['customer_email']);
        $customer_phone = sanitize_text_field($_POST['customer_phone']);
        $item_type = sanitize_text_field($_POST['item_type']);
        $item_id = intval($_POST['item_id']);
        $amount = intval($_POST['amount']);
        
        // Save booking to database
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_bookings';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'payment_intent_id' => $payment_intent_id,
                'customer_name' => $customer_name,
                'customer_email' => $customer_email,
                'customer_phone' => $customer_phone,
                'item_type' => $item_type,
                'item_id' => $item_id,
                'amount' => $amount,
                'status' => 'confirmed',
                'booking_date' => current_time('mysql'),
                'created_at' => current_time('mysql')
            ),
            array('%s', '%s', '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s')
        );
        
        if ($result !== false) {
            // Send confirmation email
            $this->send_booking_confirmation($customer_email, $customer_name, $payment_intent_id);
            
            wp_send_json_success([
                'message' => 'Booking confirmed successfully'
            ]);
        } else {
            wp_send_json_error([
                'message' => 'Failed to save booking'
            ]);
        }
    }
    
    public function create_subscription() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $plan_id = sanitize_text_field($_POST['plan_id']);
        $customer_name = sanitize_text_field($_POST['customer_name']);
        $customer_email = sanitize_email($_POST['customer_email']);
        
        try {
            // In production, create Stripe subscription
            /*
            \Stripe\Stripe::setApiKey($this->stripe_secret_key);
            
            // Create customer
            $customer = \Stripe\Customer::create([
                'name' => $customer_name,
                'email' => $customer_email
            ]);
            
            // Create subscription
            $subscription = \Stripe\Subscription::create([
                'customer' => $customer->id,
                'items' => [['price' => $plan_id]],
                'payment_behavior' => 'default_incomplete',
                'expand' => ['latest_invoice.payment_intent'],
            ]);
            
            wp_send_json_success([
                'client_secret' => $subscription->latest_invoice->payment_intent->client_secret
            ]);
            */
            
            // Simulation for demo
            wp_send_json_success([
                'client_secret' => 'seti_demo_' . uniqid() . '_secret_demo'
            ]);
            
        } catch (Exception $e) {
            wp_send_json_error([
                'message' => 'Subscription creation failed: ' . $e->getMessage()
            ]);
        }
    }
    
    public function apply_discount_code() {
        // Verify nonce
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $code = strtoupper(sanitize_text_field($_POST['code']));
        
        // Get discount codes from options or database
        $discount_codes = get_option('meditation_discount_codes', array(
            'WELCOME10' => array('name' => 'Welcome Discount', 'percent' => 10),
            'MINDFUL20' => array('name' => 'Mindful Member', 'percent' => 20),
            'PEACEFUL15' => array('name' => 'Peaceful Practice', 'percent' => 15),
            'NEWSTUDENT' => array('name' => 'New Student Special', 'percent' => 25)
        ));
        
        if (isset($discount_codes[$code])) {
            wp_send_json_success($discount_codes[$code]);
        } else {
            wp_send_json_error(['message' => 'Invalid discount code']);
        }
    }
    
    public function payment_form_shortcode($atts) {
        $atts = shortcode_atts(array(
            'type' => 'class',
            'item_id' => 0,
            'amount' => 0,
            'title' => 'Complete Your Payment'
        ), $atts);
        
        ob_start();
        ?>
        <div class="payment-form-container">
            <form class="class-payment-form">
                <h3><?php echo esc_html($atts['title']); ?></h3>
                
                <div class="payment-summary">
                    <div class="summary-line">
                        <span>Subtotal:</span>
                        <span class="subtotal-amount">$<?php echo number_format($atts['amount'], 2); ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Tax (8%):</span>
                        <span class="tax-amount">$<?php echo number_format($atts['amount'] * 0.08, 2); ?></span>
                    </div>
                    <div class="summary-line">
                        <span>Processing Fee:</span>
                        <span class="fee-amount">$<?php echo number_format($atts['amount'] * 0.029 + 0.30, 2); ?></span>
                    </div>
                    <div class="summary-line total">
                        <span>Total:</span>
                        <span class="total-amount">$<?php echo number_format($atts['amount'] * 1.109 + 0.30, 2); ?></span>
                    </div>
                </div>
                
                <div class="discount-code-section">
                    <input type="text" id="discount-code" placeholder="Enter discount code">
                    <button type="button" class="apply-discount">Apply</button>
                </div>
                
                <div class="form-group">
                    <label for="customer_name">Full Name *</label>
                    <input type="text" name="customer_name" required>
                </div>
                
                <div class="form-group">
                    <label for="customer_email">Email Address *</label>
                    <input type="email" name="customer_email" required>
                </div>
                
                <div class="form-group">
                    <label for="customer_phone">Phone Number</label>
                    <input type="tel" name="customer_phone">
                </div>
                
                <div class="form-group">
                    <label for="card-element">Card Information *</label>
                    <div id="card-element"></div>
                    <div id="card-errors" class="payment-errors"></div>
                </div>
                
                <input type="hidden" name="item_type" value="<?php echo esc_attr($atts['type']); ?>">
                <input type="hidden" name="item_id" value="<?php echo esc_attr($atts['item_id']); ?>">
                <input type="hidden" name="amount" value="<?php echo esc_attr(round($atts['amount'] * 109.9 + 30)); ?>">
                <input type="hidden" name="currency" value="usd">
                
                <button type="submit" class="btn btn-primary btn-lg">Complete Payment</button>
                
                <div class="payment-security">
                    <p><i class="fas fa-lock"></i> Your payment information is secure and encrypted</p>
                </div>
            </form>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function membership_plans_shortcode($atts) {
        ob_start();
        ?>
        <div class="membership-plans">
            <div class="plans-grid">
                <div class="membership-plan" data-plan-id="price_monthly_basic">
                    <div class="plan-name">Basic Monthly</div>
                    <div class="plan-price">$29<span>/month</span></div>
                    <ul class="plan-features">
                        <li>2 Classes per month</li>
                        <li>Access to meditation timer</li>
                        <li>Basic progress tracking</li>
                        <li>Email support</li>
                    </ul>
                    <button class="btn btn-outline select-plan">Select Plan</button>
                </div>
                
                <div class="membership-plan popular" data-plan-id="price_monthly_premium">
                    <div class="plan-name">Premium Monthly</div>
                    <div class="plan-price">$49<span>/month</span></div>
                    <ul class="plan-features">
                        <li>Unlimited classes</li>
                        <li>Priority booking</li>
                        <li>Advanced progress tracking</li>
                        <li>Personal instructor sessions</li>
                        <li>Exclusive workshops</li>
                        <li>24/7 support</li>
                    </ul>
                    <button class="btn btn-primary select-plan">Select Plan</button>
                </div>
                
                <div class="membership-plan" data-plan-id="price_yearly_premium">
                    <div class="plan-name">Yearly Premium</div>
                    <div class="plan-price">$490<span>/year</span></div>
                    <ul class="plan-features">
                        <li>Everything in Premium Monthly</li>
                        <li>2 months free (save $98)</li>
                        <li>Free merchandise</li>
                        <li>Annual retreat discount</li>
                        <li>Guest passes for friends</li>
                    </ul>
                    <button class="btn btn-secondary select-plan">Select Plan</button>
                </div>
            </div>
            
            <div class="payment-form-container">
                <form class="membership-payment-form">
                    <h3>Subscribe to <span id="selected-plan"></span></h3>
                    
                    <div class="subscription-summary">
                        <div class="summary-line">
                            <span>Plan:</span>
                            <span id="selected-price"></span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_name">Full Name *</label>
                        <input type="text" name="customer_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_email">Email Address *</label>
                        <input type="email" name="customer_email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="card-element">Card Information *</label>
                        <div id="card-element"></div>
                        <div id="card-errors" class="payment-errors"></div>
                    </div>
                    
                    <input type="hidden" name="plan_id" value="">
                    
                    <button type="submit" class="btn btn-primary btn-lg">Start Subscription</button>
                    
                    <div class="subscription-terms">
                        <p><small>By subscribing, you agree to our terms of service and privacy policy. Cancel anytime.</small></p>
                    </div>
                </form>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    private function send_booking_confirmation($email, $name, $payment_intent_id) {
        $subject = 'Meditation Class Booking Confirmation';
        $message = "
        <html>
        <body>
            <h2>Booking Confirmation</h2>
            <p>Dear {$name},</p>
            <p>Thank you for your booking! Your meditation class has been confirmed.</p>
            <p><strong>Confirmation ID:</strong> {$payment_intent_id}</p>
            <p>We look forward to seeing you in class.</p>
            <p>Namaste,<br>The Meditation Sanctuary Team</p>
        </body>
        </html>
        ";
        
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>'
        );
        
        wp_mail($email, $subject, $message, $headers);
    }
}

// Initialize payment gateway
new MeditationPaymentGateway();

// Create bookings table on theme activation
function create_meditation_bookings_table() {
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'meditation_bookings';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        payment_intent_id varchar(255) NOT NULL,
        customer_name varchar(255) NOT NULL,
        customer_email varchar(255) NOT NULL,
        customer_phone varchar(20),
        item_type varchar(50) NOT NULL,
        item_id int(11) NOT NULL,
        amount int(11) NOT NULL,
        status varchar(50) DEFAULT 'pending',
        booking_date datetime,
        created_at datetime DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        KEY payment_intent_id (payment_intent_id),
        KEY customer_email (customer_email)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Hook to create table
add_action('after_switch_theme', 'create_meditation_bookings_table');
?>