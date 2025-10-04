<?php
/**
 * Plugin Name: Meditation Payment Gateway
 * Description: Payment integration for meditation services and event registration
 * Version: 1.0
 * Author: Meditation Studio
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class MeditationPaymentGateway {
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_ajax_process_payment', array($this, 'process_payment'));
        add_action('wp_ajax_nopriv_process_payment', array($this, 'process_payment'));
        add_action('wp_ajax_process_stripe_payment', array($this, 'process_stripe_payment'));
        add_action('wp_ajax_nopriv_process_stripe_payment', array($this, 'process_stripe_payment'));
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Create database tables on activation
        register_activation_hook(__FILE__, array($this, 'create_tables'));
    }
    
    public function init() {
        // Initialize payment gateway settings
        $this->init_settings();
    }
    
    public function enqueue_scripts() {
        wp_enqueue_script('stripe-js', 'https://js.stripe.com/v3/', array(), '3.0', true);
        wp_enqueue_script('meditation-payments', plugin_dir_url(__FILE__) . 'js/payments.js', array('jquery', 'stripe-js'), '1.0', true);
        
        wp_localize_script('meditation-payments', 'meditation_payment_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('meditation_payment_nonce'),
            'stripe_publishable_key' => get_option('meditation_stripe_publishable_key', ''),
        ));
    }
    
    public function create_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        // Payments table
        $payments_table = $wpdb->prefix . 'meditation_payments';
        $payments_sql = "CREATE TABLE $payments_table (
            id int(11) NOT NULL AUTO_INCREMENT,
            user_email varchar(255) NOT NULL,
            user_name varchar(255) NOT NULL,
            amount decimal(10,2) NOT NULL,
            currency varchar(3) DEFAULT 'USD',
            status varchar(50) DEFAULT 'pending',
            payment_method varchar(50) DEFAULT 'stripe',
            transaction_id varchar(255),
            service_type varchar(100),
            service_id int(11),
            event_id int(11),
            payment_date datetime DEFAULT CURRENT_TIMESTAMP,
            notes text,
            PRIMARY KEY (id),
            KEY user_email (user_email),
            KEY status (status),
            KEY payment_date (payment_date)
        ) $charset_collate;";
        
        // Event registrations table
        $registrations_table = $wpdb->prefix . 'meditation_event_registrations';
        $registrations_sql = "CREATE TABLE $registrations_table (
            id int(11) NOT NULL AUTO_INCREMENT,
            event_id int(11) NOT NULL,
            user_name varchar(255) NOT NULL,
            user_email varchar(255) NOT NULL,
            user_phone varchar(50),
            payment_id int(11),
            registration_date datetime DEFAULT CURRENT_TIMESTAMP,
            status varchar(50) DEFAULT 'confirmed',
            notes text,
            PRIMARY KEY (id),
            KEY event_id (event_id),
            KEY user_email (user_email),
            KEY status (status),
            FOREIGN KEY (payment_id) REFERENCES $payments_table(id)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($payments_sql);
        dbDelta($registrations_sql);
    }
    
    private function init_settings() {
        // Default payment gateway settings
        if (!get_option('meditation_stripe_publishable_key')) {
            add_option('meditation_stripe_publishable_key', '');
        }
        if (!get_option('meditation_stripe_secret_key')) {
            add_option('meditation_stripe_secret_key', '');
        }
        if (!get_option('meditation_paypal_client_id')) {
            add_option('meditation_paypal_client_id', '');
        }
        if (!get_option('meditation_payment_currency')) {
            add_option('meditation_payment_currency', 'USD');
        }
    }
    
    public function process_payment() {
        check_ajax_referer('meditation_payment_nonce', 'nonce');
        
        $payment_method = sanitize_text_field($_POST['payment_method']);
        $amount = floatval($_POST['amount']);
        $user_name = sanitize_text_field($_POST['user_name']);
        $user_email = sanitize_email($_POST['user_email']);
        $service_type = sanitize_text_field($_POST['service_type']);
        $service_id = intval($_POST['service_id']);
        $event_id = intval($_POST['event_id']);
        
        // Validate required fields
        if (empty($user_name) || empty($user_email) || $amount <= 0) {
            wp_send_json_error('Missing required payment information.');
            return;
        }
        
        // Process payment based on method
        switch ($payment_method) {
            case 'stripe':
                $this->process_stripe_payment_internal($amount, $user_name, $user_email, $service_type, $service_id, $event_id);
                break;
            case 'paypal':
                $this->process_paypal_payment($amount, $user_name, $user_email, $service_type, $service_id, $event_id);
                break;
            default:
                wp_send_json_error('Invalid payment method.');
        }
    }
    
    public function process_stripe_payment() {
        check_ajax_referer('meditation_payment_nonce', 'nonce');
        
        $stripe_token = sanitize_text_field($_POST['stripe_token']);
        $amount = floatval($_POST['amount']);
        $user_name = sanitize_text_field($_POST['user_name']);
        $user_email = sanitize_email($_POST['user_email']);
        $service_type = sanitize_text_field($_POST['service_type']);
        $service_id = intval($_POST['service_id']);
        $event_id = intval($_POST['event_id']);
        
        // In a real implementation, you would use the Stripe PHP library
        // For this demo, we'll simulate a successful payment
        $transaction_id = 'stripe_' . uniqid();
        $payment_id = $this->save_payment($user_email, $user_name, $amount, 'completed', 'stripe', $transaction_id, $service_type, $service_id, $event_id);
        
        if ($payment_id) {
            // If this is an event registration, save the registration
            if ($event_id > 0) {
                $this->save_event_registration($event_id, $user_name, $user_email, $_POST['user_phone'], $payment_id);
            }
            
            // Send confirmation email
            $this->send_payment_confirmation($user_email, $user_name, $amount, $transaction_id);
            
            wp_send_json_success(array(
                'message' => 'Payment processed successfully!',
                'transaction_id' => $transaction_id,
                'payment_id' => $payment_id
            ));
        } else {
            wp_send_json_error('Failed to save payment information.');
        }
    }
    
    private function process_stripe_payment_internal($amount, $user_name, $user_email, $service_type, $service_id, $event_id) {
        // This is a simplified version - in production, use Stripe's PHP SDK
        try {
            // Simulate Stripe API call
            $transaction_id = 'stripe_sim_' . uniqid();
            
            $payment_id = $this->save_payment(
                $user_email, 
                $user_name, 
                $amount, 
                'completed', 
                'stripe', 
                $transaction_id, 
                $service_type, 
                $service_id, 
                $event_id
            );
            
            if ($payment_id && $event_id > 0) {
                $this->save_event_registration($event_id, $user_name, $user_email, $_POST['user_phone'] ?? '', $payment_id);
            }
            
            wp_send_json_success(array(
                'message' => 'Payment processed successfully!',
                'transaction_id' => $transaction_id
            ));
            
        } catch (Exception $e) {
            wp_send_json_error('Payment processing failed: ' . $e->getMessage());
        }
    }
    
    private function process_paypal_payment($amount, $user_name, $user_email, $service_type, $service_id, $event_id) {
        // PayPal integration would go here
        // For demo purposes, simulate success
        $transaction_id = 'paypal_sim_' . uniqid();
        
        $payment_id = $this->save_payment(
            $user_email, 
            $user_name, 
            $amount, 
            'completed', 
            'paypal', 
            $transaction_id, 
            $service_type, 
            $service_id, 
            $event_id
        );
        
        if ($payment_id && $event_id > 0) {
            $this->save_event_registration($event_id, $user_name, $user_email, $_POST['user_phone'] ?? '', $payment_id);
        }
        
        wp_send_json_success(array(
            'message' => 'PayPal payment processed successfully!',
            'transaction_id' => $transaction_id
        ));
    }
    
    private function save_payment($user_email, $user_name, $amount, $status, $payment_method, $transaction_id, $service_type, $service_id, $event_id) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_payments';
        
        $result = $wpdb->insert(
            $table_name,
            array(
                'user_email' => $user_email,
                'user_name' => $user_name,
                'amount' => $amount,
                'status' => $status,
                'payment_method' => $payment_method,
                'transaction_id' => $transaction_id,
                'service_type' => $service_type,
                'service_id' => $service_id,
                'event_id' => $event_id,
                'payment_date' => current_time('mysql')
            ),
            array('%s', '%s', '%f', '%s', '%s', '%s', '%s', '%d', '%d', '%s')
        );
        
        return $result ? $wpdb->insert_id : false;
    }
    
    private function save_event_registration($event_id, $user_name, $user_email, $user_phone, $payment_id) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_event_registrations';
        
        return $wpdb->insert(
            $table_name,
            array(
                'event_id' => $event_id,
                'user_name' => $user_name,
                'user_email' => $user_email,
                'user_phone' => $user_phone,
                'payment_id' => $payment_id,
                'registration_date' => current_time('mysql'),
                'status' => 'confirmed'
            ),
            array('%d', '%s', '%s', '%s', '%d', '%s', '%s')
        );
    }
    
    private function send_payment_confirmation($user_email, $user_name, $amount, $transaction_id) {
        $subject = 'Payment Confirmation - Meditation Center';
        $message = "
        Dear {$user_name},
        
        Thank you for your payment! Here are the details:
        
        Amount: $" . number_format($amount, 2) . "
        Transaction ID: {$transaction_id}
        Date: " . date('F j, Y g:i A') . "
        
        If you have any questions, please don't hesitate to contact us.
        
        Peace and blessings,
        Meditation Center Team
        ";
        
        wp_mail($user_email, $subject, $message);
    }
    
    public function add_admin_menu() {
        add_menu_page(
            'Payment Settings',
            'Payments',
            'manage_options',
            'meditation-payments',
            array($this, 'admin_page'),
            'dashicons-money',
            30
        );
        
        add_submenu_page(
            'meditation-payments',
            'Payment History',
            'Payment History',
            'manage_options',
            'meditation-payment-history',
            array($this, 'payment_history_page')
        );
        
        add_submenu_page(
            'meditation-payments',
            'Event Registrations',
            'Event Registrations',
            'manage_options',
            'meditation-registrations',
            array($this, 'registrations_page')
        );
    }
    
    public function admin_page() {
        if (isset($_POST['submit'])) {
            update_option('meditation_stripe_publishable_key', sanitize_text_field($_POST['stripe_publishable_key']));
            update_option('meditation_stripe_secret_key', sanitize_text_field($_POST['stripe_secret_key']));
            update_option('meditation_paypal_client_id', sanitize_text_field($_POST['paypal_client_id']));
            update_option('meditation_payment_currency', sanitize_text_field($_POST['payment_currency']));
            
            echo '<div class="notice notice-success"><p>Settings saved!</p></div>';
        }
        
        $stripe_publishable = get_option('meditation_stripe_publishable_key', '');
        $stripe_secret = get_option('meditation_stripe_secret_key', '');
        $paypal_client_id = get_option('meditation_paypal_client_id', '');
        $currency = get_option('meditation_payment_currency', 'USD');
        ?>
        
        <div class="wrap">
            <h1>Payment Gateway Settings</h1>
            
            <form method="post" action="">
                <table class="form-table">
                    <tr>
                        <th scope="row">Stripe Publishable Key</th>
                        <td><input type="text" name="stripe_publishable_key" value="<?php echo esc_attr($stripe_publishable); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row">Stripe Secret Key</th>
                        <td><input type="password" name="stripe_secret_key" value="<?php echo esc_attr($stripe_secret); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row">PayPal Client ID</th>
                        <td><input type="text" name="paypal_client_id" value="<?php echo esc_attr($paypal_client_id); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th scope="row">Currency</th>
                        <td>
                            <select name="payment_currency">
                                <option value="USD" <?php selected($currency, 'USD'); ?>>USD</option>
                                <option value="EUR" <?php selected($currency, 'EUR'); ?>>EUR</option>
                                <option value="GBP" <?php selected($currency, 'GBP'); ?>>GBP</option>
                            </select>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        
        <?php
    }
    
    public function payment_history_page() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_payments';
        $payments = $wpdb->get_results("SELECT * FROM $table_name ORDER BY payment_date DESC LIMIT 50");
        ?>
        
        <div class="wrap">
            <h1>Payment History</h1>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Method</th>
                        <th>Transaction ID</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment) : ?>
                    <tr>
                        <td><?php echo $payment->id; ?></td>
                        <td><?php echo esc_html($payment->user_name); ?><br><small><?php echo esc_html($payment->user_email); ?></small></td>
                        <td>$<?php echo number_format($payment->amount, 2); ?></td>
                        <td><span class="status-<?php echo $payment->status; ?>"><?php echo ucfirst($payment->status); ?></span></td>
                        <td><?php echo ucfirst($payment->payment_method); ?></td>
                        <td><?php echo esc_html($payment->transaction_id); ?></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($payment->payment_date)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php
    }
    
    public function registrations_page() {
        global $wpdb;
        
        $registrations_table = $wpdb->prefix . 'meditation_event_registrations';
        $registrations = $wpdb->get_results("
            SELECT r.*, p.title as event_title 
            FROM $registrations_table r 
            LEFT JOIN {$wpdb->posts} p ON r.event_id = p.ID 
            ORDER BY r.registration_date DESC 
            LIMIT 50
        ");
        ?>
        
        <div class="wrap">
            <h1>Event Registrations</h1>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Event</th>
                        <th>Attendee</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $reg) : ?>
                    <tr>
                        <td><?php echo $reg->id; ?></td>
                        <td><?php echo esc_html($reg->event_title); ?></td>
                        <td><?php echo esc_html($reg->user_name); ?></td>
                        <td>
                            <?php echo esc_html($reg->user_email); ?><br>
                            <?php if ($reg->user_phone) : ?>
                                <small><?php echo esc_html($reg->user_phone); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><span class="status-<?php echo $reg->status; ?>"><?php echo ucfirst($reg->status); ?></span></td>
                        <td><?php echo date('M j, Y g:i A', strtotime($reg->registration_date)); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <?php
    }
}

// Initialize the plugin
new MeditationPaymentGateway();

// Helper functions for use in themes
function get_event_registrations($event_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'meditation_event_registrations';
    return $wpdb->get_results($wpdb->prepare("SELECT * FROM $table_name WHERE event_id = %d AND status = 'confirmed'", $event_id));
}

function get_payment_by_id($payment_id) {
    global $wpdb;
    $table_name = $wpdb->prefix . 'meditation_payments';
    return $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $payment_id));
}
?>