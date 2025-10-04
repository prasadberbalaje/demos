/**
 * Main JavaScript for Meditation Theme
 */

(function($) {
    'use strict';

    // DOM ready
    $(document).ready(function() {
        initMobileMenu();
        initSmoothScroll();
        initScrollEffects();
        initTimerModal();
        initClassFilters();
        initBookingForm();
        initContactForm();
        initNewsletterForm();
    });

    // Mobile menu functionality
    function initMobileMenu() {
        $('.menu-toggle').on('click', function() {
            $(this).toggleClass('active');
            $('.menu-container').toggleClass('active');
        });

        // Close mobile menu when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.main-navigation').length) {
                $('.menu-toggle').removeClass('active');
                $('.menu-container').removeClass('active');
            }
        });

        // Close mobile menu when window is resized
        $(window).on('resize', function() {
            if ($(window).width() > 768) {
                $('.menu-toggle').removeClass('active');
                $('.menu-container').removeClass('active');
            }
        });
    }

    // Smooth scrolling for anchor links
    function initSmoothScroll() {
        $('a[href^="#"]').on('click', function(e) {
            const target = $(this.getAttribute('href'));
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800, 'easeInOutCubic');
            }
        });
    }

    // Header scroll effects
    function initScrollEffects() {
        const header = $('.site-header');
        let lastScrollTop = 0;

        $(window).on('scroll', function() {
            const scrollTop = $(this).scrollTop();
            
            // Add/remove scrolled class
            if (scrollTop > 50) {
                header.addClass('scrolled');
            } else {
                header.removeClass('scrolled');
            }

            // Hide/show header on scroll
            if (scrollTop > lastScrollTop && scrollTop > 200) {
                header.addClass('header-hidden');
            } else {
                header.removeClass('header-hidden');
            }
            
            lastScrollTop = scrollTop;
        });

        // Parallax effect for hero section
        $(window).on('scroll', function() {
            const scrolled = $(window).scrollTop();
            const parallax = $('.hero-section');
            const speed = 0.5;
            
            parallax.css('transform', `translateY(${scrolled * speed}px)`);
        });
    }

    // Timer modal functionality
    function initTimerModal() {
        const modal = $('#meditation-timer');
        const timerBtns = $('.timer-btn, a[href="#meditation-timer"]');
        const closeBtn = $('.close-timer');

        // Open modal
        timerBtns.on('click', function(e) {
            e.preventDefault();
            modal.addClass('active');
            $('body').addClass('modal-open');
        });

        // Close modal
        closeBtn.on('click', function() {
            modal.removeClass('active');
            $('body').removeClass('modal-open');
        });

        // Close on outside click
        modal.on('click', function(e) {
            if (e.target === this) {
                modal.removeClass('active');
                $('body').removeClass('modal-open');
            }
        });

        // ESC key to close
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && modal.hasClass('active')) {
                modal.removeClass('active');
                $('body').removeClass('modal-open');
            }
        });
    }

    // Class filters (if on classes page)
    function initClassFilters() {
        if (!$('.classes-filter').length) return;

        $('.filter-btn').on('click', function() {
            const filter = $(this).data('filter');
            
            // Update active filter button
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');

            // Filter classes
            if (filter === 'all') {
                $('.class-card').fadeIn();
            } else {
                $('.class-card').hide();
                $(`.class-card[data-level="${filter}"]`).fadeIn();
            }
        });
    }

    // Booking form functionality
    function initBookingForm() {
        $('.booking-form').on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.text();

            // Show loading state
            submitBtn.text('Processing...').prop('disabled', true);

            // Simulate form processing (replace with actual AJAX call)
            setTimeout(function() {
                // Show success message
                showNotification('Booking request submitted successfully! We will contact you soon.', 'success');
                
                // Reset form
                $('.booking-form')[0].reset();
                
                // Restore button
                submitBtn.text(originalText).prop('disabled', false);
                
                // Redirect to payment if needed
                // window.location.href = '/payment';
            }, 2000);
        });
    }

    // Contact form functionality
    function initContactForm() {
        $('.contact-form').on('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.text();

            // Show loading state
            submitBtn.text('Sending...').prop('disabled', true);

            // Simulate form processing
            setTimeout(function() {
                showNotification('Message sent successfully! We will get back to you soon.', 'success');
                $('.contact-form')[0].reset();
                submitBtn.text(originalText).prop('disabled', false);
            }, 1500);
        });
    }

    // Newsletter form
    function initNewsletterForm() {
        $('.newsletter-form').on('submit', function(e) {
            e.preventDefault();
            
            const email = $(this).find('input[type="email"]').val();
            const submitBtn = $(this).find('button[type="submit"]');
            const originalText = submitBtn.text();

            if (!email) {
                showNotification('Please enter a valid email address.', 'error');
                return;
            }

            // Show loading state
            submitBtn.text('Subscribing...').prop('disabled', true);

            // Simulate subscription
            setTimeout(function() {
                showNotification('Successfully subscribed to our newsletter!', 'success');
                $('.newsletter-form input[type="email"]').val('');
                submitBtn.text(originalText).prop('disabled', false);
            }, 1000);
        });
    }

    // Utility function to show notifications
    function showNotification(message, type = 'info') {
        const notification = $(`
            <div class="notification notification-${type}">
                <span>${message}</span>
                <button class="notification-close">&times;</button>
            </div>
        `);

        // Add to page
        $('body').append(notification);

        // Show notification
        setTimeout(() => notification.addClass('show'), 100);

        // Auto hide after 5 seconds
        setTimeout(() => {
            notification.removeClass('show');
            setTimeout(() => notification.remove(), 300);
        }, 5000);

        // Manual close
        notification.find('.notification-close').on('click', function() {
            notification.removeClass('show');
            setTimeout(() => notification.remove(), 300);
        });
    }

    // Lazy loading for images
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });

            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }

    // Progress tracking for classes
    function updateProgress(classId, progress) {
        if (typeof(Storage) !== "undefined") {
            localStorage.setItem(`class_progress_${classId}`, progress);
            
            // Update UI
            $(`.progress-bar[data-class="${classId}"]`).css('width', `${progress}%`);
            
            // Save to server via AJAX
            $.ajax({
                url: meditation_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'update_class_progress',
                    class_id: classId,
                    progress: progress,
                    nonce: meditation_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        console.log('Progress saved successfully');
                    }
                }
            });
        }
    }

    // Load saved progress on page load
    function loadSavedProgress() {
        $('.progress-bar').each(function() {
            const classId = $(this).data('class');
            const savedProgress = localStorage.getItem(`class_progress_${classId}`);
            
            if (savedProgress) {
                $(this).css('width', `${savedProgress}%`);
            }
        });
    }

    // Initialize on page load
    $(window).on('load', function() {
        initLazyLoading();
        loadSavedProgress();
    });

    // Expose functions globally if needed
    window.meditationTheme = {
        showNotification: showNotification,
        updateProgress: updateProgress
    };

})(jQuery);

// Add notification styles dynamically
const notificationStyles = `
<style>
.notification {
    position: fixed;
    top: 100px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    color: white;
    font-weight: 500;
    z-index: 10001;
    transform: translateX(400px);
    opacity: 0;
    transition: all 0.3s ease;
    max-width: 400px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
}

.notification.show {
    transform: translateX(0);
    opacity: 1;
}

.notification-success {
    background: #48BB78;
}

.notification-error {
    background: #F56565;
}

.notification-info {
    background: #4299E1;
}

.notification-warning {
    background: #ED8936;
}

.notification-close {
    background: none;
    border: none;
    color: white;
    font-size: 1.5rem;
    cursor: pointer;
    padding: 0;
    line-height: 1;
}

.modal-open {
    overflow: hidden;
}

.header-hidden {
    transform: translateY(-100%);
}

.scrolled {
    background: rgba(255, 255, 255, 0.98);
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}
</style>
`;

document.head.insertAdjacentHTML('beforeend', notificationStyles);