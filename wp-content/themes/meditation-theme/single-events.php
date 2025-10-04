<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        <div class="event-single">
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('event-article'); ?>>
                    
                    <header class="event-header">
                        <h1 class="event-title"><?php the_title(); ?></h1>
                        
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="event-featured-image">
                                <?php the_post_thumbnail('large'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <div class="event-meta">
                            <?php
                            $event_date = get_post_meta(get_the_ID(), '_event_date', true);
                            $event_time = get_post_meta(get_the_ID(), '_event_time', true);
                            $event_location = get_post_meta(get_the_ID(), '_event_location', true);
                            $event_price = get_post_meta(get_the_ID(), '_event_price', true);
                            $max_attendees = get_post_meta(get_the_ID(), '_max_attendees', true);
                            $current_registrations = meditation_get_event_registrations_count(get_the_ID());
                            $is_full = meditation_is_event_full(get_the_ID());
                            ?>
                            
                            <div class="event-details">
                                <?php if ($event_date) : ?>
                                    <div class="event-detail">
                                        <i class="fas fa-calendar"></i>
                                        <strong>Date:</strong> <?php echo date('F j, Y', strtotime($event_date)); ?>
                                        <?php if ($event_time) : ?>
                                            at <?php echo date('g:i A', strtotime($event_time)); ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($event_location) : ?>
                                    <div class="event-detail">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <strong>Location:</strong> <?php echo esc_html($event_location); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="event-detail">
                                    <i class="fas fa-ticket-alt"></i>
                                    <strong>Price:</strong> 
                                    <span class="event-price-large">
                                        <?php echo $event_price ? meditation_format_price($event_price) : 'Free'; ?>
                                    </span>
                                </div>
                                
                                <?php if ($max_attendees) : ?>
                                    <div class="event-detail">
                                        <i class="fas fa-users"></i>
                                        <strong>Capacity:</strong> 
                                        <?php echo $current_registrations; ?> / <?php echo $max_attendees; ?> registered
                                        <?php if ($is_full) : ?>
                                            <span class="status-full">FULL</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </header>
                    
                    <div class="event-content-wrapper">
                        <div class="event-description">
                            <h2>About This Event</h2>
                            <div class="entry-content">
                                <?php the_content(); ?>
                            </div>
                        </div>
                        
                        <div class="event-registration-sidebar">
                            <?php if (!$is_full) : ?>
                                <div class="registration-card">
                                    <h3>Register for This Event</h3>
                                    
                                    <?php if ($event_price && $event_price > 0) : ?>
                                        <div class="price-display">
                                            <span class="price"><?php echo meditation_format_price($event_price); ?></span>
                                            <span class="price-label">per person</span>
                                        </div>
                                    <?php else : ?>
                                        <div class="price-display">
                                            <span class="price free">FREE</span>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <form class="event-registration-form" method="post">
                                        <input type="hidden" name="event_id" value="<?php echo get_the_ID(); ?>">
                                        
                                        <div class="form-group">
                                            <label for="user_name">Full Name *</label>
                                            <input type="text" id="user_name" name="user_name" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="user_email">Email Address *</label>
                                            <input type="email" id="user_email" name="user_email" required>
                                        </div>
                                        
                                        <div class="form-group">
                                            <label for="user_phone">Phone Number</label>
                                            <input type="tel" id="user_phone" name="user_phone">
                                        </div>
                                        
                                        <?php if ($event_price && $event_price > 0) : ?>
                                            <div class="payment-section">
                                                <h4>Payment Information</h4>
                                                
                                                <div class="form-group">
                                                    <label for="card_number">Card Number *</label>
                                                    <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
                                                </div>
                                                
                                                <div class="form-row">
                                                    <div class="form-group">
                                                        <label for="expiry_date">Expiry Date *</label>
                                                        <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" required>
                                                    </div>
                                                    
                                                    <div class="form-group">
                                                        <label for="cvv">CVV *</label>
                                                        <input type="text" id="cvv" name="cvv" placeholder="123" required>
                                                    </div>
                                                </div>
                                                
                                                <div class="form-group">
                                                    <label for="billing_name">Cardholder Name *</label>
                                                    <input type="text" id="billing_name" name="billing_name" required>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="form-group">
                                            <label class="checkbox-label">
                                                <input type="checkbox" required>
                                                <span class="checkmark"></span>
                                                I agree to the <a href="/terms" target="_blank">Terms & Conditions</a>
                                            </label>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary btn-full submit-btn">
                                            <?php echo $event_price && $event_price > 0 ? 'Pay & Register' : 'Register for Free'; ?>
                                        </button>
                                    </form>
                                    
                                    <div class="security-notice">
                                        <i class="fas fa-lock"></i>
                                        Your payment information is secure and encrypted
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="registration-card full">
                                    <h3>Event Full</h3>
                                    <p>This event has reached maximum capacity. Please check back for future events or join our waiting list.</p>
                                    <button class="btn btn-outline btn-full">Join Waiting List</button>
                                </div>
                            <?php endif; ?>
                            
                            <div class="share-event">
                                <h4>Share This Event</h4>
                                <div class="share-buttons">
                                    <a href="#" class="share-btn facebook" data-tooltip="Share on Facebook">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" class="share-btn twitter" data-tooltip="Share on Twitter">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#" class="share-btn linkedin" data-tooltip="Share on LinkedIn">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                    <a href="#" class="share-btn email" data-tooltip="Share via Email">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <a href="#" class="add-to-calendar" 
                                       data-title="<?php echo esc_attr(get_the_title()); ?>"
                                       data-date="<?php echo esc_attr($event_date); ?>"
                                       data-time="<?php echo esc_attr($event_time); ?>"
                                       data-location="<?php echo esc_attr($event_location); ?>"
                                       data-tooltip="Add to Calendar">
                                        <i class="fas fa-calendar-plus"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </article>
                
            <?php endwhile; ?>
        </div>
    </div>
</main>

<style>
.event-single {
    margin-top: 100px;
    padding: 2rem 0;
}

.event-article {
    max-width: none;
}

.event-header {
    text-align: center;
    margin-bottom: 3rem;
}

.event-title {
    font-size: 3rem;
    margin-bottom: 2rem;
    color: #333;
}

.event-featured-image {
    margin-bottom: 2rem;
    border-radius: 15px;
    overflow: hidden;
    max-height: 400px;
}

.event-featured-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.event-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
    margin-bottom: 2rem;
}

.event-detail {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.event-detail i {
    color: #6B73FF;
    font-size: 1.2rem;
}

.event-price-large {
    font-size: 1.5rem;
    font-weight: bold;
    color: #6B73FF;
}

.status-full {
    background: #dc3545;
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 15px;
    font-size: 0.8rem;
    margin-left: 0.5rem;
}

.event-content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 3rem;
    align-items: start;
}

.event-description h2 {
    color: #333;
    margin-bottom: 1.5rem;
}

.registration-card {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    position: sticky;
    top: 100px;
}

.registration-card h3 {
    margin-bottom: 1.5rem;
    color: #333;
    text-align: center;
}

.price-display {
    text-align: center;
    margin-bottom: 2rem;
    padding: 1rem;
    background: linear-gradient(135deg, #6B73FF 0%, #9B59B6 100%);
    border-radius: 10px;
    color: white;
}

.price-display .price {
    font-size: 2rem;
    font-weight: bold;
    display: block;
}

.price-display .price.free {
    color: #28a745;
    background: white;
    padding: 0.5rem 1rem;
    border-radius: 25px;
    display: inline-block;
    font-size: 1.5rem;
}

.price-label {
    font-size: 0.9rem;
    opacity: 0.9;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus {
    border-color: #6B73FF;
    outline: none;
}

.form-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1rem;
}

.payment-section {
    border-top: 1px solid #eee;
    padding-top: 1.5rem;
    margin-top: 1.5rem;
}

.payment-section h4 {
    color: #333;
    margin-bottom: 1rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
}

.checkbox-label input[type="checkbox"] {
    width: auto;
}

.btn-full {
    width: 100%;
    justify-content: center;
}

.security-notice {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #666;
    font-size: 0.9rem;
    margin-top: 1rem;
    text-align: center;
}

.security-notice i {
    color: #28a745;
}

.share-event {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid #eee;
}

.share-event h4 {
    margin-bottom: 1rem;
    color: #333;
}

.share-buttons {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
}

.share-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
}

.share-btn:hover {
    transform: translateY(-2px);
    color: white;
}

.share-btn.facebook { background: #3b5998; }
.share-btn.twitter { background: #1da1f2; }
.share-btn.linkedin { background: #0077b5; }
.share-btn.email { background: #333; }
.add-to-calendar { background: #6B73FF; }

.registration-card.full {
    text-align: center;
    background: #f8f9fa;
}

@media (max-width: 768px) {
    .event-content-wrapper {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .registration-card {
        position: static;
    }
    
    .event-details {
        grid-template-columns: 1fr;
    }
    
    .event-title {
        font-size: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php get_footer(); ?>