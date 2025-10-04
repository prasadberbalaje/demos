<?php
/**
 * WordPress Configuration File for Meditation Website
 */

// Database Configuration
define('DB_NAME', 'meditation_db');
define('DB_USER', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_HOST', 'localhost');
define('DB_CHARSET', 'utf8mb4');
define('DB_COLLATE', '');

// Authentication Unique Keys and Salts
define('AUTH_KEY',         'your-unique-auth-key-here');
define('SECURE_AUTH_KEY',  'your-unique-secure-auth-key-here');
define('LOGGED_IN_KEY',    'your-unique-logged-in-key-here');
define('NONCE_KEY',        'your-unique-nonce-key-here');
define('AUTH_SALT',        'your-unique-auth-salt-here');
define('SECURE_AUTH_SALT', 'your-unique-secure-auth-salt-here');
define('LOGGED_IN_SALT',   'your-unique-logged-in-salt-here');
define('NONCE_SALT',       'your-unique-nonce-salt-here');

// WordPress Database Table prefix
$table_prefix = 'wp_';

// WordPress debugging mode
define('WP_DEBUG', false);

// WordPress URL configuration
define('WP_HOME', 'http://localhost/meditation-wp');
define('WP_SITEURL', 'http://localhost/meditation-wp');

// File permissions
define('FS_CHMOD_DIR', (0755 & ~ umask()));
define('FS_CHMOD_FILE', (0644 & ~ umask()));

// Memory limit
define('WP_MEMORY_LIMIT', '256M');

// Automatic updates
define('WP_AUTO_UPDATE_CORE', true);

if ( ! defined( 'ABSPATH' ) ) {
    define( 'ABSPATH', __DIR__ . '/' );
}

require_once ABSPATH . 'wp-settings.php';