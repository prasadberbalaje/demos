    </div><!-- #page -->

    <footer id="colophon" class="site-footer">
        <div class="footer-content">
            <div class="container">
                <div class="footer-widgets">
                    <div class="footer-widget-area">
                        <?php if (is_active_sidebar('footer-1')) : ?>
                            <?php dynamic_sidebar('footer-1'); ?>
                        <?php else : ?>
                            <div class="default-footer-content">
                                <h3>Contact Us</h3>
                                <p><i class="fas fa-map-marker-alt"></i> 123 Serenity Lane, Peaceful City, PC 12345</p>
                                <p><i class="fas fa-phone"></i> (555) 123-CALM</p>
                                <p><i class="fas fa-envelope"></i> info@meditationsanctuary.com</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="footer-widget-area">
                        <?php if (is_active_sidebar('footer-2')) : ?>
                            <?php dynamic_sidebar('footer-2'); ?>
                        <?php else : ?>
                            <div class="default-footer-content">
                                <h3>Quick Links</h3>
                                <ul>
                                    <li><a href="/classes">Classes</a></li>
                                    <li><a href="/instructors">Instructors</a></li>
                                    <li><a href="/blog">Blog</a></li>
                                    <li><a href="/contact">Contact</a></li>
                                </ul>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="footer-widget-area">
                        <div class="social-links">
                            <h3>Follow Us</h3>
                            <div class="social-icons">
                                <a href="#" class="social-icon facebook"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-icon instagram"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-icon youtube"><i class="fab fa-youtube"></i></a>
                                <a href="#" class="social-icon twitter"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                        
                        <div class="newsletter-signup">
                            <h4>Stay Mindful</h4>
                            <p>Subscribe to our newsletter for meditation tips and class updates.</p>
                            <form class="newsletter-form">
                                <input type="email" placeholder="Your email address" required>
                                <button type="submit">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="footer-bottom">
                    <div class="footer-info">
                        <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
                        <p>Find your inner peace through mindful meditation.</p>
                    </div>
                    
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class'     => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                    ));
                    ?>
                </div>
            </div>
        </div>
    </footer><!-- #colophon -->

    <!-- Meditation Timer Modal -->
    <div id="meditation-timer" class="timer-modal">
        <div class="timer-content">
            <span class="close-timer">&times;</span>
            <h3>Meditation Timer</h3>
            <div class="timer-display">
                <div class="time-display">
                    <span id="minutes">05</span>:<span id="seconds">00</span>
                </div>
                <div class="timer-controls">
                    <button class="timer-btn-sm" data-time="300">5 min</button>
                    <button class="timer-btn-sm" data-time="600">10 min</button>
                    <button class="timer-btn-sm" data-time="900">15 min</button>
                    <button class="timer-btn-sm" data-time="1200">20 min</button>
                    <button class="timer-btn-sm" data-time="1800">30 min</button>
                </div>
                <div class="timer-actions">
                    <button id="start-timer" class="btn-primary">Start</button>
                    <button id="pause-timer" class="btn-secondary" style="display: none;">Pause</button>
                    <button id="reset-timer" class="btn-tertiary">Reset</button>
                </div>
            </div>
            <div class="timer-settings">
                <label>
                    <input type="checkbox" id="chime-sound"> 
                    Play chime when finished
                </label>
            </div>
        </div>
    </div>

    <?php wp_footer(); ?>

    <!-- Custom scripts -->
    <script>
    // Simple newsletter signup
    document.querySelector('.newsletter-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const email = this.querySelector('input[type="email"]').value;
        if (email) {
            alert('Thank you for subscribing! You will receive our latest meditation tips and updates.');
            this.querySelector('input[type="email"]').value = '';
        }
    });
    </script>

</body>
</html>