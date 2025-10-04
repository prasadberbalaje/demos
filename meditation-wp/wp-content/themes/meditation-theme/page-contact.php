<?php
/**
 * Template Name: Contact Us
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <div class="header-content">
                <h1>Contact Us</h1>
                <p>Get in touch with our meditation sanctuary - we're here to support your journey</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="contact-form-container">
                    <h2>Send Us a Message</h2>
                    <form class="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_name">Full Name *</label>
                                <input type="text" id="contact_name" name="contact_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_email">Email Address *</label>
                                <input type="email" id="contact_email" name="contact_email" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="contact_phone">Phone Number</label>
                                <input type="tel" id="contact_phone" name="contact_phone">
                            </div>
                            
                            <div class="form-group">
                                <label for="contact_subject">Subject</label>
                                <select id="contact_subject" name="contact_subject">
                                    <option value="general">General Inquiry</option>
                                    <option value="classes">Classes & Booking</option>
                                    <option value="membership">Membership</option>
                                    <option value="private">Private Sessions</option>
                                    <option value="events">Events & Workshops</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="contact_message">Message *</label>
                            <textarea id="contact_message" name="contact_message" rows="6" required placeholder="Tell us how we can help you on your meditation journey..."></textarea>
                        </div>
                        
                        <div class="form-group checkbox-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter_signup">
                                <span class="checkmark"></span>
                                Subscribe to our newsletter for meditation tips and class updates
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                        
                        <div class="form-notice">
                            <p><small>We typically respond within 24 hours during business days.</small></p>
                        </div>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="contact-info-container">
                    <h2>Visit Our Sanctuary</h2>
                    
                    <div class="contact-info">
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="info-content">
                                <h4>Address</h4>
                                <p><?php echo get_theme_mod('contact_address', '123 Serenity Lane<br>Peaceful City, PC 12345'); ?></p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="info-content">
                                <h4>Phone</h4>
                                <p><a href="tel:<?php echo get_theme_mod('contact_phone', '(555) 123-CALM'); ?>"><?php echo get_theme_mod('contact_phone', '(555) 123-CALM'); ?></a></p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="info-content">
                                <h4>Email</h4>
                                <p><a href="mailto:<?php echo get_theme_mod('contact_email', 'info@meditationsanctuary.com'); ?>"><?php echo get_theme_mod('contact_email', 'info@meditationsanctuary.com'); ?></a></p>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="info-content">
                                <h4>Hours</h4>
                                <div class="hours-list">
                                    <div class="hours-item">
                                        <span>Monday - Friday</span>
                                        <span>6:00 AM - 9:00 PM</span>
                                    </div>
                                    <div class="hours-item">
                                        <span>Saturday</span>
                                        <span>7:00 AM - 7:00 PM</span>
                                    </div>
                                    <div class="hours-item">
                                        <span>Sunday</span>
                                        <span>8:00 AM - 6:00 PM</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="contact-social">
                        <h4>Follow Us</h4>
                        <div class="social-links">
                            <?php if (get_theme_mod('social_facebook')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('social_facebook')); ?>" class="social-link facebook" target="_blank" rel="noopener">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if (get_theme_mod('social_instagram')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('social_instagram')); ?>" class="social-link instagram" target="_blank" rel="noopener">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if (get_theme_mod('social_youtube')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('social_youtube')); ?>" class="social-link youtube" target="_blank" rel="noopener">
                                    <i class="fab fa-youtube"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if (get_theme_mod('social_twitter')) : ?>
                                <a href="<?php echo esc_url(get_theme_mod('social_twitter')); ?>" class="social-link twitter" target="_blank" rel="noopener">
                                    <i class="fab fa-twitter"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="map-section">
        <div class="container">
            <h2>Find Us</h2>
        </div>
        <div class="map-container">
            <div class="map-placeholder">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3024.123456789!2d-74.00597908459394!3d40.71278037933023!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQyJzQ2LjAiTiA3NMKwMDAnMjEuNSJX!5e0!3m2!1sen!2sus!4v1234567890123"
                    width="100%" 
                    height="400" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <h2>Frequently Asked Questions</h2>
            
            <div class="faq-grid">
                <div class="faq-item">
                    <h3>Do I need experience to join your classes?</h3>
                    <p>Not at all! We welcome complete beginners and offer classes specifically designed for those new to meditation. Our experienced instructors will guide you every step of the way.</p>
                </div>
                
                <div class="faq-item">
                    <h3>What should I wear to meditation classes?</h3>
                    <p>Wear comfortable, loose-fitting clothing that allows you to sit comfortably for extended periods. We recommend layers as our meditation halls are kept at a comfortable temperature.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Do I need to bring anything?</h3>
                    <p>We provide all necessary equipment including meditation cushions, mats, and blankets. Just bring yourself and an open mind. You're welcome to bring your own cushion if you prefer.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Can I drop in for classes or do I need to register?</h3>
                    <p>While we welcome drop-ins for many of our classes, we recommend registering online to guarantee your spot, especially for popular sessions and beginner workshops.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Do you offer private meditation instruction?</h3>
                    <p>Yes! We offer one-on-one sessions with our certified instructors. Private sessions are great for beginners who want personalized guidance or experienced practitioners looking to deepen their practice.</p>
                </div>
                
                <div class="faq-item">
                    <h3>What is your cancellation policy?</h3>
                    <p>You can cancel or reschedule classes up to 24 hours before the session for a full refund or credit. Cancellations within 24 hours are subject to our standard cancellation fee.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter CTA -->
    <section class="newsletter-cta-section">
        <div class="container">
            <div class="newsletter-cta">
                <h2>Stay Connected</h2>
                <p>Join our community and receive meditation tips, class updates, and inspirational content delivered to your inbox.</p>
                
                <form class="newsletter-signup-form">
                    <div class="signup-input-group">
                        <input type="email" placeholder="Enter your email address" required>
                        <button type="submit" class="btn btn-primary">Subscribe</button>
                    </div>
                    <p class="privacy-note">We respect your privacy and never share your information.</p>
                </form>
            </div>
        </div>
    </section>

</main><!-- #main -->

<style>
/* Contact Page Specific Styles */
.contact-section {
    padding: 4rem 0;
}

.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
}

.contact-form {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: var(--shadow-md);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--text-dark);
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid var(--border-light);
    border-radius: 6px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(107, 115, 255, 0.1);
}

.checkbox-group {
    display: flex;
    align-items: flex-start;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    cursor: pointer;
    font-size: 0.875rem;
    line-height: 1.4;
}

.checkbox-label input[type="checkbox"] {
    width: auto;
    margin-right: 0.5rem;
    margin-top: 0.2rem;
}

.contact-info {
    background: var(--background-light);
    padding: 2rem;
    border-radius: 12px;
}

.info-item {
    display: flex;
    align-items: flex-start;
    margin-bottom: 2rem;
}

.info-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 50px;
    height: 50px;
    background: var(--gradient-primary);
    color: white;
    border-radius: 50%;
    margin-right: 1rem;
    flex-shrink: 0;
}

.info-content h4 {
    margin-bottom: 0.5rem;
    color: var(--text-dark);
}

.info-content p {
    color: var(--text-light);
    margin: 0;
}

.info-content a {
    color: var(--primary-color);
    text-decoration: none;
}

.info-content a:hover {
    text-decoration: underline;
}

.hours-list {
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.hours-item {
    display: flex;
    justify-content: space-between;
    font-size: 0.875rem;
}

.contact-social {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--border-light);
}

.social-links {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: var(--primary-color);
    color: white;
    border-radius: 50%;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

.map-section {
    padding: 2rem 0 4rem;
}

.map-container {
    border-radius: 12px;
    overflow: hidden;
    box-shadow: var(--shadow-md);
}

.faq-section {
    background: var(--background-light);
    padding: 4rem 0;
}

.faq-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 2rem;
}

.faq-item {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: var(--shadow-sm);
}

.faq-item h3 {
    color: var(--text-dark);
    margin-bottom: 1rem;
}

.faq-item p {
    color: var(--text-light);
    margin: 0;
}

.newsletter-cta-section {
    background: var(--gradient-primary);
    color: white;
    padding: 4rem 0;
    text-align: center;
}

.newsletter-cta h2 {
    color: white;
    margin-bottom: 1rem;
}

.newsletter-cta p {
    color: rgba(255, 255, 255, 0.9);
    margin-bottom: 2rem;
}

.signup-input-group {
    display: flex;
    max-width: 500px;
    margin: 0 auto 1rem;
    gap: 0.5rem;
}

.signup-input-group input {
    flex: 1;
    padding: 0.75rem;
    border: none;
    border-radius: 6px;
}

.privacy-note {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
}

@media (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .faq-grid {
        grid-template-columns: 1fr;
    }
    
    .signup-input-group {
        flex-direction: column;
    }
}
</style>

<?php
get_footer();
?>