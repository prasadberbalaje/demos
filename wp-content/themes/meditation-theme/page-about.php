Template Name: About Page
<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <!-- Hero Section -->
        <section class="about-hero">
            <div class="about-hero-content">
                <h1 class="about-title">About Our Meditation Center</h1>
                <p class="about-subtitle">Dedicated to helping you find peace, balance, and inner transformation through the ancient practice of meditation</p>
            </div>
            <div class="about-hero-image">
                <img src="<?php echo get_template_directory_uri(); ?>/images/about-hero.jpg" alt="Meditation Center" />
            </div>
        </section>
        
        <!-- Story Section -->
        <section class="our-story">
            <div class="story-content">
                <div class="story-text">
                    <h2>Our Story</h2>
                    <p>Founded in 2010, our meditation center began as a small gathering of individuals seeking a deeper connection with themselves and the world around them. What started as weekly meetings in a community center has grown into a thriving sanctuary that serves hundreds of students on their mindfulness journey.</p>
                    
                    <p>Our founder, Sarah Chen, discovered meditation during a particularly challenging period in her life. The profound transformation she experienced inspired her to share these ancient teachings with others, creating a space where people from all walks of life could come together to explore the depths of consciousness and find their inner peace.</p>
                    
                    <div class="story-highlights">
                        <div class="highlight">
                            <div class="highlight-number">500+</div>
                            <div class="highlight-text">Students Served</div>
                        </div>
                        <div class="highlight">
                            <div class="highlight-number">12</div>
                            <div class="highlight-text">Years of Experience</div>
                        </div>
                        <div class="highlight">
                            <div class="highlight-number">1000+</div>
                            <div class="highlight-text">Hours of Teaching</div>
                        </div>
                    </div>
                </div>
                
                <div class="story-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/founder.jpg" alt="Sarah Chen - Founder" />
                    <div class="image-caption">
                        <strong>Sarah Chen</strong><br>
                        Founder & Lead Instructor
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Mission Section -->
        <section class="our-mission">
            <div class="mission-content">
                <h2>Our Mission</h2>
                <p class="mission-statement">To provide a welcoming and supportive environment where individuals can learn, practice, and deepen their understanding of meditation, fostering personal growth, inner peace, and compassionate connection with others.</p>
                
                <div class="mission-values">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Compassion</h3>
                        <p>We approach every interaction with kindness, understanding, and genuine care for each individual's unique journey.</p>
                    </div>
                    
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3>Community</h3>
                        <p>We believe in the power of practicing together, creating a supportive network of like-minded individuals.</p>
                    </div>
                    
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <h3>Growth</h3>
                        <p>We are committed to continuous learning and development, both for ourselves and our students.</p>
                    </div>
                    
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h3>Balance</h3>
                        <p>We help students find harmony between their inner spiritual life and their daily worldly responsibilities.</p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Team Section -->
        <section class="our-team">
            <h2 class="section-title">Meet Our Team</h2>
            <div class="team-grid">
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/team-1.jpg" alt="Sarah Chen" />
                    </div>
                    <div class="member-info">
                        <h3>Sarah Chen</h3>
                        <p class="member-title">Founder & Lead Instructor</p>
                        <p class="member-bio">With over 15 years of meditation experience, Sarah specializes in mindfulness and Zen meditation practices.</p>
                        <div class="member-credentials">
                            <span>Certified Meditation Teacher</span>
                            <span>Mindfulness-Based Stress Reduction (MBSR)</span>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/team-2.jpg" alt="Michael Rodriguez" />
                    </div>
                    <div class="member-info">
                        <h3>Michael Rodriguez</h3>
                        <p class="member-title">Senior Meditation Instructor</p>
                        <p class="member-bio">Michael brings 10 years of experience in various meditation techniques including Vipassana and loving-kindness practices.</p>
                        <div class="member-credentials">
                            <span>Certified Vipassana Teacher</span>
                            <span>Yoga Alliance RYT-500</span>
                        </div>
                    </div>
                </div>
                
                <div class="team-member">
                    <div class="member-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/team-3.jpg" alt="Emma Thompson" />
                    </div>
                    <div class="member-info">
                        <h3>Emma Thompson</h3>
                        <p class="member-title">Wellness Coach</p>
                        <p class="member-bio">Emma integrates meditation with holistic wellness practices, helping students develop comprehensive well-being routines.</p>
                        <div class="member-credentials">
                            <span>Certified Life Coach</span>
                            <span>Holistic Health Practitioner</span>
                        </div>
                    </div>
                </div>
                
            </div>
        </section>
        
        <!-- Approach Section -->
        <section class="our-approach">
            <div class="approach-content">
                <div class="approach-text">
                    <h2>Our Approach</h2>
                    <p>We believe that meditation is not a one-size-fits-all practice. Our approach is to meet each student where they are in their journey and provide personalized guidance that honors their unique needs, goals, and learning style.</p>
                    
                    <div class="approach-features">
                        <div class="approach-feature">
                            <h4>Beginner-Friendly</h4>
                            <p>We welcome complete beginners with open arms, providing gentle introduction classes and ongoing support.</p>
                        </div>
                        
                        <div class="approach-feature">
                            <h4>Traditional Wisdom</h4>
                            <p>Our teachings are rooted in authentic meditation traditions while being accessible to modern practitioners.</p>
                        </div>
                        
                        <div class="approach-feature">
                            <h4>Scientific Foundation</h4>
                            <p>We integrate current neuroscience research with traditional practices to provide evidence-based benefits.</p>
                        </div>
                        
                        <div class="approach-feature">
                            <h4>Supportive Community</h4>
                            <p>Practice alongside others who share your commitment to growth and inner development.</p>
                        </div>
                    </div>
                </div>
                
                <div class="approach-image">
                    <img src="<?php echo get_template_directory_uri(); ?>/images/meditation-hall.jpg" alt="Meditation Hall" />
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="about-cta">
            <div class="cta-content">
                <h2>Ready to Begin Your Journey?</h2>
                <p>Join our welcoming community and discover the transformative power of meditation. Start with a free introductory session and find the practice that's right for you.</p>
                <div class="cta-buttons">
                    <a href="/events" class="btn btn-primary">View Upcoming Events</a>
                    <a href="/services" class="btn btn-outline">Explore Our Services</a>
                </div>
            </div>
        </section>
        
    </div>
</main>

<style>
/* About Page Styles */
.about-hero {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    align-items: center;
    margin: 100px 0 4rem 0;
}

.about-title {
    font-size: 3rem;
    color: #333;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.about-subtitle {
    font-size: 1.2rem;
    color: #666;
    line-height: 1.6;
}

.about-hero-image {
    border-radius: 15px;
    overflow: hidden;
}

.our-story {
    padding: 4rem 0;
    background: #f8f9fa;
    border-radius: 20px;
    margin-bottom: 4rem;
}

.story-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    align-items: start;
    padding: 0 2rem;
}

.story-text h2 {
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 2rem;
}

.story-text p {
    font-size: 1.1rem;
    color: #666;
    line-height: 1.8;
    margin-bottom: 1.5rem;
}

.story-highlights {
    display: flex;
    gap: 2rem;
    margin-top: 2rem;
}

.highlight {
    text-align: center;
}

.highlight-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: #6B73FF;
    font-family: 'Playfair Display', serif;
}

.highlight-text {
    color: #666;
    font-size: 0.9rem;
    margin-top: 0.5rem;
}

.story-image {
    text-align: center;
}

.story-image img {
    border-radius: 15px;
    margin-bottom: 1rem;
}

.image-caption {
    color: #666;
    font-size: 0.9rem;
}

.our-mission {
    margin-bottom: 4rem;
}

.mission-content h2 {
    text-align: center;
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 2rem;
}

.mission-statement {
    font-size: 1.3rem;
    color: #666;
    text-align: center;
    max-width: 800px;
    margin: 0 auto 3rem auto;
    line-height: 1.6;
}

.mission-values {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.value-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.value-card:hover {
    transform: translateY(-5px);
}

.value-icon {
    font-size: 3rem;
    color: #6B73FF;
    margin-bottom: 1.5rem;
}

.value-card h3 {
    color: #333;
    margin-bottom: 1rem;
}

.value-card p {
    color: #666;
    line-height: 1.6;
}

.our-team {
    margin-bottom: 4rem;
}

.team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.team-member {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.team-member:hover {
    transform: translateY(-5px);
}

.member-image {
    height: 250px;
    overflow: hidden;
}

.member-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.member-info {
    padding: 1.5rem;
}

.member-info h3 {
    color: #333;
    margin-bottom: 0.5rem;
}

.member-title {
    color: #6B73FF;
    font-weight: 500;
    margin-bottom: 1rem;
}

.member-bio {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1rem;
}

.member-credentials {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.member-credentials span {
    background: #f8f9fa;
    color: #666;
    padding: 0.25rem 0.75rem;
    border-radius: 15px;
    font-size: 0.8rem;
    text-align: center;
}

.our-approach {
    padding: 4rem 0;
    background: linear-gradient(135deg, rgba(107, 115, 255, 0.1) 0%, rgba(155, 89, 182, 0.1) 100%);
    border-radius: 20px;
    margin-bottom: 4rem;
}

.approach-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    align-items: center;
    padding: 0 2rem;
}

.approach-text h2 {
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 2rem;
}

.approach-text > p {
    font-size: 1.1rem;
    color: #666;
    line-height: 1.8;
    margin-bottom: 2rem;
}

.approach-features {
    display: grid;
    gap: 1.5rem;
}

.approach-feature h4 {
    color: #333;
    margin-bottom: 0.5rem;
}

.approach-feature p {
    color: #666;
    line-height: 1.6;
}

.approach-image {
    border-radius: 15px;
    overflow: hidden;
}

.about-cta {
    text-align: center;
    padding: 4rem 2rem;
    background: #333;
    border-radius: 20px;
    color: white;
}

.cta-content h2 {
    font-size: 2.5rem;
    margin-bottom: 1.5rem;
    color: white;
}

.cta-content p {
    font-size: 1.1rem;
    margin-bottom: 2.5rem;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.6;
    opacity: 0.9;
}

.cta-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

@media (max-width: 768px) {
    .about-hero {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .about-title {
        font-size: 2rem;
    }
    
    .story-content,
    .approach-content {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .story-highlights {
        justify-content: center;
    }
    
    .mission-values {
        grid-template-columns: 1fr;
    }
    
    .team-grid {
        grid-template-columns: 1fr;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php get_footer(); ?>