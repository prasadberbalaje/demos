<?php
/*
Theme Name: Meditation Sanctuary
Description: A beautiful, modern WordPress theme designed specifically for meditation centers, yoga studios, and wellness practitioners. Features include integrated payment gateway, booking system, meditation timer, and responsive design.
Version: 1.0
Author: Meditation Website Developer
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Text Domain: meditation-theme
Domain Path: /languages
Tags: meditation, wellness, yoga, spiritual, modern, responsive, payment-gateway
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme setup
function meditation_theme_setup() {
    // Add theme support
    add_theme_support('automatic-feed-links');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-background');
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('custom-logo', array(
        'height'      => 250,
        'width'       => 250,
        'flex-width'  => true,
        'flex-height' => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'meditation-theme'),
        'footer'  => __('Footer Menu', 'meditation-theme'),
    ));
    
    // Set content width
    if (!isset($content_width)) {
        $content_width = 1200;
    }
}
add_action('after_setup_theme', 'meditation_theme_setup');

// Enqueue styles and scripts
function meditation_theme_scripts() {
    // Styles
    wp_enqueue_style('meditation-style', get_stylesheet_uri());
    wp_enqueue_style('meditation-main', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0.0');
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap', array(), null);
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css', array(), '6.0.0');
    
    // Scripts
    wp_enqueue_script('meditation-main', get_template_directory_uri() . '/assets/js/main.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('meditation-payment', get_template_directory_uri() . '/assets/js/payment.js', array('jquery'), '1.0.0', true);
    wp_enqueue_script('meditation-timer', get_template_directory_uri() . '/assets/js/meditation-timer.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('meditation-main', 'meditation_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('meditation_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'meditation_theme_scripts');

// Include theme functions
require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/widgets.php';
require get_template_directory() . '/inc/payment-gateway.php';
require get_template_directory() . '/inc/booking-system.php';
require get_template_directory() . '/inc/meditation-features.php';
require get_template_directory() . '/inc/seo-optimization.php';

// Register widget areas
function meditation_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'meditation-theme'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'meditation-theme'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 1', 'meditation-theme'),
        'id'            => 'footer-1',
        'description'   => __('Footer widget area 1', 'meditation-theme'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => __('Footer 2', 'meditation-theme'),
        'id'            => 'footer-2',
        'description'   => __('Footer widget area 2', 'meditation-theme'),
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'meditation_widgets_init');

// Custom post types
function create_meditation_post_types() {
    // Classes post type
    register_post_type('meditation_class', array(
        'labels' => array(
            'name' => __('Classes', 'meditation-theme'),
            'singular_name' => __('Class', 'meditation-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon' => 'dashicons-groups',
        'rewrite' => array('slug' => 'classes'),
    ));
    
    // Instructors post type
    register_post_type('instructor', array(
        'labels' => array(
            'name' => __('Instructors', 'meditation-theme'),
            'singular_name' => __('Instructor', 'meditation-theme'),
        ),
        'public' => true,
        'has_archive' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'menu_icon' => 'dashicons-admin-users',
        'rewrite' => array('slug' => 'instructors'),
    ));
}
add_action('init', 'create_meditation_post_types');

// Add custom fields meta box
function add_meditation_meta_boxes() {
    add_meta_box(
        'class-details',
        'Class Details',
        'class_details_callback',
        'meditation_class'
    );
}
add_action('add_meta_boxes', 'add_meditation_meta_boxes');

function class_details_callback($post) {
    wp_nonce_field('save_class_details', 'class_details_nonce');
    
    $price = get_post_meta($post->ID, '_class_price', true);
    $duration = get_post_meta($post->ID, '_class_duration', true);
    $level = get_post_meta($post->ID, '_class_level', true);
    
    echo '<table class="form-table">';
    echo '<tr><th><label for="class_price">Price ($)</label></th>';
    echo '<td><input type="number" id="class_price" name="class_price" value="' . esc_attr($price) . '" step="0.01" /></td></tr>';
    echo '<tr><th><label for="class_duration">Duration (minutes)</label></th>';
    echo '<td><input type="number" id="class_duration" name="class_duration" value="' . esc_attr($duration) . '" /></td></tr>';
    echo '<tr><th><label for="class_level">Level</label></th>';
    echo '<td><select id="class_level" name="class_level">';
    echo '<option value="beginner"' . selected($level, 'beginner', false) . '>Beginner</option>';
    echo '<option value="intermediate"' . selected($level, 'intermediate', false) . '>Intermediate</option>';
    echo '<option value="advanced"' . selected($level, 'advanced', false) . '>Advanced</option>';
    echo '</select></td></tr>';
    echo '</table>';
}

function save_class_details($post_id) {
    if (!isset($_POST['class_details_nonce']) || !wp_verify_nonce($_POST['class_details_nonce'], 'save_class_details')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (isset($_POST['class_price'])) {
        update_post_meta($post_id, '_class_price', sanitize_text_field($_POST['class_price']));
    }
    
    if (isset($_POST['class_duration'])) {
        update_post_meta($post_id, '_class_duration', sanitize_text_field($_POST['class_duration']));
    }
    
    if (isset($_POST['class_level'])) {
        update_post_meta($post_id, '_class_level', sanitize_text_field($_POST['class_level']));
    }
}
add_action('save_post', 'save_class_details');

// Cleanup WordPress head
function meditation_cleanup_head() {
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'feed_links', 2);
    remove_action('wp_head', 'feed_links_extra', 3);
    remove_action('wp_head', 'index_rel_link');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'start_post_rel_link', 10, 0);
    remove_action('wp_head', 'parent_post_rel_link', 10, 0);
    remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0);
}
add_action('init', 'meditation_cleanup_head');
?>