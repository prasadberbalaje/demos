<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <header class="archive-header">
            <h1 class="archive-title">Our Services</h1>
            <p class="archive-description">Discover our comprehensive range of meditation and wellness services</p>
        </header>
        
        <div class="services-archive">
            
            <div class="services-categories">
                <div class="category-tabs">
                    <button class="tab-btn active" data-category="all">All Services</button>
                    <button class="tab-btn" data-category="meditation">Meditation</button>
                    <button class="tab-btn" data-category="wellness">Wellness</button>
                    <button class="tab-btn" data-category="therapy">Therapy</button>
                    <button class="tab-btn" data-category="coaching">Coaching</button>
                </div>
            </div>
            
            <div class="services-grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        $service_price = get_post_meta(get_the_ID(), '_service_price', true);
                        $service_duration = get_post_meta(get_the_ID(), '_service_duration', true);
                        $service_category = get_post_meta(get_the_ID(), '_service_category', true) ?: 'meditation';
                ?>
                    <div class="service-card fade-in-element" data-category="<?php echo esc_attr($service_category); ?>">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="service-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                                <div class="service-overlay">
                                    <a href="<?php the_permalink(); ?>" class="btn btn-primary">Learn More</a>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="service-icon-large">
                                <i class="fas fa-lotus"></i>
                            </div>
                        <?php endif; ?>
                        
                        <div class="service-content">
                            <div class="service-category-tag">
                                <?php echo ucfirst($service_category); ?>
                            </div>
                            
                            <h3 class="service-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <p class="service-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </p>
                            
                            <div class="service-meta">
                                <?php if ($service_duration) : ?>
                                    <div class="service-duration">
                                        <i class="fas fa-clock"></i>
                                        <?php echo esc_html($service_duration); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="service-price">
                                    <?php if ($service_price) : ?>
                                        <?php echo meditation_format_price($service_price); ?>
                                    <?php else : ?>
                                        <span class="price-consultation">Consultation Required</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="service-actions">
                                <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-full">View Details</a>
                                <?php if ($service_price) : ?>
                                    <a href="<?php the_permalink(); ?>#booking" class="btn btn-primary btn-full">Book Now</a>
                                <?php else : ?>
                                    <a href="/contact" class="btn btn-primary btn-full">Get Quote</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php
                    endwhile;
                    
                    // Pagination
                    the_posts_pagination(array(
                        'mid_size' => 2,
                        'prev_text' => __('Previous', 'meditation-theme'),
                        'next_text' => __('Next', 'meditation-theme'),
                    ));
                    
                else :
                ?>
                    <div class="no-services">
                        <i class="fas fa-spa"></i>
                        <h3>No Services Found</h3>
                        <p>We're currently updating our service offerings. Please check back soon!</p>
                        <a href="/contact" class="btn btn-primary">Contact Us</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Service Booking Section -->
        <section class="service-booking-info">
            <div class="booking-info-content">
                <div class="booking-text">
                    <h2>Ready to Start Your Journey?</h2>
                    <p>Our experienced practitioners are here to guide you on your path to inner peace and wellness. Book a consultation today to discuss which services are right for you.</p>
                    <div class="booking-features">
                        <div class="feature">
                            <i class="fas fa-certificate"></i>
                            <span>Certified Practitioners</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-heart"></i>
                            <span>Personalized Approach</span>
                        </div>
                        <div class="feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>Safe & Supportive Environment</span>
                        </div>
                    </div>
                </div>
                <div class="booking-cta">
                    <div class="booking-card">
                        <h3>Free Consultation</h3>
                        <p>Not sure which service is right for you? Schedule a free 15-minute consultation with one of our practitioners.</p>
                        <a href="/contact" class="btn btn-primary btn-full">Book Free Consultation</a>
                        <div class="contact-info">
                            <p><i class="fas fa-phone"></i> (555) 123-4567</p>
                            <p><i class="fas fa-envelope"></i> info@meditationsite.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<style>
.services-categories {
    margin-bottom: 2rem;
}

.category-tabs {
    display: flex;
    justify-content: center;
    gap: 1rem;
    flex-wrap: wrap;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 15px;
}

.tab-btn {
    padding: 0.75rem 1.5rem;
    background: white;
    border: 2px solid #ddd;
    border-radius: 25px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.tab-btn.active,
.tab-btn:hover {
    background: #6B73FF;
    color: white;
    border-color: #6B73FF;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
    margin-bottom: 3rem;
}

.service-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
}

.service-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.service-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.service-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(107, 115, 255, 0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.service-card:hover .service-overlay {
    opacity: 1;
}

.service-card:hover .service-image img {
    transform: scale(1.05);
}

.service-icon-large {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #6B73FF 0%, #9B59B6 100%);
    color: white;
    font-size: 4rem;
}

.service-content {
    padding: 1.5rem;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.service-category-tag {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background: #6B73FF;
    color: white;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
    margin-bottom: 1rem;
    align-self: flex-start;
}

.service-title {
    margin-bottom: 1rem;
}

.service-title a {
    color: #333;
    text-decoration: none;
    font-size: 1.3rem;
    font-weight: 600;
}

.service-title a:hover {
    color: #6B73FF;
}

.service-excerpt {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1.5rem;
    flex: 1;
}

.service-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.service-duration {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #666;
    font-size: 0.9rem;
}

.service-price {
    font-weight: 600;
    color: #6B73FF;
    font-size: 1.1rem;
}

.price-consultation {
    color: #28a745;
    font-size: 0.9rem;
}

.service-actions {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.service-booking-info {
    background: linear-gradient(135deg, rgba(107, 115, 255, 0.1) 0%, rgba(155, 89, 182, 0.1) 100%);
    padding: 4rem 0;
    margin-top: 3rem;
    border-radius: 20px;
}

.booking-info-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    align-items: center;
}

.booking-text h2 {
    font-size: 2.2rem;
    margin-bottom: 1.5rem;
    color: #333;
}

.booking-text p {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.booking-features {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.feature {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.feature i {
    color: #6B73FF;
    font-size: 1.2rem;
}

.booking-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.booking-card h3 {
    color: #333;
    margin-bottom: 1rem;
}

.booking-card p {
    color: #666;
    margin-bottom: 2rem;
}

.contact-info {
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid #eee;
}

.contact-info p {
    color: #666;
    font-size: 0.9rem;
    margin: 0.5rem 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.no-services {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.no-services i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .services-grid {
        grid-template-columns: 1fr;
    }
    
    .booking-info-content {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .category-tabs {
        flex-direction: column;
        align-items: center;
    }
    
    .tab-btn {
        width: 200px;
        text-align: center;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Category filter functionality
    $('.tab-btn').on('click', function() {
        $('.tab-btn').removeClass('active');
        $(this).addClass('active');
        
        var category = $(this).data('category');
        
        if (category === 'all') {
            $('.service-card').fadeIn(300);
        } else {
            $('.service-card').hide();
            $('.service-card[data-category="' + category + '"]').fadeIn(300);
        }
    });
});
</script>

<?php get_footer(); ?>