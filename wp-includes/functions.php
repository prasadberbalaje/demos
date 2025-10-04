<?php
/**
 * WordPress Core Functions Simulation
 */

// Simulate WordPress core functions for demo
if (!function_exists('wp_head')) {
    function wp_head() {
        echo "<!-- WordPress Head -->\n";
    }
}

if (!function_exists('wp_footer')) {
    function wp_footer() {
        echo "<!-- WordPress Footer -->\n";
    }
}

if (!function_exists('wp_body_open')) {
    function wp_body_open() {
        echo "<!-- WordPress Body Open -->\n";
    }
}

if (!function_exists('body_class')) {
    function body_class($classes = []) {
        return 'class="meditation-site"';
    }
}

if (!function_exists('language_attributes')) {
    function language_attributes() {
        return 'lang="en-US"';
    }
}

if (!function_exists('bloginfo')) {
    function bloginfo($show = '') {
        switch ($show) {
            case 'charset':
                echo 'UTF-8';
                break;
            case 'name':
                echo 'Meditation Center';
                break;
            case 'description':
                echo 'Find Your Inner Peace';
                break;
            default:
                echo 'Meditation Center';
        }
    }
}

if (!function_exists('get_template_directory_uri')) {
    function get_template_directory_uri() {
        return '/wp-content/themes/meditation-theme';
    }
}

if (!function_exists('home_url')) {
    function home_url($path = '') {
        return 'http://localhost' . $path;
    }
}

if (!function_exists('esc_url')) {
    function esc_url($url) {
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_html')) {
    function esc_html($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_attr')) {
    function esc_attr($text) {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

// Simulate customizer settings
function get_theme_mod($name, $default = '') {
    $mods = array(
        'hero_title' => 'Find Your Inner Peace',
        'hero_subtitle' => 'Join our meditation community and discover the power of mindfulness',
        'hero_background' => get_template_directory_uri() . '/images/hero-bg.jpg'
    );
    
    return isset($mods[$name]) ? $mods[$name] : $default;
}

// Simulate WordPress Query
class WP_Query_Simulation {
    public $posts = [];
    
    public function __construct($args = []) {
        // Simulate posts based on post type
        if (isset($args['post_type'])) {
            switch ($args['post_type']) {
                case 'services':
                    $this->posts = $this->get_sample_services();
                    break;
                case 'events':
                    $this->posts = $this->get_sample_events();
                    break;
            }
        }
    }
    
    public function have_posts() {
        return !empty($this->posts);
    }
    
    public function the_post() {
        global $post;
        static $index = 0;
        if ($index < count($this->posts)) {
            $post = $this->posts[$index];
            $index++;
            return true;
        }
        return false;
    }
    
    private function get_sample_services() {
        return [
            (object) [
                'ID' => 1,
                'post_title' => 'Guided Meditation Sessions',
                'post_content' => 'Experience deep relaxation and inner peace with our expert-led guided meditation sessions. Perfect for beginners and experienced practitioners alike.',
                'post_excerpt' => 'Expert-led meditation sessions for all levels',
                'post_thumbnail' => true
            ],
            (object) [
                'ID' => 2,
                'post_title' => 'Mindfulness Training',
                'post_content' => 'Learn to live in the present moment with our comprehensive mindfulness training program.',
                'post_excerpt' => 'Comprehensive mindfulness training program',
                'post_thumbnail' => true
            ],
            (object) [
                'ID' => 3,
                'post_title' => 'Wellness Retreats',
                'post_content' => 'Join our immersive wellness retreats for a transformative experience in nature.',
                'post_excerpt' => 'Transformative wellness retreats in nature',
                'post_thumbnail' => true
            ]
        ];
    }
    
    private function get_sample_events() {
        return [
            (object) [
                'ID' => 101,
                'post_title' => 'Introduction to Meditation Workshop',
                'post_content' => 'A beginner-friendly workshop introducing the basics of meditation practice.',
                'post_excerpt' => 'Perfect for beginners looking to start their meditation journey',
                'post_thumbnail' => true
            ],
            (object) [
                'ID' => 102,
                'post_title' => 'Weekend Mindfulness Retreat',
                'post_content' => 'A peaceful weekend retreat focusing on mindfulness and self-discovery.',
                'post_excerpt' => 'Two days of mindfulness practice and reflection',
                'post_thumbnail' => true
            ]
        ];
    }
}

// Override WP_Query for demo
if (!class_exists('WP_Query')) {
    class WP_Query extends WP_Query_Simulation {}
}

// Simulate post functions
$post = null;

function get_the_ID() {
    global $post;
    return $post ? $post->ID : 0;
}

function the_title() {
    global $post;
    echo $post ? $post->post_title : '';
}

function get_the_title() {
    global $post;
    return $post ? $post->post_title : '';
}

function the_content() {
    global $post;
    echo $post ? $post->post_content : '';
}

function the_excerpt() {
    global $post;
    echo $post ? $post->post_excerpt : '';
}

function get_the_excerpt() {
    global $post;
    return $post ? $post->post_excerpt : '';
}

function the_permalink() {
    global $post;
    $permalink = '/' . ($post ? strtolower(str_replace(' ', '-', $post->post_title)) : '');
    echo $permalink;
}

function get_the_permalink() {
    global $post;
    return '/' . ($post ? strtolower(str_replace(' ', '-', $post->post_title)) : '');
}

function has_post_thumbnail() {
    global $post;
    return $post && isset($post->post_thumbnail) && $post->post_thumbnail;
}

function the_post_thumbnail($size = 'medium') {
    echo '<img src="' . get_template_directory_uri() . '/images/placeholder-' . $size . '.jpg" alt="' . get_the_title() . '" />';
}

function get_post_meta($post_id, $key, $single = true) {
    // Sample meta data for events
    $meta_data = [
        101 => [
            '_event_date' => '2024-12-15',
            '_event_time' => '10:00',
            '_event_location' => 'Meditation Hall A',
            '_event_price' => '25.00',
            '_max_attendees' => '20',
            '_current_registrations' => '8'
        ],
        102 => [
            '_event_date' => '2024-12-20',
            '_event_time' => '09:00',
            '_event_location' => 'Mountain Retreat Center',
            '_event_price' => '150.00',
            '_max_attendees' => '15',
            '_current_registrations' => '12'
        ]
    ];
    
    if (isset($meta_data[$post_id][$key])) {
        return $meta_data[$post_id][$key];
    }
    
    return '';
}

function wp_trim_words($text, $num_words = 55, $more = null) {
    if ($more === null) {
        $more = '...';
    }
    
    $words = explode(' ', $text);
    if (count($words) > $num_words) {
        $words = array_slice($words, 0, $num_words);
        return implode(' ', $words) . $more;
    }
    
    return $text;
}

function wp_reset_postdata() {
    // Reset global post data
    global $post;
    $post = null;
}

// Helper functions for meditation theme
function meditation_format_price($price) {
    return '$' . number_format($price, 2);
}

function meditation_get_event_registrations_count($event_id) {
    return intval(get_post_meta($event_id, '_current_registrations', true));
}

function meditation_is_event_full($event_id) {
    $max_attendees = get_post_meta($event_id, '_max_attendees', true);
    $current_registrations = meditation_get_event_registrations_count($event_id);
    
    return $max_attendees && $current_registrations >= $max_attendees;
}

// Navigation menu simulation
function wp_nav_menu($args = []) {
    $menu_items = [
        'Home' => '/',
        'About' => '/about',
        'Services' => '/services',
        'Events' => '/events',
        'Contact' => '/contact'
    ];
    
    echo '<ul class="' . (isset($args['menu_class']) ? $args['menu_class'] : 'menu') . '">';
    foreach ($menu_items as $title => $url) {
        echo '<li><a href="' . $url . '">' . $title . '</a></li>';
    }
    echo '</ul>';
}

// Widget simulation
function is_active_sidebar($sidebar_id) {
    return false; // For demo, show fallback content
}

function dynamic_sidebar($sidebar_id) {
    // Empty for demo
}

// Check if it's front page
function is_front_page() {
    return $_SERVER['REQUEST_URI'] === '/' || $_SERVER['REQUEST_URI'] === '/index.php';
}

// Date functions
function current_time($format) {
    return date($format);
}

function date_default_timezone_set($timezone) {
    // Set timezone
}
?>