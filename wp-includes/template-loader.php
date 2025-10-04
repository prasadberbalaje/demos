<?php
/**
 * Template Loader - Loads the appropriate template file
 */

// Determine which template to load
function get_template_file() {
    $template = '';
    
    // Get current URL path
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = trim($path, '/');
    
    // Route to appropriate template
    if (empty($path) || $path === 'index.php') {
        $template = 'index.php';
    } elseif ($path === 'about') {
        $template = 'page-about.php';
    } elseif ($path === 'contact') {
        $template = 'page-contact.php';
    } elseif ($path === 'services') {
        $template = 'archive-services.php';
    } elseif ($path === 'events') {
        $template = 'archive-events.php';
    } elseif (strpos($path, 'event/') === 0) {
        $template = 'single-events.php';
    } elseif (strpos($path, 'service/') === 0) {
        $template = 'single-services.php';
    } else {
        $template = 'index.php'; // Default fallback
    }
    
    return $template;
}

// Load the template
$template_file = get_template_file();
$template_path = WP_CONTENT_DIR . '/themes/meditation-theme/' . $template_file;

if (file_exists($template_path)) {
    require_once $template_path;
} else {
    // Fallback to index
    $index_path = WP_CONTENT_DIR . '/themes/meditation-theme/index.php';
    if (file_exists($index_path)) {
        require_once $index_path;
    } else {
        echo '<h1>Meditation Website</h1><p>Welcome to our meditation center. The website is being set up.</p>';
    }
}
?>