<?php
/**
 * Template Name: Booking
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="header-content">
                <h1>Book Your Session</h1>
                <p>Reserve your spot in our meditation classes and begin your mindful journey</p>
            </div>
        </div>
    </section>

    <!-- Booking Form -->
    <section class="booking-form-section">
        <div class="container">
            
            <!-- Class Selection (if not pre-selected) -->
            <?php if (!isset($_GET['class'])) : ?>
            <div class="class-selection">
                <h2>Choose Your Class</h2>
                <div class="available-classes">
                    <div class="class-option" data-class-id="1" data-price="25">
                        <div class="class-info">
                            <h3>Mindfulness Meditation</h3>
                            <p>Perfect for beginners • 30 minutes • $25</p>
                        </div>
                        <button class="btn btn-outline select-class">Select</button>
                    </div>
                    
                    <div class="class-option" data-class-id="2" data-price="30">
                        <div class="class-info">
                            <h3>Loving-Kindness Meditation</h3>
                            <p>Intermediate level • 45 minutes • $30</p>
                        </div>
                        <button class="btn btn-outline select-class">Select</button>
                    </div>
                    
                    <div class="class-option" data-class-id="3" data-price="40">
                        <div class="class-info">
                            <h3>Vipassana Insight</h3>
                            <p>Advanced practice • 60 minutes • $40</p>
                        </div>
                        <button class="btn btn-outline select-class">Select</button>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Main Booking Form -->
            <div class="booking-form-container" <?php echo isset($_GET['class']) ? '' : 'style="display:none;"'; ?>>
                <?php 
                $selected_class = isset($_GET['class']) ? intval($_GET['class']) : 1;
                echo do_shortcode('[class_booking_form class_id="' . $selected_class . '"]'); 
                ?>
            </div>

            <!-- Membership Options -->
            <div class="membership-suggestion">
                <div class="suggestion-card">
                    <h3>💡 Save with Membership</h3>
                    <p>Regular practitioner? Our unlimited membership gives you access to all classes for just $49/month.</p>
                    <div class="savings-comparison">
                        <div class="comparison-item">
                            <span>3 classes per week</span>
                            <span>$300+/month</span>
                        </div>
                        <div class="comparison-item membership">
                            <span>Unlimited membership</span>
                            <span>$49/month</span>
                        </div>
                    </div>
                    <a href="/membership" class="btn btn-secondary">View Membership Plans</a>
                </div>
            </div>

        </div>
    </section>

    <!-- Policies Section -->
    <section class="policies-section">
        <div class="container">
            <div class="policies-grid">
                <div class="policy-card">
                    <h4>Cancellation Policy</h4>
                    <ul>
                        <li>Cancel up to 24 hours before class for full refund</li>
                        <li>Cancellations within 24 hours: 50% refund</li>
                        <li>No-shows are non-refundable</li>
                        <li>Reschedule anytime up to 2 hours before class</li>
                    </ul>
                </div>
                
                <div class="policy-card">
                    <h4>What to Expect</h4>
                    <ul>
                        <li>Arrive 10-15 minutes early for first-time students</li>
                        <li>Wear comfortable, loose-fitting clothing</li>
                        <li>All equipment provided (cushions, mats, blankets)</li>
                        <li>Silence your phone and electronic devices</li>
                    </ul>
                </div>
                
                <div class="policy-card">
                    <h4>Health & Safety</h4>
                    <ul>
                        <li>Please inform instructor of any physical limitations</li>
                        <li>Stay hydrated - water available on-site</li>
                        <li>If feeling unwell, please stay home</li>
                        <li>Follow all posted health guidelines</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

</main><!-- #main -->

<script>
jQuery(document).ready(function($) {
    // Class selection handling
    $('.select-class').on('click', function() {
        const classOption = $(this).closest('.class-option');
        const classId = classOption.data('class-id');
        const price = classOption.data('price');
        
        // Highlight selected class
        $('.class-option').removeClass('selected');
        classOption.addClass('selected');
        
        // Show booking form
        $('.booking-form-container').slideDown();
        
        // Update form with selected class data
        $('input[name="item_id"]').val(classId);
        $('input[name="amount"]').val(price * 100); // Convert to cents
        
        // Scroll to booking form
        $('html, body').animate({
            scrollTop: $('.booking-form-container').offset().top - 100
        }, 800);
    });
});
</script>

<style>
/* Booking Page Styles */
.booking-form-section {
    padding: 4rem 0;
}

.class-selection {
    margin-bottom: 3rem;
}

.class-selection h2 {
    text-align: center;
    margin-bottom: 2rem;
}

.available-classes {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.class-option {
    background: white;
    border: 2px solid var(--border-light);
    border-radius: 12px;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: all 0.3s ease;
    cursor: pointer;
}

.class-option:hover,
.class-option.selected {
    border-color: var(--primary-color);
    background: rgba(107, 115, 255, 0.05);
}

.class-info h3 {
    margin-bottom: 0.5rem;
    color: var(--text-dark);
}

.class-info p {
    color: var(--text-light);
    margin: 0;
    font-size: 0.875rem;
}

.membership-suggestion {
    margin: 3rem 0;
}

.suggestion-card {
    background: var(--background-light);
    padding: 2rem;
    border-radius: 12px;
    text-align: center;
    border-left: 4px solid var(--accent-color);
}

.suggestion-card h3 {
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.savings-comparison {
    margin: 1.5rem 0;
}

.comparison-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-light);
}

.comparison-item.membership {
    font-weight: 600;
    color: var(--success-color);
    border-bottom: none;
    font-size: 1.125rem;
}

.policies-section {
    background: var(--background-light);
    padding: 3rem 0;
}

.policies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.policy-card {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
}

.policy-card h4 {
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.policy-card ul {
    list-style: none;
    margin: 0;
    padding: 0;
}

.policy-card li {
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-light);
    color: var(--text-light);
    position: relative;
    padding-left: 1.5rem;
}

.policy-card li:before {
    content: "✓";
    position: absolute;
    left: 0;
    color: var(--success-color);
    font-weight: bold;
}

.policy-card li:last-child {
    border-bottom: none;
}

@media (max-width: 768px) {
    .class-option {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }
    
    .available-classes {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
get_footer();
?>