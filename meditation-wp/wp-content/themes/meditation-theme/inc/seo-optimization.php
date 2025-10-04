<?php
/**
 * SEO and Performance Optimizations for Meditation Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// SEO and Performance class
class MeditationSEO {
    
    public function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // SEO improvements
        add_action('wp_head', array($this, 'add_meta_tags'));
        add_action('wp_head', array($this, 'add_schema_markup'));
        add_action('wp_head', array($this, 'add_open_graph_tags'));
        
        // Performance optimizations
        add_action('wp_enqueue_scripts', array($this, 'optimize_scripts'));
        add_action('init', array($this, 'enable_gzip_compression'));
        add_filter('wp_img_tag_add_loading_attr', array($this, 'add_lazy_loading'));
        
        // Clean up WordPress head
        add_action('init', array($this, 'cleanup_wp_head'));
        
        // Add sitemap functionality
        add_action('init', array($this, 'add_sitemap_support'));
        
        // Optimize database queries
        add_action('pre_get_posts', array($this, 'optimize_queries'));
    }
    
    public function add_meta_tags() {
        global $post;
        
        // Basic meta tags
        echo '<meta name="viewport" content="width=device-width, initial-scale=1">' . "\n";
        echo '<meta name="theme-color" content="#6B73FF">' . "\n";
        echo '<meta name="msapplication-TileColor" content="#6B73FF">' . "\n";
        
        // Description meta tag
        if (is_single() || is_page()) {
            $description = get_the_excerpt($post);
            if ($description) {
                echo '<meta name="description" content="' . esc_attr(wp_trim_words($description, 30)) . '">' . "\n";
            }
        } elseif (is_home()) {
            echo '<meta name="description" content="Find inner peace through our meditation classes, workshops, and guided sessions. Join our sanctuary for mindfulness, wellness, and personal growth.">' . "\n";
        }
        
        // Keywords meta tag (for specific pages)
        if (is_front_page()) {
            echo '<meta name="keywords" content="meditation, mindfulness, yoga, wellness, peace, spirituality, classes, workshops">' . "\n";
        }
        
        // Robots meta tag
        if (is_search() || is_404()) {
            echo '<meta name="robots" content="noindex, nofollow">' . "\n";
        } else {
            echo '<meta name="robots" content="index, follow, max-image-preview:large">' . "\n";
        }
        
        // Canonical URL
        if (is_singular()) {
            echo '<link rel="canonical" href="' . get_permalink() . '">' . "\n";
        }
    }
    
    public function add_schema_markup() {
        if (is_front_page() || is_home()) {
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => get_bloginfo('name'),
                'url' => home_url(),
                'logo' => get_theme_mod('custom_logo') ? wp_get_attachment_url(get_theme_mod('custom_logo')) : '',
                'description' => get_bloginfo('description'),
                'address' => array(
                    '@type' => 'PostalAddress',
                    'streetAddress' => get_theme_mod('contact_address', '123 Serenity Lane'),
                    'addressLocality' => 'Peaceful City',
                    'addressRegion' => 'PC',
                    'postalCode' => '12345'
                ),
                'contactPoint' => array(
                    '@type' => 'ContactPoint',
                    'telephone' => get_theme_mod('contact_phone', '(555) 123-CALM'),
                    'contactType' => 'customer service',
                    'email' => get_theme_mod('contact_email', 'info@meditationsanctuary.com')
                ),
                'sameAs' => array_filter(array(
                    get_theme_mod('social_facebook'),
                    get_theme_mod('social_instagram'),
                    get_theme_mod('social_twitter'),
                    get_theme_mod('social_youtube')
                ))
            );
            
            echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }
        
        if (is_singular('meditation_class')) {
            global $post;
            $price = get_post_meta($post->ID, '_class_price', true);
            $duration = get_post_meta($post->ID, '_class_duration', true);
            
            $schema = array(
                '@context' => 'https://schema.org',
                '@type' => 'Course',
                'name' => get_the_title(),
                'description' => get_the_excerpt(),
                'provider' => array(
                    '@type' => 'Organization',
                    'name' => get_bloginfo('name'),
                    'url' => home_url()
                ),
                'courseMode' => 'In-person',
                'duration' => 'PT' . $duration . 'M',
                'offers' => array(
                    '@type' => 'Offer',
                    'price' => $price,
                    'priceCurrency' => 'USD',
                    'availability' => 'https://schema.org/InStock'
                )
            );
            
            echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
        }
    }
    
    public function add_open_graph_tags() {
        global $post;
        
        echo '<meta property="og:site_name" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
        echo '<meta property="og:locale" content="' . esc_attr(get_locale()) . '">' . "\n";
        
        if (is_single() || is_page()) {
            echo '<meta property="og:type" content="article">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr(get_the_title()) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr(wp_trim_words(get_the_excerpt(), 30)) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(get_permalink()) . '">' . "\n";
            
            if (has_post_thumbnail()) {
                $image = wp_get_attachment_image_src(get_post_thumbnail_id(), 'large');
                echo '<meta property="og:image" content="' . esc_url($image[0]) . '">' . "\n";
                echo '<meta property="og:image:width" content="' . esc_attr($image[1]) . '">' . "\n";
                echo '<meta property="og:image:height" content="' . esc_attr($image[2]) . '">' . "\n";
            }
        } else {
            echo '<meta property="og:type" content="website">' . "\n";
            echo '<meta property="og:title" content="' . esc_attr(get_bloginfo('name')) . '">' . "\n";
            echo '<meta property="og:description" content="' . esc_attr(get_bloginfo('description')) . '">' . "\n";
            echo '<meta property="og:url" content="' . esc_url(home_url()) . '">' . "\n";
        }
        
        // Twitter Card tags
        echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr(wp_get_document_title()) . '">' . "\n";
        
        if (is_single() || is_page()) {
            echo '<meta name="twitter:description" content="' . esc_attr(wp_trim_words(get_the_excerpt(), 30)) . '">' . "\n";
        }
    }
    
    public function optimize_scripts() {
        // Defer non-critical scripts
        if (!is_admin()) {
            // Defer jQuery to footer
            wp_scripts()->add_data('jquery', 'group', 1);
            wp_scripts()->add_data('jquery-core', 'group', 1);
            wp_scripts()->add_data('jquery-migrate', 'group', 1);
        }
        
        // Remove unnecessary scripts
        if (!is_admin()) {
            wp_deregister_script('wp-embed');
        }
        
        // Preload critical resources
        echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/css/main.css" as="style">' . "\n";
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    }
    
    public function enable_gzip_compression() {
        if (!headers_sent() && extension_loaded('zlib') && !ini_get('zlib.output_compression')) {
            if (!ob_get_level()) {
                ob_start('ob_gzhandler');
            }
        }
    }
    
    public function add_lazy_loading($value, $image, $context) {
        // Skip lazy loading for above-the-fold images
        if (is_admin() || is_feed() || wp_is_mobile()) {
            return $value;
        }
        
        return 'lazy';
    }
    
    public function cleanup_wp_head() {
        // Remove unnecessary WordPress head elements
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wp_generator');
        remove_action('wp_head', 'feed_links', 2);
        remove_action('wp_head', 'feed_links_extra', 3);
        remove_action('wp_head', 'index_rel_link');
        remove_action('wp_head', 'wlwmanifest_link');
        remove_action('wp_head', 'start_post_rel_link', 10, 0);
        remove_action('wp_head', 'parent_post_rel_link', 10, 0);
        remove_action('wp_head', 'adjacent_posts_rel_link', 10, 0);
        remove_action('wp_head', 'wp_shortlink_wp_head', 10, 0);
        remove_action('wp_head', 'rest_output_link_wp_head');
        remove_action('wp_head', 'wp_oembed_add_discovery_links');
        
        // Remove emoji scripts
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('admin_print_styles', 'print_emoji_styles');
    }
    
    public function add_sitemap_support() {
        // Add basic sitemap functionality if no SEO plugin is active
        if (!class_exists('WPSEO_Options') && !class_exists('RankMath')) {
            add_action('init', function() {
                add_rewrite_rule('sitemap\.xml$', 'index.php?sitemap=1', 'top');
            });
            
            add_filter('query_vars', function($vars) {
                $vars[] = 'sitemap';
                return $vars;
            });
            
            add_action('template_redirect', array($this, 'generate_sitemap'));
        }
    }
    
    public function generate_sitemap() {
        if (get_query_var('sitemap')) {
            header('Content-Type: application/xml; charset=utf-8');
            
            echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            
            // Homepage
            echo '<url>' . "\n";
            echo '<loc>' . esc_url(home_url('/')) . '</loc>' . "\n";
            echo '<lastmod>' . mysql2date('Y-m-d\TH:i:s+00:00', get_lastpostmodified('GMT')) . '</lastmod>' . "\n";
            echo '<changefreq>daily</changefreq>' . "\n";
            echo '<priority>1.0</priority>' . "\n";
            echo '</url>' . "\n";
            
            // Pages
            $pages = get_pages(array('post_status' => 'publish'));
            foreach ($pages as $page) {
                echo '<url>' . "\n";
                echo '<loc>' . esc_url(get_permalink($page->ID)) . '</loc>' . "\n";
                echo '<lastmod>' . mysql2date('Y-m-d\TH:i:s+00:00', $page->post_modified_gmt) . '</lastmod>' . "\n";
                echo '<changefreq>weekly</changefreq>' . "\n";
                echo '<priority>0.8</priority>' . "\n";
                echo '</url>' . "\n";
            }
            
            // Posts
            $posts = get_posts(array('numberposts' => 100, 'post_status' => 'publish'));
            foreach ($posts as $post) {
                echo '<url>' . "\n";
                echo '<loc>' . esc_url(get_permalink($post->ID)) . '</loc>' . "\n";
                echo '<lastmod>' . mysql2date('Y-m-d\TH:i:s+00:00', $post->post_modified_gmt) . '</lastmod>' . "\n";
                echo '<changefreq>monthly</changefreq>' . "\n";
                echo '<priority>0.6</priority>' . "\n";
                echo '</url>' . "\n";
            }
            
            // Classes
            $classes = get_posts(array(
                'post_type' => 'meditation_class',
                'numberposts' => -1,
                'post_status' => 'publish'
            ));
            foreach ($classes as $class) {
                echo '<url>' . "\n";
                echo '<loc>' . esc_url(get_permalink($class->ID)) . '</loc>' . "\n";
                echo '<lastmod>' . mysql2date('Y-m-d\TH:i:s+00:00', $class->post_modified_gmt) . '</lastmod>' . "\n";
                echo '<changefreq>weekly</changefreq>' . "\n";
                echo '<priority>0.7</priority>' . "\n";
                echo '</url>' . "\n";
            }
            
            echo '</urlset>' . "\n";
            exit;
        }
    }
    
    public function optimize_queries($query) {
        if (!is_admin() && $query->is_main_query()) {
            // Optimize home page query
            if ($query->is_home()) {
                $query->set('posts_per_page', 6);
            }
            
            // Optimize search queries
            if ($query->is_search()) {
                $query->set('posts_per_page', 8);
            }
        }
    }
}

// Initialize SEO optimizations
new MeditationSEO();

// Additional performance functions
function meditation_optimize_images() {
    // Add WebP support
    add_filter('wp_check_filetype_and_ext', function($data, $file, $filename, $mimes) {
        $filetype = wp_check_filetype($filename, $mimes);
        return [
            'ext'             => $filetype['ext'],
            'type'            => $filetype['type'],
            'proper_filename' => $data['proper_filename']
        ];
    }, 10, 4);
    
    add_filter('mime_types', function($mimes) {
        $mimes['webp'] = 'image/webp';
        return $mimes;
    });
}
add_action('init', 'meditation_optimize_images');

// Add cache headers
function meditation_add_cache_headers() {
    if (!is_admin()) {
        header('Cache-Control: public, max-age=3600');
        header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
    }
}
add_action('init', 'meditation_add_cache_headers');

// Optimize database
function meditation_optimize_database() {
    // Clean up expired transients
    if (wp_doing_cron()) {
        delete_expired_transients();
    }
}
add_action('wp_scheduled_delete', 'meditation_optimize_database');

// Add resource hints
function meditation_resource_hints($urls, $relation_type) {
    switch ($relation_type) {
        case 'dns-prefetch':
            $urls[] = '//fonts.googleapis.com';
            $urls[] = '//fonts.gstatic.com';
            break;
        case 'preconnect':
            $urls[] = 'https://fonts.gstatic.com';
            break;
    }
    return $urls;
}
add_filter('wp_resource_hints', 'meditation_resource_hints', 10, 2);
?>