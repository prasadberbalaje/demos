<?php get_header(); ?>

<main id="primary" class="site-main">
    
    <?php if (is_front_page()) : ?>
        
        <!-- Services Section -->
        <section id="services" class="services-section">
            <div class="container">
                <h2 class="section-title">Our Services</h2>
                <p class="section-subtitle">Discover our range of meditation and wellness services</p>
                
                <div class="services-grid">
                    <?php
                    $services_query = new WP_Query(array(
                        'post_type' => 'services',
                        'posts_per_page' => 6,
                        'post_status' => 'publish'
                    ));
                    
                    if ($services_query->have_posts()) :
                        while ($services_query->have_posts()) : $services_query->the_post();
                    ?>
                        <div class="service-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="service-image">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="service-content">
                                <h3><?php the_title(); ?></h3>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline">Learn More</a>
                            </div>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                    ?>
                        <!-- Default services when none exist -->
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-lotus"></i>
                            </div>
                            <div class="service-content">
                                <h3>Guided Meditation</h3>
                                <p>Experience deep relaxation with our expert-led guided meditation sessions.</p>
                                <a href="#" class="btn btn-outline">Learn More</a>
                            </div>
                        </div>
                        
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div class="service-content">
                                <h3>Mindfulness Training</h3>
                                <p>Learn to live in the present moment with our comprehensive mindfulness programs.</p>
                                <a href="#" class="btn btn-outline">Learn More</a>
                            </div>
                        </div>
                        
                        <div class="service-card">
                            <div class="service-icon">
                                <i class="fas fa-spa"></i>
                            </div>
                            <div class="service-content">
                                <h3>Wellness Retreats</h3>
                                <p>Join our immersive retreats for a transformative wellness experience.</p>
                                <a href="#" class="btn btn-outline">Learn More</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <!-- Events Section -->
        <section id="events" class="events-section">
            <div class="container">
                <h2 class="section-title">Upcoming Events</h2>
                <p class="section-subtitle">Join our community events and deepen your practice</p>
                
                <div class="events-grid">
                    <?php
                    $events_query = new WP_Query(array(
                        'post_type' => 'events',
                        'posts_per_page' => 3,
                        'post_status' => 'publish',
                        'meta_query' => array(
                            array(
                                'key' => '_event_date',
                                'value' => date('Y-m-d'),
                                'compare' => '>=',
                                'type' => 'DATE'
                            )
                        ),
                        'meta_key' => '_event_date',
                        'orderby' => 'meta_value',
                        'order' => 'ASC'
                    ));
                    
                    if ($events_query->have_posts()) :
                        while ($events_query->have_posts()) : $events_query->the_post();
                            $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                            $event_time = get_post_meta(get_the_ID(), '_event_time', true);
                            $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                            $event_price = get_post_meta(get_the_ID(), '_event_price', true);
                            $is_full = meditation_is_event_full(get_the_ID());
                    ?>
                        <div class="event-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="event-image">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>
                            <div class="event-content">
                                <div class="event-date">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('M j, Y', strtotime($event_date)); ?>
                                    <?php if ($event_time) : ?>
                                        at <?php echo date('g:i A', strtotime($event_time)); ?>
                                    <?php endif; ?>
                                </div>
                                <h3><?php the_title(); ?></h3>
                                <?php if ($event_location) : ?>
                                    <p class="event-location">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <?php echo esc_html($event_location); ?>
                                    </p>
                                <?php endif; ?>
                                <p><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
                                <div class="event-footer">
                                    <span class="event-price">
                                        <?php echo $event_price ? meditation_format_price($event_price) : 'Free'; ?>
                                    </span>
                                    <?php if ($is_full) : ?>
                                        <span class="btn btn-disabled">Fully Booked</span>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-primary">Register Now</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                    ?>
                        <div class="no-events">
                            <i class="fas fa-calendar-alt"></i>
                            <h3>No Upcoming Events</h3>
                            <p>Stay tuned for exciting meditation events and workshops!</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="text-center">
                    <a href="/events" class="btn btn-outline">View All Events</a>
                </div>
            </div>
        </section>
        
        <!-- About Section -->
        <section class="about-section">
            <div class="container">
                <div class="about-content">
                    <div class="about-text">
                        <h2>About Our Practice</h2>
                        <p>We believe that meditation is a powerful tool for transformation, healing, and personal growth. Our experienced instructors guide you through various meditation techniques, helping you find the practice that resonates most with your journey.</p>
                        <p>Whether you're a complete beginner or an experienced practitioner, our community welcomes you with open arms and compassionate hearts.</p>
                        <a href="/about" class="btn btn-primary">Learn More About Us</a>
                    </div>
                    <div class="about-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/meditation-about.jpg" alt="Meditation Practice" />
                    </div>
                </div>
            </div>
        </section>
        
    <?php else : ?>
        
        <!-- Regular page/post content -->
        <div class="container">
            <div class="content-area">
                <?php
                if (have_posts()) :
                    while (have_posts()) :
                        the_post();
                ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                        <header class="entry-header">
                            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                        </header>
                        
                        <div class="entry-content">
                            <?php the_content(); ?>
                        </div>
                    </article>
                <?php
                    endwhile;
                else :
                ?>
                    <p><?php esc_html_e('Sorry, no content found.', 'meditation-theme'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        
    <?php endif; ?>
    
</main>

<?php get_footer(); ?>