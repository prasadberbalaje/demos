<?php
/**
 * Template Name: Classes
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="header-content">
                <h1>Meditation Classes</h1>
                <p>Discover the perfect meditation practice for your journey, from beginner sessions to advanced workshops</p>
            </div>
        </div>
    </section>

    <!-- Class Filters -->
    <section class="classes-filter-section">
        <div class="container">
            <div class="filter-controls">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">All Classes</button>
                    <button class="filter-btn" data-filter="beginner">Beginner</button>
                    <button class="filter-btn" data-filter="intermediate">Intermediate</button>
                    <button class="filter-btn" data-filter="advanced">Advanced</button>
                    <button class="filter-btn" data-filter="workshop">Workshops</button>
                </div>
                
                <div class="sort-controls">
                    <select class="sort-select">
                        <option value="title">Sort by Name</option>
                        <option value="price">Sort by Price</option>
                        <option value="duration">Sort by Duration</option>
                        <option value="level">Sort by Level</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Classes Grid -->
    <section class="classes-listing-section">
        <div class="container">
            <div class="classes-grid">
                <?php
                $classes_query = new WP_Query(array(
                    'post_type' => 'meditation_class',
                    'posts_per_page' => 12,
                    'post_status' => 'publish'
                ));
                
                if ($classes_query->have_posts()) :
                    while ($classes_query->have_posts()) : $classes_query->the_post();
                        $price = get_post_meta(get_the_ID(), '_class_price', true) ?: 25;
                        $duration = get_post_meta(get_the_ID(), '_class_duration', true) ?: 30;
                        $level = get_post_meta(get_the_ID(), '_class_level', true) ?: 'beginner';
                        $capacity = get_post_meta(get_the_ID(), '_class_capacity', true) ?: 20;
                        $instructor = get_post_meta(get_the_ID(), '_class_instructor', true);
                ?>
                        <div class="class-card" data-level="<?php echo esc_attr($level); ?>" data-price="<?php echo esc_attr($price); ?>">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="class-image">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('medium_large'); ?>
                                    </a>
                                    <div class="class-overlay">
                                        <a href="<?php the_permalink(); ?>" class="class-link">
                                            <i class="fas fa-eye"></i>
                                            <span>View Details</span>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div class="class-content">
                                <div class="class-meta">
                                    <span class="class-level <?php echo esc_attr($level); ?>"><?php echo ucfirst($level); ?></span>
                                    <span class="class-duration"><?php echo $duration; ?> min</span>
                                </div>
                                
                                <h3 class="class-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <?php if ($instructor) : ?>
                                    <p class="class-instructor">with <?php echo esc_html($instructor); ?></p>
                                <?php endif; ?>
                                
                                <div class="class-excerpt">
                                    <?php echo wp_trim_words(get_the_excerpt(), 25); ?>
                                </div>
                                
                                <div class="class-details">
                                    <div class="class-capacity">
                                        <i class="fas fa-users"></i>
                                        <span>Max <?php echo $capacity; ?> students</span>
                                    </div>
                                    
                                    <div class="class-schedule">
                                        <i class="fas fa-clock"></i>
                                        <span>Multiple sessions available</span>
                                    </div>
                                </div>
                                
                                <div class="class-footer">
                                    <div class="class-price">
                                        <span class="price-amount">$<?php echo $price; ?></span>
                                        <span class="price-period">per session</span>
                                    </div>
                                    
                                    <div class="class-actions">
                                        <a href="<?php the_permalink(); ?>" class="btn btn-outline btn-sm">Learn More</a>
                                        <a href="/booking?class=<?php echo get_the_ID(); ?>" class="btn btn-primary btn-sm">Book Now</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <!-- Default classes if none exist -->
                    <div class="class-card" data-level="beginner">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level beginner">Beginner</span>
                                <span class="class-duration">30 min</span>
                            </div>
                            <h3 class="class-title">Mindfulness Meditation</h3>
                            <p class="class-instructor">with Sarah Chen</p>
                            <div class="class-excerpt">
                                <p>Perfect for beginners, learn the fundamentals of mindfulness and present moment awareness in a supportive group setting.</p>
                            </div>
                            <div class="class-details">
                                <div class="class-capacity">
                                    <i class="fas fa-users"></i>
                                    <span>Max 20 students</span>
                                </div>
                                <div class="class-schedule">
                                    <i class="fas fa-clock"></i>
                                    <span>Mon, Wed, Fri - 7:00 AM & 6:00 PM</span>
                                </div>
                            </div>
                            <div class="class-footer">
                                <div class="class-price">
                                    <span class="price-amount">$25</span>
                                    <span class="price-period">per session</span>
                                </div>
                                <div class="class-actions">
                                    <a href="#" class="btn btn-outline btn-sm">Learn More</a>
                                    <a href="/booking" class="btn btn-primary btn-sm">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card" data-level="intermediate">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level intermediate">Intermediate</span>
                                <span class="class-duration">45 min</span>
                            </div>
                            <h3 class="class-title">Loving-Kindness Meditation</h3>
                            <p class="class-instructor">with Michael Rodriguez</p>
                            <div class="class-excerpt">
                                <p>Cultivate compassion and love for yourself and others through this heart-opening practice rooted in Buddhist tradition.</p>
                            </div>
                            <div class="class-details">
                                <div class="class-capacity">
                                    <i class="fas fa-users"></i>
                                    <span>Max 15 students</span>
                                </div>
                                <div class="class-schedule">
                                    <i class="fas fa-clock"></i>
                                    <span>Tue, Thu - 12:00 PM & 7:30 PM</span>
                                </div>
                            </div>
                            <div class="class-footer">
                                <div class="class-price">
                                    <span class="price-amount">$30</span>
                                    <span class="price-period">per session</span>
                                </div>
                                <div class="class-actions">
                                    <a href="#" class="btn btn-outline btn-sm">Learn More</a>
                                    <a href="/booking" class="btn btn-primary btn-sm">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card" data-level="advanced">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level advanced">Advanced</span>
                                <span class="class-duration">60 min</span>
                            </div>
                            <h3 class="class-title">Vipassana Insight Meditation</h3>
                            <p class="class-instructor">with Dr. Emily Thompson</p>
                            <div class="class-excerpt">
                                <p>Deep insight meditation for experienced practitioners seeking profound understanding and liberation through mindful awareness.</p>
                            </div>
                            <div class="class-details">
                                <div class="class-capacity">
                                    <i class="fas fa-users"></i>
                                    <span>Max 12 students</span>
                                </div>
                                <div class="class-schedule">
                                    <i class="fas fa-clock"></i>
                                    <span>Sat, Sun - 8:00 AM & 4:00 PM</span>
                                </div>
                            </div>
                            <div class="class-footer">
                                <div class="class-price">
                                    <span class="price-amount">$40</span>
                                    <span class="price-period">per session</span>
                                </div>
                                <div class="class-actions">
                                    <a href="#" class="btn btn-outline btn-sm">Learn More</a>
                                    <a href="/booking" class="btn btn-primary btn-sm">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card" data-level="beginner">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level beginner">Beginner</span>
                                <span class="class-duration">20 min</span>
                            </div>
                            <h3 class="class-title">Breath Awareness</h3>
                            <p class="class-instructor">with Sarah Chen</p>
                            <div class="class-excerpt">
                                <p>Learn the foundation of all meditation practices through conscious breathing and breath awareness techniques.</p>
                            </div>
                            <div class="class-details">
                                <div class="class-capacity">
                                    <i class="fas fa-users"></i>
                                    <span>Max 25 students</span>
                                </div>
                                <div class="class-schedule">
                                    <i class="fas fa-clock"></i>
                                    <span>Daily - 6:00 AM & 12:00 PM</span>
                                </div>
                            </div>
                            <div class="class-footer">
                                <div class="class-price">
                                    <span class="price-amount">$20</span>
                                    <span class="price-period">per session</span>
                                </div>
                                <div class="class-actions">
                                    <a href="#" class="btn btn-outline btn-sm">Learn More</a>
                                    <a href="/booking" class="btn btn-primary btn-sm">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card" data-level="intermediate">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level intermediate">Intermediate</span>
                                <span class="class-duration">50 min</span>
                            </div>
                            <h3 class="class-title">Walking Meditation</h3>
                            <p class="class-instructor">with Michael Rodriguez</p>
                            <div class="class-excerpt">
                                <p>Combine mindful movement with meditation practice in our beautiful garden setting for a unique meditative experience.</p>
                            </div>
                            <div class="class-details">
                                <div class="class-capacity">
                                    <i class="fas fa-users"></i>
                                    <span>Max 10 students</span>
                                </div>
                                <div class="class-schedule">
                                    <i class="fas fa-clock"></i>
                                    <span>Wed, Fri - 8:00 AM & 5:00 PM</span>
                                </div>
                            </div>
                            <div class="class-footer">
                                <div class="class-price">
                                    <span class="price-amount">$35</span>
                                    <span class="price-period">per session</span>
                                </div>
                                <div class="class-actions">
                                    <a href="#" class="btn btn-outline btn-sm">Learn More</a>
                                    <a href="/booking" class="btn btn-primary btn-sm">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="class-card" data-level="workshop">
                        <div class="class-content">
                            <div class="class-meta">
                                <span class="class-level workshop">Workshop</span>
                                <span class="class-duration">120 min</span>
                            </div>
                            <h3 class="class-title">Stress Reduction Workshop</h3>
                            <p class="class-instructor">with Dr. Emily Thompson</p>
                            <div class="class-excerpt">
                                <p>Comprehensive 2-hour workshop combining multiple techniques for managing stress and anxiety through meditation and mindfulness.</p>
                            </div>
                            <div class="class-details">
                                <div class="class-capacity">
                                    <i class="fas fa-users"></i>
                                    <span>Max 20 students</span>
                                </div>
                                <div class="class-schedule">
                                    <i class="fas fa-clock"></i>
                                    <span>Monthly - First Saturday 2:00 PM</span>
                                </div>
                            </div>
                            <div class="class-footer">
                                <div class="class-price">
                                    <span class="price-amount">$65</span>
                                    <span class="price-period">per workshop</span>
                                </div>
                                <div class="class-actions">
                                    <a href="#" class="btn btn-outline btn-sm">Learn More</a>
                                    <a href="/booking" class="btn btn-primary btn-sm">Book Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="classes-pagination">
                <!-- WordPress pagination would go here -->
            </div>
        </div>
    </section>

    <!-- Membership CTA -->
    <section class="membership-cta-section">
        <div class="container">
            <div class="cta-content">
                <h2>Save with Unlimited Membership</h2>
                <p>Join our unlimited membership and access all classes for one monthly fee. Perfect for regular practitioners.</p>
                
                <div class="membership-benefits">
                    <div class="benefit-item">
                        <i class="fas fa-infinity"></i>
                        <span>Unlimited Classes</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Priority Booking</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-gift"></i>
                        <span>Member Events</span>
                    </div>
                    <div class="benefit-item">
                        <i class="fas fa-percentage"></i>
                        <span>Workshop Discounts</span>
                    </div>
                </div>
                
                <div class="cta-actions">
                    <a href="/membership" class="btn btn-primary btn-lg">View Membership Plans</a>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<style>
/* Classes Page Specific Styles */
.classes-filter-section {
    background: var(--background-light);
    padding: 2rem 0;
}

.filter-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 1rem;
}

.filter-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 0.5rem 1rem;
    border: 1px solid var(--border-light);
    background: white;
    color: var(--text-dark);
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.sort-select {
    padding: 0.5rem 1rem;
    border: 1px solid var(--border-light);
    border-radius: 6px;
    background: white;
    color: var(--text-dark);
    font-size: 0.875rem;
}

.classes-listing-section {
    padding: 4rem 0;
}

.classes-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.class-card {
    background: white;
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    transition: all 0.3s ease;
}

.class-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}

.class-image {
    position: relative;
    overflow: hidden;
}

.class-image img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.class-card:hover .class-image img {
    transform: scale(1.05);
}

.class-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.class-card:hover .class-overlay {
    opacity: 1;
}

.class-link {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: white;
    text-decoration: none;
    font-weight: 500;
}

.class-content {
    padding: 1.5rem;
}

.class-meta {
    display: flex;
    gap: 0.75rem;
    margin-bottom: 1rem;
}

.class-level,
.class-duration {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
    text-transform: uppercase;
}

.class-level.beginner {
    background: #E6FFFA;
    color: #047857;
}

.class-level.intermediate {
    background: #FEF3E2;
    color: #C05621;
}

.class-level.advanced {
    background: #FED7E2;
    color: #B83280;
}

.class-level.workshop {
    background: #EBF4FF;
    color: #3182CE;
}

.class-duration {
    background: var(--background-light);
    color: var(--text-light);
}

.class-title {
    margin-bottom: 0.5rem;
}

.class-title a {
    color: var(--text-dark);
    text-decoration: none;
}

.class-title a:hover {
    color: var(--primary-color);
}

.class-instructor {
    font-style: italic;
    color: var(--text-muted);
    margin-bottom: 1rem;
    font-size: 0.875rem;
}

.class-excerpt {
    margin-bottom: 1.5rem;
    color: var(--text-light);
}

.class-details {
    margin-bottom: 1.5rem;
    padding: 1rem;
    background: var(--background-light);
    border-radius: 8px;
}

.class-capacity,
.class-schedule {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    color: var(--text-light);
}

.class-capacity:last-child,
.class-schedule:last-child {
    margin-bottom: 0;
}

.class-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid var(--border-light);
}

.class-price {
    display: flex;
    flex-direction: column;
}

.price-amount {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--primary-color);
}

.price-period {
    font-size: 0.75rem;
    color: var(--text-muted);
}

.class-actions {
    display: flex;
    gap: 0.5rem;
}

.membership-cta-section {
    background: var(--gradient-primary);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

.membership-cta-section h2 {
    color: white;
    margin-bottom: 1rem;
}

.membership-cta-section p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 2rem;
    font-size: 1.125rem;
}

.membership-benefits {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
}

.benefit-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    color: white;
}

.benefit-item i {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

@media (max-width: 768px) {
    .filter-controls {
        flex-direction: column;
        align-items: stretch;
    }
    
    .classes-grid {
        grid-template-columns: 1fr;
    }
    
    .class-footer {
        flex-direction: column;
        gap: 1rem;
        align-items: stretch;
    }
    
    .class-actions {
        justify-content: center;
    }
    
    .membership-benefits {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

<?php
get_footer();
?>