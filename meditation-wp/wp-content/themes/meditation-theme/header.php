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

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e('Skip to content', 'meditation-theme'); ?></a>

    <header id="masthead" class="site-header">
        <nav class="main-navigation">
            <div class="container">
                <div class="nav-container">
                    <div class="site-branding">
                        <?php
                        the_custom_logo();
                        if (is_front_page() && is_home()) :
                            ?>
                            <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
                            <?php
                        else :
                            ?>
                            <p class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home"><?php bloginfo('name'); ?></a></p>
                            <?php
                        endif;
                        $meditation_description = get_bloginfo('description', 'display');
                        if ($meditation_description || is_customize_preview()) :
                            ?>
                            <p class="site-description"><?php echo $meditation_description; ?></p>
                        <?php endif; ?>
                    </div><!-- .site-branding -->

                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
                        <span class="hamburger"></span>
                        <span class="hamburger"></span>
                        <span class="hamburger"></span>
                    </button>

                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'menu_class'     => 'primary-menu',
                        'container'      => 'div',
                        'container_class' => 'menu-container',
                    ));
                    ?>

                    <div class="header-actions">
                        <a href="#meditation-timer" class="timer-btn">
                            <i class="fas fa-clock"></i>
                            <span>Timer</span>
                        </a>
                        <a href="/booking" class="book-class-btn">
                            <i class="fas fa-calendar-plus"></i>
                            <span>Book Class</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header><!-- #masthead -->