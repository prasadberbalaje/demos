<?php
/**
 * Template Name: Front Page
 * The template for displaying the front page
 */

get_header();
?>

<main id="primary" class="site-main front-page">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <div class="container">
                <div class="hero-text">
                    <h1 class="hero-title">Find Your Inner Peace</h1>
                    <p class="hero-subtitle">Join our meditation sanctuary and embark on a journey of mindfulness, tranquility, and personal growth.</p>
                    <div class="hero-actions">
                        <a href="#classes" class="btn btn-primary">Explore Classes</a>
                        <a href="#meditation-timer" class="btn btn-secondary">
                            <i class="fas fa-play"></i> Start Meditation
                        </a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-meditation.jpg" alt="Meditation" />
                </div>
            </div>
        </div>
        <div class="hero-overlay"></div>
    </section>

    <!-- Features Section -->
    <section class="features-section" id="features">
        <div class="container">
            <div class="section-header">
                <h2>Why Choose Our Sanctuary?</h2>
                <p>Experience the transformative power of meditation with our comprehensive approach to mindfulness.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Expert Instructors</h3>
                    <p>Learn from certified meditation teachers with years of experience in various meditation techniques.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Flexible Scheduling</h3>
                    <p>Choose from morning, afternoon, and evening sessions that fit your lifestyle and schedule.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Peaceful Environment</h3>
                    <p>Practice in our serene, purpose-built meditation spaces designed to enhance your mindfulness experience.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Digital Tools</h3>
                    <p>Access our meditation timer, progress tracking, and guided sessions anytime, anywhere.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Classes Section -->
    <section class="classes-section" id="classes">
        <div class="container">
            <div class="section-header">
                <h2>Our Meditation Classes</h2>
                <p>Discover the perfect meditation practice for your journey</p>
            </div>
            
            <div class="classes-grid">
                <?php
                $classes_query = new WP_Query(array(
                    'post_type' => 'meditation_class',
                    'posts_per_page' => 6,
                    'post_status' => 'publish'
                ));
                
                if ($classes_query->have_posts()) :
                    while ($classes_query->have_posts()) : $classes_query->the_post();
                        $price = get_post_meta(get_the_ID(), '_class_price', true);
                        $duration = get_post_meta(get_the_ID(), '_class_duration', true);
                        $level = get_post_meta(get_the_ID(), '_class_level', true);
                ?>
                        <div class="class-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="class-image">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="class-content">
                                <div class="class-meta">
                                    <span class="class-level <?php echo esc_attr($level); ?>"><?php echo ucfirst($level); ?></span>
                                    <span class="class-duration"><?php echo $duration; ?> min</span>
                                </div>
                                
                                <h3 class="class-title"><?php the_title(); ?></h3>
                                <p class="class-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                                
                                <div class="class-footer">
                                    <span class="class-price">$<?php echo $price; ?></span>
                                    <a href="<?php the_permalink(); ?>" class="btn btn-outline">Learn More</a>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <!-- Default classes if none exist -->
                    <div class="class-card">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level beginner">Beginner</span>
                                <span class="class-duration">20 min</span>
                            </div>
                            <h3 class="class-title">Mindfulness Meditation</h3>
                            <p class="class-excerpt">Perfect for beginners, learn the fundamentals of mindfulness and present moment awareness.</p>
                            <div class="class-footer">
                                <span class="class-price">$25</span>
                                <a href="/booking" class="btn btn-outline">Book Now</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level intermediate">Intermediate</span>
                                <span class="class-duration">30 min</span>
                            </div>
                            <h3 class="class-title">Loving-Kindness Meditation</h3>
                            <p class="class-excerpt">Cultivate compassion and love for yourself and others through this heart-opening practice.</p>
                            <div class="class-footer">
                                <span class="class-price">$30</span>
                                <a href="/booking" class="btn btn-outline">Book Now</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level advanced">Advanced</span>
                                <span class="class-duration">45 min</span>
                            </div>
                            <h3 class="class-title">Vipassana Insight</h3>
                            <p class="class-excerpt">Deep insight meditation for experienced practitioners seeking profound understanding.</p>
                            <div class="class-footer">
                                <span class="class-price">$40</span>
                                <a href="/booking" class="btn btn-outline">Book Now</a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="section-cta">
                <a href="/classes" class="btn btn-primary">View All Classes</a>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2>What Our Students Say</h2>
                <p>Discover how meditation has transformed lives</p>
            </div>
            
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"The meditation classes here have completely changed my life. I've found peace and clarity I never thought possible."</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/testimonial-1.jpg" alt="Sarah Johnson">
                        <div class="author-info">
                            <h4>Sarah Johnson</h4>
                            <span>Regular Student</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"The instructors are incredibly knowledgeable and create such a welcoming environment for beginners like me."</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/testimonial-2.jpg" alt="Michael Chen">
                        <div class="author-info">
                            <h4>Michael Chen</h4>
                            <span>New Student</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <p>"I love the variety of classes offered. There's something for every level and every meditation style."</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/testimonial-3.jpg" alt="Emma Williams">
                        <div class="author-info">
                            <h4>Emma Williams</h4>
                            <span>Advanced Practitioner</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Begin Your Meditation Journey Today</h2>
                <p>Join thousands who have found peace, clarity, and purpose through our meditation programs.</p>
                <div class="cta-actions">
                    <a href="/booking" class="btn btn-primary btn-lg">Book Your First Class</a>
                    <a href="/contact" class="btn btn-outline btn-lg">Get in Touch</a>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
?>