<?php
/*
Theme Name: Meditation Theme
Description: A peaceful and serene WordPress theme for meditation websites with payment integration and event registration
Version: 1.0
Author: Meditation Studio
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function meditation_theme_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'meditation-theme'),
        'footer' => __('Footer Menu', 'meditation-theme'),
    ));
    
    // Set content width
    global $content_width;
    if (!isset($content_width)) {
        $content_width = 1200;
    }
}
add_action('after_setup_theme', 'meditation_theme_setup');

// Enqueue styles and scripts
function meditation_theme_scripts() {
    // Theme stylesheet
    wp_enqueue_style('meditation-style', get_stylesheet_uri(), array(), '1.0');
    
    // Font Awesome for icons
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap', array(), null);
    
    // Theme JavaScript
    wp_enqueue_script('meditation-script', get_template_directory_uri() . '/js/meditation.js', array('jquery'), '1.0', true);
    
    // Localize script for AJAX
    wp_localize_script('meditation-script', 'meditation_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('meditation_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'meditation_theme_scripts');

// Register widget areas
function meditation_theme_widgets_init() {
    register_sidebar(array(
        'name' => __('Primary Sidebar', 'meditation-theme'),
        'id' => 'sidebar-1',
        'description' => __('Add widgets here to appear in your sidebar.', 'meditation-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Area 1', 'meditation-theme'),
        'id' => 'footer-1',
        'description' => __('Add widgets here to appear in your footer.', 'meditation-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Area 2', 'meditation-theme'),
        'id' => 'footer-2',
        'description' => __('Add widgets here to appear in your footer.', 'meditation-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
    
    register_sidebar(array(
        'name' => __('Footer Area 3', 'meditation-theme'),
        'id' => 'footer-3',
        'description' => __('Add widgets here to appear in your footer.', 'meditation-theme'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget' => '</div>',
        'before_title' => '<h4 class="widget-title">',
        'after_title' => '</h4>',
    ));
}
add_action('widgets_init', 'meditation_theme_widgets_init');

// Custom post types
function meditation_create_custom_post_types() {
    // Events post type
    register_post_type('events', array(
        'labels' => array(
            'name' => __('Events', 'meditation-theme'),
            'singular_name' => __('Event', 'meditation-theme'),
            'add_new' => __('Add New Event', 'meditation-theme'),
            'add_new_item' => __('Add New Event', 'meditation-theme'),
            'edit_item' => __('Edit Event', 'meditation-theme'),
            'new_item' => __('New Event', 'meditation-theme'),
            'view_item' => __('View Event', 'meditation-theme'),
            'search_items' => __('Search Events', 'meditation-theme'),
            'not_found' => __('No events found', 'meditation-theme'),
            'not_found_in_trash' => __('No events found in trash', 'meditation-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-calendar-alt',
        'rewrite' => array('slug' => 'events'),
    ));
    
    // Services post type
    register_post_type('services', array(
        'labels' => array(
            'name' => __('Services', 'meditation-theme'),
            'singular_name' => __('Service', 'meditation-theme'),
            'add_new' => __('Add New Service', 'meditation-theme'),
            'add_new_item' => __('Add New Service', 'meditation-theme'),
            'edit_item' => __('Edit Service', 'meditation-theme'),
            'new_item' => __('New Service', 'meditation-theme'),
            'view_item' => __('View Service', 'meditation-theme'),
            'search_items' => __('Search Services', 'meditation-theme'),
            'not_found' => __('No services found', 'meditation-theme'),
            'not_found_in_trash' => __('No services found in trash', 'meditation-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-heart',
        'rewrite' => array('slug' => 'services'),
    ));
}
add_action('init', 'meditation_create_custom_post_types');

// Add meta boxes for events
function meditation_add_event_meta_boxes() {
    add_meta_box(
        'event-details',
        __('Event Details', 'meditation-theme'),
        'meditation_event_details_callback',
        'events',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'meditation_add_event_meta_boxes');

function meditation_event_details_callback($post) {
    wp_nonce_field('meditation_event_details', 'meditation_event_details_nonce');
    
    $event_date = get_post_meta($post->ID, '_event_date', true);
    $event_time = get_post_meta($post->ID, '_event_time', true);
    $event_location = get_post_meta($post->ID, '_event_location', true);
    $event_price = get_post_meta($post->ID, '_event_price', true);
    $max_attendees = get_post_meta($post->ID, '_max_attendees', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="event_date">' . __('Event Date', 'meditation-theme') . '</label></th>';
    echo '<td><input type="date" id="event_date" name="event_date" value="' . esc_attr($event_date) . '" /></td></tr>';
    
    echo '<tr><th><label for="event_time">' . __('Event Time', 'meditation-theme') . '</label></th>';
    echo '<td><input type="time" id="event_time" name="event_time" value="' . esc_attr($event_time) . '" /></td></tr>';
    
    echo '<tr><th><label for="event_location">' . __('Location', 'meditation-theme') . '</label></th>';
    echo '<td><input type="text" id="event_location" name="event_location" value="' . esc_attr($event_location) . '" class="regular-text" /></td></tr>';
    
    echo '<tr><th><label for="event_price">' . __('Price ($)', 'meditation-theme') . '</label></th>';
    echo '<td><input type="number" id="event_price" name="event_price" value="' . esc_attr($event_price) . '" step="0.01" /></td></tr>';
    
    echo '<tr><th><label for="max_attendees">' . __('Max Attendees', 'meditation-theme') . '</label></th>';
    echo '<td><input type="number" id="max_attendees" name="max_attendees" value="' . esc_attr($max_attendees) . '" /></td></tr>';
    echo '</table>';
}

// Save event meta data
function meditation_save_event_details($post_id) {
    if (!isset($_POST['meditation_event_details_nonce']) || !wp_verify_nonce($_POST['meditation_event_details_nonce'], 'meditation_event_details')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = array('event_date', 'event_time', 'event_location', 'event_price', 'max_attendees');
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        }
    }
}
add_action('save_post', 'meditation_save_event_details');

// AJAX handler for event registration
function meditation_handle_event_registration() {
    check_ajax_referer('meditation_nonce', 'nonce');
    
    $event_id = intval($_POST['event_id']);
    $user_name = sanitize_text_field($_POST['user_name']);
    $user_email = sanitize_email($_POST['user_email']);
    $user_phone = sanitize_text_field($_POST['user_phone']);
    
    // Validate required fields
    if (empty($user_name) || empty($user_email)) {
        wp_send_json_error('Please fill in all required fields.');
        return;
    }
    
    // Check if event exists and has capacity
    $max_attendees = get_post_meta($event_id, '_max_attendees', true);
    $current_registrations = get_post_meta($event_id, '_current_registrations', true) ?: 0;
    
    if ($max_attendees && $current_registrations >= $max_attendees) {
        wp_send_json_error('This event is fully booked.');
        return;
    }
    
    // Save registration
    $registration_data = array(
        'event_id' => $event_id,
        'user_name' => $user_name,
        'user_email' => $user_email,
        'user_phone' => $user_phone,
        'registration_date' => current_time('mysql'),
        'status' => 'confirmed'
    );
    
    // In a real implementation, you'd save this to a custom table
    // For now, we'll use post meta
    $registrations = get_post_meta($event_id, '_registrations', true) ?: array();
    $registrations[] = $registration_data;
    update_post_meta($event_id, '_registrations', $registrations);
    
    // Update registration count
    update_post_meta($event_id, '_current_registrations', $current_registrations + 1);
    
    wp_send_json_success('Registration successful! You will receive a confirmation email shortly.');
}
add_action('wp_ajax_event_registration', 'meditation_handle_event_registration');
add_action('wp_ajax_nopriv_event_registration', 'meditation_handle_event_registration');

// Customizer settings
function meditation_customize_register($wp_customize) {
    // Hero section
    $wp_customize->add_section('meditation_hero', array(
        'title' => __('Hero Section', 'meditation-theme'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('hero_title', array(
        'default' => 'Find Your Inner Peace',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label' => __('Hero Title', 'meditation-theme'),
        'section' => 'meditation_hero',
        'type' => 'text',
    ));
    
    $wp_customize->add_setting('hero_subtitle', array(
        'default' => 'Join our meditation community and discover the power of mindfulness',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label' => __('Hero Subtitle', 'meditation-theme'),
        'section' => 'meditation_hero',
        'type' => 'textarea',
    ));
    
    $wp_customize->add_setting('hero_background', array(
        'default' => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background', array(
        'label' => __('Hero Background Image', 'meditation-theme'),
        'section' => 'meditation_hero',
    )));
}
add_action('customize_register', 'meditation_customize_register');

// Payment processing functions (Stripe integration)
function meditation_process_stripe_payment($amount, $description, $stripe_token) {
    // This would integrate with Stripe API
    // For demo purposes, we'll return success
    return array(
        'success' => true,
        'transaction_id' => 'tx_' . uniqid(),
        'message' => 'Payment processed successfully'
    );
}

// Helper function to format price
function meditation_format_price($price) {
    return '$' . number_format($price, 2);
}

// Helper function to get event registrations count
function meditation_get_event_registrations_count($event_id) {
    return intval(get_post_meta($event_id, '_current_registrations', true));
}

// Helper function to check if event is full
function meditation_is_event_full($event_id) {
    $max_attendees = get_post_meta($event_id, '_max_attendees', true);
    $current_registrations = meditation_get_event_registrations_count($event_id);
    
    return $max_attendees && $current_registrations >= $max_attendees;
}
?>