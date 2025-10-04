<?php
/**
 * Theme Customizer Settings
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

function meditation_customize_register($wp_customize) {
    
    // Theme Colors Section
    $wp_customize->add_section('meditation_colors', array(
        'title'    => __('Theme Colors', 'meditation-theme'),
        'priority' => 30,
    ));
    
    // Primary Color
    $wp_customize->add_setting('primary_color', array(
        'default'           => '#6B73FF',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'    => __('Primary Color', 'meditation-theme'),
        'section'  => 'meditation_colors',
        'settings' => 'primary_color',
    )));
    
    // Secondary Color
    $wp_customize->add_setting('secondary_color', array(
        'default'           => '#9BB5FF',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'secondary_color', array(
        'label'    => __('Secondary Color', 'meditation-theme'),
        'section'  => 'meditation_colors',
        'settings' => 'secondary_color',
    )));
    
    // Accent Color
    $wp_customize->add_setting('accent_color', array(
        'default'           => '#FFB74D',
        'sanitize_callback' => 'sanitize_hex_color',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'accent_color', array(
        'label'    => __('Accent Color', 'meditation-theme'),
        'section'  => 'meditation_colors',
        'settings' => 'accent_color',
    )));
    
    // Hero Section
    $wp_customize->add_section('hero_section', array(
        'title'    => __('Hero Section', 'meditation-theme'),
        'priority' => 35,
    ));
    
    // Hero Title
    $wp_customize->add_setting('hero_title', array(
        'default'           => 'Find Your Inner Peace',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label'    => __('Hero Title', 'meditation-theme'),
        'section'  => 'hero_section',
        'type'     => 'text',
    ));
    
    // Hero Subtitle
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'Join our meditation sanctuary and embark on a journey of mindfulness, tranquility, and personal growth.',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label'    => __('Hero Subtitle', 'meditation-theme'),
        'section'  => 'hero_section',
        'type'     => 'textarea',
    ));
    
    // Hero Background Image
    $wp_customize->add_setting('hero_background_image', array(
        'sanitize_callback' => 'esc_url_raw',
    ));
    
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image', array(
        'label'    => __('Hero Background Image', 'meditation-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_background_image',
    )));
    
    // Contact Information Section
    $wp_customize->add_section('contact_info', array(
        'title'    => __('Contact Information', 'meditation-theme'),
        'priority' => 40,
    ));
    
    // Phone Number
    $wp_customize->add_setting('contact_phone', array(
        'default'           => '(555) 123-CALM',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label'    => __('Phone Number', 'meditation-theme'),
        'section'  => 'contact_info',
        'type'     => 'text',
    ));
    
    // Email Address
    $wp_customize->add_setting('contact_email', array(
        'default'           => 'info@meditationsanctuary.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'    => __('Email Address', 'meditation-theme'),
        'section'  => 'contact_info',
        'type'     => 'email',
    ));
    
    // Address
    $wp_customize->add_setting('contact_address', array(
        'default'           => '123 Serenity Lane, Peaceful City, PC 12345',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    
    $wp_customize->add_control('contact_address', array(
        'label'    => __('Address', 'meditation-theme'),
        'section'  => 'contact_info',
        'type'     => 'textarea',
    ));
    
    // Social Media Section
    $wp_customize->add_section('social_media', array(
        'title'    => __('Social Media Links', 'meditation-theme'),
        'priority' => 45,
    ));
    
    // Social media links
    $social_networks = array(
        'facebook' => 'Facebook',
        'instagram' => 'Instagram',
        'twitter' => 'Twitter',
        'youtube' => 'YouTube',
        'linkedin' => 'LinkedIn'
    );
    
    foreach ($social_networks as $network => $label) {
        $wp_customize->add_setting("social_{$network}", array(
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("social_{$network}", array(
            'label'    => __($label . ' URL', 'meditation-theme'),
            'section'  => 'social_media',
            'type'     => 'url',
        ));
    }
    
    // Footer Section
    $wp_customize->add_section('footer_settings', array(
        'title'    => __('Footer Settings', 'meditation-theme'),
        'priority' => 50,
    ));
    
    // Footer Copyright Text
    $wp_customize->add_setting('footer_copyright', array(
        'default'           => 'Find your inner peace through mindful meditation.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_copyright', array(
        'label'    => __('Footer Copyright Text', 'meditation-theme'),
        'section'  => 'footer_settings',
        'type'     => 'text',
    ));
    
    // Newsletter Section
    $wp_customize->add_setting('newsletter_title', array(
        'default'           => 'Stay Mindful',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('newsletter_title', array(
        'label'    => __('Newsletter Title', 'meditation-theme'),
        'section'  => 'footer_settings',
        'type'     => 'text',
    ));
    
    $wp_customize->add_setting('newsletter_description', array(
        'default'           => 'Subscribe to our newsletter for meditation tips and class updates.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('newsletter_description', array(
        'label'    => __('Newsletter Description', 'meditation-theme'),
        'section'  => 'footer_settings',
        'type'     => 'text',
    ));
}
add_action('customize_register', 'meditation_customize_register');

// Output custom CSS based on customizer settings
function meditation_customizer_css() {
    $primary_color = get_theme_mod('primary_color', '#6B73FF');
    $secondary_color = get_theme_mod('secondary_color', '#9BB5FF');
    $accent_color = get_theme_mod('accent_color', '#FFB74D');
    $hero_bg = get_theme_mod('hero_background_image');
    
    ?>
    <style type="text/css">
    :root {
        --primary-color: <?php echo esc_attr($primary_color); ?>;
        --secondary-color: <?php echo esc_attr($secondary_color); ?>;
        --accent-color: <?php echo esc_attr($accent_color); ?>;
        --gradient-primary: linear-gradient(135deg, <?php echo esc_attr($primary_color); ?> 0%, <?php echo esc_attr($secondary_color); ?> 100%);
        --gradient-accent: linear-gradient(135deg, <?php echo esc_attr($accent_color); ?> 0%, <?php echo esc_attr(adjustBrightness($accent_color, -20)); ?> 100%);
    }
    
    <?php if ($hero_bg): ?>
    .hero-section {
        background-image: linear-gradient(rgba(107, 115, 255, 0.8), rgba(155, 181, 255, 0.8)), url('<?php echo esc_url($hero_bg); ?>');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }
    <?php endif; ?>
    </style>
    <?php
}
add_action('wp_head', 'meditation_customizer_css');

// Helper function to adjust color brightness
function adjustBrightness($hex, $percent) {
    // Remove # if present
    $hex = ltrim($hex, '#');
    
    // Convert to RGB
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));
    
    // Adjust brightness
    $r = max(0, min(255, $r + ($r * $percent / 100)));
    $g = max(0, min(255, $g + ($g * $percent / 100)));
    $b = max(0, min(255, $b + ($b * $percent / 100)));
    
    // Convert back to hex
    return '#' . str_pad(dechex($r), 2, '0', STR_PAD_LEFT) . 
                 str_pad(dechex($g), 2, '0', STR_PAD_LEFT) . 
                 str_pad(dechex($b), 2, '0', STR_PAD_LEFT);
}
?>