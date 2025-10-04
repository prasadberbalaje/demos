<?php
/**
 * Template Name: About Us
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="header-content">
                <h1>About Our Sanctuary</h1>
                <p>Discover our story, mission, and the dedicated team guiding your meditation journey</p>
            </div>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="our-story-section">
        <div class="container">
            <div class="story-grid">
                <div class="story-content">
                    <h2>Our Story</h2>
                    <p>Founded in 2015, Meditation Sanctuary began as a small gathering of individuals seeking deeper meaning and peace in their busy lives. What started as weekly sessions in a community center has blossomed into a thriving sanctuary dedicated to the practice and teaching of mindfulness.</p>
                    
                    <p>Our journey has been one of growth, learning, and deep connection with our community. We've watched students transform their lives through consistent practice, and we've grown alongside them, expanding our offerings and deepening our understanding of the profound benefits that meditation brings.</p>
                    
                    <p>Today, we serve hundreds of students from all walks of life, each bringing their unique perspective and energy to our shared practice. Our diverse community includes busy professionals, students, parents, retirees, and anyone seeking greater peace and clarity in their lives.</p>
                </div>
                
                <div class="story-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/about-story.jpg" alt="Our meditation center" />
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-vision-section">
        <div class="container">
            <div class="mission-vision-grid">
                <div class="mission-card">
                    <div class="card-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To provide a welcoming, nurturing environment where individuals can explore and deepen their meditation practice, fostering inner peace, clarity, and compassion in daily life.</p>
                </div>
                
                <div class="vision-card">
                    <div class="card-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>A world where mindfulness and meditation are accessible to all, creating ripples of peace and understanding that extend from individual practice to global harmony.</p>
                </div>
                
                <div class="values-card">
                    <div class="card-icon">
                        <i class="fas fa-lotus"></i>
                    </div>
                    <h3>Our Values</h3>
                    <ul>
                        <li>Compassion and non-judgment</li>
                        <li>Inclusivity and accessibility</li>
                        <li>Authentic, traditional teachings</li>
                        <li>Community and connection</li>
                        <li>Personal growth and transformation</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet Our Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-header">
                <h2>Meet Our Instructors</h2>
                <p>Experienced guides dedicated to supporting your meditation journey</p>
            </div>
            
            <div class="team-grid">
                <?php
                $instructors_query = new WP_Query(array(
                    'post_type' => 'instructor',
                    'posts_per_page' => 6,
                    'post_status' => 'publish'
                ));
                
                if ($instructors_query->have_posts()) :
                    while ($instructors_query->have_posts()) : $instructors_query->the_post();
                        $experience = get_post_meta(get_the_ID(), '_instructor_experience', true);
                        $specialties = get_post_meta(get_the_ID(), '_instructor_specialties', true);
                        $certification = get_post_meta(get_the_ID(), '_instructor_certification', true);
                ?>
                        <div class="instructor-card">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="instructor-photo">
                                    <?php the_post_thumbnail('medium'); ?>
                                </div>
                            <?php endif; ?>
                            
                            <div class="instructor-info">
                                <h3><?php the_title(); ?></h3>
                                
                                <?php if ($certification) : ?>
                                    <p class="certification"><?php echo esc_html($certification); ?></p>
                                <?php endif; ?>
                                
                                <?php if ($experience) : ?>
                                    <p class="experience"><?php echo esc_html($experience); ?> years of experience</p>
                                <?php endif; ?>
                                
                                <div class="instructor-bio">
                                    <?php echo wp_trim_words(get_the_content(), 25); ?>
                                </div>
                                
                                <?php if ($specialties) : ?>
                                    <div class="specialties">
                                        <strong>Specialties:</strong> <?php echo esc_html($specialties); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <!-- Default instructors if none exist -->
                    <div class="instructor-card">
                        <div class="instructor-info">
                            <h3>Sarah Chen</h3>
                            <p class="certification">Certified Mindfulness Instructor</p>
                            <p class="experience">8 years of experience</p>
                            <div class="instructor-bio">
                                <p>Sarah brings a gentle, compassionate approach to meditation teaching, specializing in mindfulness-based stress reduction and loving-kindness practices.</p>
                            </div>
                            <div class="specialties">
                                <strong>Specialties:</strong> MBSR, Loving-Kindness, Beginner Programs
                            </div>
                        </div>
                    </div>
                    
                    <div class="instructor-card">
                        <div class="instructor-info">
                            <h3>Michael Rodriguez</h3>
                            <p class="certification">Vipassana Teacher</p>
                            <p class="experience">12 years of experience</p>
                            <div class="instructor-bio">
                                <p>Michael guides students in the ancient practice of Vipassana meditation, helping them develop deep insight and awareness through mindful observation.</p>
                            </div>
                            <div class="specialties">
                                <strong>Specialties:</strong> Vipassana, Insight Meditation, Advanced Practice
                            </div>
                        </div>
                    </div>
                    
                    <div class="instructor-card">
                        <div class="instructor-info">
                            <h3>Dr. Emily Thompson</h3>
                            <p class="certification">PhD in Contemplative Studies</p>
                            <p class="experience">15 years of experience</p>
                            <div class="instructor-bio">
                                <p>Dr. Thompson combines traditional meditation wisdom with modern neuroscience, offering evidence-based approaches to contemplative practice.</p>
                            </div>
                            <div class="specialties">
                                <strong>Specialties:</strong> Research-Based Practice, Neuroscience of Meditation, Teacher Training
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Our Approach Section -->
    <section class="approach-section">
        <div class="container">
            <h2>Our Approach</h2>
            <div class="approach-content">
                <p>At Meditation Sanctuary, we believe that meditation is both an art and a science. Our approach combines traditional wisdom with contemporary understanding, creating a learning environment that honors the depth of contemplative traditions while remaining accessible to modern practitioners.</p>
                
                <div class="approach-features">
                    <div class="approach-item">
                        <h4>🎯 Personalized Learning</h4>
                        <p>We recognize that each student's journey is unique. Our instructors work with you to find the meditation style and approach that resonates most deeply with your needs and goals.</p>
                    </div>
                    
                    <div class="approach-item">
                        <h4>🏛️ Traditional Foundations</h4>
                        <p>Our teachings are rooted in authentic meditation traditions, drawing from Buddhist mindfulness, Hindu contemplation, and secular mindfulness approaches.</p>
                    </div>
                    
                    <div class="approach-item">
                        <h4>🧠 Scientific Integration</h4>
                        <p>We incorporate findings from neuroscience and psychology research, helping students understand both the experiential and scientific benefits of their practice.</p>
                    </div>
                    
                    <div class="approach-item">
                        <h4>🤝 Community Support</h4>
                        <p>Meditation is both a personal and communal practice. We foster a supportive community where students can share experiences and learn from one another.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">1,500+</div>
                    <div class="stat-label">Students Served</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">8</div>
                    <div class="stat-label">Years of Service</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">25+</div>
                    <div class="stat-label">Weekly Classes</div>
                </div>
                
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Student Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="about-cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Begin Your Journey?</h2>
                <p>Join our welcoming community and discover the transformative power of meditation. Whether you're a complete beginner or experienced practitioner, we have the perfect class for you.</p>
                <div class="cta-actions">
                    <a href="/classes" class="btn btn-primary btn-lg">Explore Classes</a>
                    <a href="/contact" class="btn btn-outline btn-lg">Visit Our Center</a>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
?>