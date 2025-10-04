<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header id="masthead" class="site-header">
    <div class="container">
        <div class="header-content">
            <div class="site-branding">
                <?php
                if (has_custom_logo()) {
                    the_custom_logo();
                } else {
                    ?>
                    <h1 class="site-title">
                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                            <?php bloginfo('name'); ?>
                        </a>
                    </h1>
                    <?php
                    $description = get_bloginfo('description', 'display');
                    if ($description || is_customize_preview()) {
                        ?>
                        <p class="site-description"><?php echo $description; ?></p>
                        <?php
                    }
                }
                ?>
            </div>

            <nav id="site-navigation" class="main-navigation">
                <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                    <span class="hamburger-lines">
                        <span class="line line1"></span>
                        <span class="line line2"></span>
                        <span class="line line3"></span>
                    </span>
                </button>
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_id' => 'primary-menu',
                    'container_class' => 'menu-container',
                ));
                ?>
            </nav>
        </div>
    </div>
</header>

<?php if (is_front_page()) : ?>
<section class="hero-section">
    <div class="hero-content">
        <div class="container">
            <h1 class="hero-title"><?php echo esc_html(get_theme_mod('hero_title', 'Find Your Inner Peace')); ?></h1>
            <p class="hero-subtitle"><?php echo esc_html(get_theme_mod('hero_subtitle', 'Join our meditation community and discover the power of mindfulness')); ?></p>
            <div class="hero-buttons">
                <a href="#services" class="btn btn-primary">Explore Services</a>
                <a href="#events" class="btn btn-secondary">Upcoming Events</a>
            </div>
        </div>
    </div>
    <div class="hero-background">
        <?php
        $hero_bg = get_theme_mod('hero_background');
        if ($hero_bg) {
            echo '<img src="' . esc_url($hero_bg) . '" alt="Hero Background" class="hero-bg-image">';
        }
        ?>
    </div>
</section>
<?php endif; ?>