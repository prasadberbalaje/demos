<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <header class="archive-header">
            <h1 class="archive-title">Upcoming Events</h1>
            <p class="archive-description">Join our transformative meditation events and workshops</p>
        </header>
        
        <div class="events-archive">
            
            <div class="events-filters">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">All Events</button>
                    <button class="filter-btn" data-filter="workshop">Workshops</button>
                    <button class="filter-btn" data-filter="retreat">Retreats</button>
                    <button class="filter-btn" data-filter="meditation">Meditation</button>
                </div>
                
                <div class="search-filter">
                    <input type="text" placeholder="Search events..." class="event-search">
                    <i class="fas fa-search"></i>
                </div>
            </div>
            
            <div class="events-grid">
                <?php
                if (have_posts()) :
                    while (have_posts()) : the_post();
                        $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                        $event_time = get_post_meta(get_the_ID(), '_event_time', true);
                        $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                        $event_price = get_post_meta(get_the_ID(), '_event_price', true);
                        $is_full = meditation_is_event_full(get_the_ID());
                        $current_registrations = meditation_get_event_registrations_count(get_the_ID());
                        $max_attendees = get_post_meta(get_the_ID(), '_max_attendees', true);
                ?>
                    <div class="event-card fade-in-element" data-category="meditation">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="event-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium'); ?>
                                </a>
                                <?php if ($is_full) : ?>
                                    <span class="event-status full">FULL</span>
                                <?php elseif ($event_price && $event_price > 0) : ?>
                                    <span class="event-status price"><?php echo meditation_format_price($event_price); ?></span>
                                <?php else : ?>
                                    <span class="event-status free">FREE</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="event-content">
                            <div class="event-meta-small">
                                <span class="event-date-small">
                                    <i class="fas fa-calendar"></i>
                                    <?php echo date('M j', strtotime($event_date)); ?>
                                </span>
                                <?php if ($event_time) : ?>
                                    <span class="event-time-small">
                                        <i class="fas fa-clock"></i>
                                        <?php echo date('g:i A', strtotime($event_time)); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <h3 class="event-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <?php if ($event_location) : ?>
                                <p class="event-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo esc_html($event_location); ?>
                                </p>
                            <?php endif; ?>
                            
                            <p class="event-excerpt">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </p>
                            
                            <div class="event-footer">
                                <div class="event-capacity">
                                    <?php if ($max_attendees) : ?>
                                        <i class="fas fa-users"></i>
                                        <?php echo $current_registrations; ?>/<?php echo $max_attendees; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="event-actions">
                                    <?php if ($is_full) : ?>
                                        <span class="btn btn-disabled btn-sm">Fully Booked</span>
                                    <?php else : ?>
                                        <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Register Now</a>
                                    <?php endif; ?>
                                </div>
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
                    <div class="no-events">
                        <i class="fas fa-calendar-alt"></i>
                        <h3>No Events Found</h3>
                        <p>Check back soon for upcoming meditation events and workshops!</p>
                        <a href="/" class="btn btn-primary">Back to Home</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<style>
.archive-header {
    text-align: center;
    margin: 100px 0 3rem 0;
}

.archive-title {
    font-size: 2.5rem;
    color: #333;
    margin-bottom: 1rem;
}

.archive-description {
    font-size: 1.1rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
}

.events-filters {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 15px;
}

.filter-buttons {
    display: flex;
    gap: 1rem;
}

.filter-btn {
    padding: 0.75rem 1.5rem;
    background: white;
    border: 2px solid #ddd;
    border-radius: 25px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.filter-btn.active,
.filter-btn:hover {
    background: #6B73FF;
    color: white;
    border-color: #6B73FF;
}

.search-filter {
    position: relative;
}

.event-search {
    padding: 0.75rem 2.5rem 0.75rem 1rem;
    border: 2px solid #ddd;
    border-radius: 25px;
    width: 250px;
    font-size: 1rem;
}

.search-filter i {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #666;
}

.events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 2rem;
}

.event-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
}

.event-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.event-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.event-card:hover .event-image img {
    transform: scale(1.05);
}

.event-status {
    position: absolute;
    top: 1rem;
    right: 1rem;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    color: white;
}

.event-status.free {
    background: #28a745;
}

.event-status.price {
    background: #6B73FF;
}

.event-status.full {
    background: #dc3545;
}

.event-content {
    padding: 1.5rem;
}

.event-meta-small {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
    font-size: 0.9rem;
    color: #666;
}

.event-meta-small span {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.event-title {
    margin-bottom: 1rem;
}

.event-title a {
    color: #333;
    text-decoration: none;
    font-size: 1.3rem;
    font-weight: 600;
}

.event-title a:hover {
    color: #6B73FF;
}

.event-location {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.event-excerpt {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1.5rem;
}

.event-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
}

.event-capacity {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #666;
    font-size: 0.9rem;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.9rem;
}

.no-events {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    color: #666;
}

.no-events i {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 1rem;
}

.pagination {
    margin: 3rem 0;
    text-align: center;
}

.pagination .nav-links {
    display: flex;
    justify-content: center;
    gap: 0.5rem;
}

.pagination a,
.pagination span {
    padding: 0.75rem 1rem;
    background: white;
    border: 2px solid #ddd;
    border-radius: 8px;
    color: #333;
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination a:hover,
.pagination .current {
    background: #6B73FF;
    color: white;
    border-color: #6B73FF;
}

@media (max-width: 768px) {
    .events-filters {
        flex-direction: column;
        gap: 1rem;
    }
    
    .filter-buttons {
        flex-wrap: wrap;
        justify-content: center;
    }
    
    .event-search {
        width: 100%;
        max-width: 250px;
    }
    
    .events-grid {
        grid-template-columns: 1fr;
    }
    
    .pagination .nav-links {
        flex-wrap: wrap;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Filter functionality
    $('.filter-btn').on('click', function() {
        $('.filter-btn').removeClass('active');
        $(this).addClass('active');
        
        var filter = $(this).data('filter');
        
        if (filter === 'all') {
            $('.event-card').fadeIn(300);
        } else {
            $('.event-card').hide();
            $('.event-card[data-category="' + filter + '"]').fadeIn(300);
        }
    });
    
    // Search functionality
    $('.event-search').on('input', function() {
        var searchTerm = $(this).val().toLowerCase();
        
        $('.event-card').each(function() {
            var eventTitle = $(this).find('.event-title a').text().toLowerCase();
            var eventExcerpt = $(this).find('.event-excerpt').text().toLowerCase();
            
            if (eventTitle.indexOf(searchTerm) > -1 || eventExcerpt.indexOf(searchTerm) > -1) {
                $(this).fadeIn(300);
            } else {
                $(this).fadeOut(300);
            }
        });
    });
});
</script>

<?php get_footer(); ?>