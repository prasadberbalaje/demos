Template Name: Contact Page
<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="container">
        
        <header class="contact-header">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Get in touch with us for any questions, bookings, or to learn more about our meditation programs.</p>
        </header>
        
        <div class="contact-content">
            
            <!-- Contact Form -->
            <div class="contact-form-section">
                <h2>Send Us a Message</h2>
                
                <form class="contact-form" method="post" action="">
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
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="booking">Service Booking</option>
                                <option value="event">Event Registration</option>
                                <option value="workshop">Private Workshop</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact_message">Message *</label>
                        <textarea id="contact_message" name="contact_message" rows="6" required placeholder="Tell us how we can help you..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="contact_newsletter">
                            <span class="checkmark"></span>
                            Subscribe to our newsletter for meditation tips and event updates
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-full">Send Message</button>
                </form>
            </div>
            
            <!-- Contact Info -->
            <div class="contact-info-section">
                <h2>Get in Touch</h2>
                
                <div class="contact-info-cards">
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h3>Visit Us</h3>
                            <p>123 Peaceful Street<br>
                            Meditation City, MC 12345<br>
                            United States</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h3>Call Us</h3>
                            <p>Main: (555) 123-4567<br>
                            Emergency: (555) 123-4568</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h3>Email Us</h3>
                            <p>info@meditationsite.com<br>
                            support@meditationsite.com</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h3>Opening Hours</h3>
                            <p>Monday - Friday: 6:00 AM - 9:00 PM<br>
                            Saturday - Sunday: 7:00 AM - 8:00 PM</p>
                        </div>
                    </div>
                    
                </div>
                
                <!-- Social Media -->
                <div class="social-section">
                    <h3>Connect With Us</h3>
                    <div class="social-links">
                        <a href="#" class="social-link facebook" data-tooltip="Follow us on Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link twitter" data-tooltip="Follow us on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link instagram" data-tooltip="Follow us on Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link youtube" data-tooltip="Subscribe to our YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="social-link linkedin" data-tooltip="Connect on LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions">
                    <h3>Quick Actions</h3>
                    <div class="action-buttons">
                        <a href="/events" class="action-btn">
                            <i class="fas fa-calendar"></i>
                            <span>Book an Event</span>
                        </a>
                        <a href="/services" class="action-btn">
                            <i class="fas fa-spa"></i>
                            <span>View Services</span>
                        </a>
                        <a href="#newsletter" class="action-btn">
                            <i class="fas fa-envelope"></i>
                            <span>Newsletter</span>
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
        
        <!-- Map Section -->
        <section class="map-section">
            <h2>Find Us</h2>
            <div class="map-container">
                <div class="map-placeholder">
                    <div class="map-content">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>123 Peaceful Street</h3>
                        <p>Meditation City, MC 12345</p>
                        <a href="https://maps.google.com" target="_blank" class="btn btn-outline">View on Google Maps</a>
                    </div>
                </div>
            </div>
            
            <div class="directions-info">
                <h3>Getting Here</h3>
                <div class="directions-grid">
                    <div class="direction-item">
                        <i class="fas fa-car"></i>
                        <div>
                            <h4>By Car</h4>
                            <p>Free parking available on-site. Enter from Peaceful Street and follow signs to visitor parking.</p>
                        </div>
                    </div>
                    
                    <div class="direction-item">
                        <i class="fas fa-bus"></i>
                        <div>
                            <h4>Public Transit</h4>
                            <p>Take Bus Route 42 or 58 to Peaceful Street stop. We're a 2-minute walk from the bus stop.</p>
                        </div>
                    </div>
                    
                    <div class="direction-item">
                        <i class="fas fa-walking"></i>
                        <div>
                            <h4>Walking/Cycling</h4>
                            <p>Bike racks available at the entrance. Walking paths connect to the nearby park.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- FAQ Section -->
        <section class="contact-faq">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-grid">
                
                <div class="faq-item">
                    <h3>Do I need to book in advance?</h3>
                    <p>While walk-ins are welcome for some classes, we recommend booking in advance to secure your spot, especially for popular sessions and workshops.</p>
                </div>
                
                <div class="faq-item">
                    <h3>What should I bring to my first class?</h3>
                    <p>Just come as you are! We provide all necessary meditation cushions and props. Wear comfortable clothing and bring an open mind.</p>
                </div>
                
                <div class="faq-item">
                    <h3>Are there classes for beginners?</h3>
                    <p>Absolutely! We offer specific beginner-friendly classes and workshops designed to introduce you to meditation in a supportive environment.</p>
                </div>
                
                <div class="faq-item">
                    <h3>What if I need to cancel my booking?</h3>
                    <p>We offer full refunds for cancellations made at least 24 hours in advance. Please contact us as soon as possible if you need to cancel.</p>
                </div>
                
            </div>
        </section>
        
    </div>
</main>

<style>
/* Contact Page Styles */
.contact-header {
    text-align: center;
    margin: 100px 0 3rem 0;
}

.contact-header h1 {
    font-size: 3rem;
    color: #333;
    margin-bottom: 1.5rem;
}

.contact-header p {
    font-size: 1.1rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

.contact-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 4rem;
    margin-bottom: 4rem;
}

/* Contact Form */
.contact-form-section h2 {
    color: #333;
    margin-bottom: 2rem;
    font-size: 2rem;
}

.contact-form {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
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
    color: #333;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 0.75rem;
    border: 2px solid #ddd;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #6B73FF;
    outline: none;
}

.form-group textarea {
    resize: vertical;
    min-height: 120px;
}

.checkbox-label {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
    cursor: pointer;
    color: #666;
    line-height: 1.5;
}

.checkbox-label input[type="checkbox"] {
    width: auto;
    margin: 0;
}

/* Contact Info */
.contact-info-section h2 {
    color: #333;
    margin-bottom: 2rem;
    font-size: 2rem;
}

.contact-info-cards {
    display: grid;
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.info-card {
    background: white;
    padding: 1.5rem;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    transition: transform 0.3s ease;
}

.info-card:hover {
    transform: translateY(-2px);
}

.info-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #6B73FF 0%, #9B59B6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.info-content h3 {
    color: #333;
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.info-content p {
    color: #666;
    line-height: 1.5;
    margin: 0;
}

/* Social Section */
.social-section {
    margin-bottom: 3rem;
    text-align: center;
}

.social-section h3 {
    color: #333;
    margin-bottom: 1.5rem;
}

.social-links {
    display: flex;
    justify-content: center;
    gap: 1rem;
}

.social-link {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-link:hover {
    transform: translateY(-3px);
    color: white;
}

.social-link.facebook { background: #3b5998; }
.social-link.twitter { background: #1da1f2; }
.social-link.instagram { background: linear-gradient(45deg, #405de6, #5851db, #833ab4, #c13584, #e1306c, #fd1d1d); }
.social-link.youtube { background: #ff0000; }
.social-link.linkedin { background: #0077b5; }

/* Quick Actions */
.quick-actions h3 {
    color: #333;
    margin-bottom: 1.5rem;
}

.action-buttons {
    display: grid;
    gap: 1rem;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 10px;
    text-decoration: none;
    color: #333;
    transition: all 0.3s ease;
}

.action-btn:hover {
    background: #6B73FF;
    color: white;
    transform: translateX(5px);
}

.action-btn i {
    width: 30px;
    text-align: center;
}

/* Map Section */
.map-section {
    margin-bottom: 4rem;
}

.map-section h2 {
    text-align: center;
    color: #333;
    margin-bottom: 2rem;
    font-size: 2.5rem;
}

.map-container {
    margin-bottom: 3rem;
}

.map-placeholder {
    height: 400px;
    background: linear-gradient(135deg, rgba(107, 115, 255, 0.1) 0%, rgba(155, 89, 182, 0.1) 100%);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px dashed #6B73FF;
}

.map-content {
    text-align: center;
}

.map-content i {
    font-size: 3rem;
    color: #6B73FF;
    margin-bottom: 1rem;
}

.map-content h3 {
    color: #333;
    margin-bottom: 0.5rem;
}

.map-content p {
    color: #666;
    margin-bottom: 1.5rem;
}

.directions-info h3 {
    color: #333;
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
}

.directions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
}

.direction-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.direction-item i {
    width: 40px;
    height: 40px;
    background: #6B73FF;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.direction-item h4 {
    color: #333;
    margin-bottom: 0.5rem;
}

.direction-item p {
    color: #666;
    line-height: 1.5;
    margin: 0;
}

/* FAQ Section */
.contact-faq {
    background: #f8f9fa;
    padding: 4rem 2rem;
    border-radius: 20px;
}

.contact-faq h2 {
    text-align: center;
    color: #333;
    margin-bottom: 3rem;
    font-size: 2.5rem;
}

.faq-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.faq-item {
    background: white;
    padding: 2rem;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.faq-item h3 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.faq-item p {
    color: #666;
    line-height: 1.6;
    margin: 0;
}

/* Responsive Design */
@media (max-width: 768px) {
    .contact-content {
        grid-template-columns: 1fr;
        gap: 3rem;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .contact-header h1 {
        font-size: 2rem;
    }
    
    .social-links {
        flex-wrap: wrap;
    }
    
    .directions-grid {
        grid-template-columns: 1fr;
    }
    
    .faq-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
jQuery(document).ready(function($) {
    // Contact form submission
    $('.contact-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('button[type="submit"]');
        var originalText = submitBtn.text();
        
        // Basic validation
        var isValid = true;
        var name = form.find('#contact_name').val().trim();
        var email = form.find('#contact_email').val().trim();
        var message = form.find('#contact_message').val().trim();
        
        if (!name || !email || !message) {
            showNotification('error', 'Please fill in all required fields.');
            return;
        }
        
        if (!isValidEmail(email)) {
            showNotification('error', 'Please enter a valid email address.');
            return;
        }
        
        // Show loading state
        submitBtn.html('<span class="loading"></span> Sending Message...').prop('disabled', true);
        
        // Simulate form submission
        setTimeout(function() {
            showNotification('success', 'Thank you for your message! We\'ll get back to you within 24 hours.');
            submitBtn.text(originalText).prop('disabled', false);
            form[0].reset();
        }, 2000);
    });
    
    function isValidEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
});
</script>

<?php get_footer(); ?>