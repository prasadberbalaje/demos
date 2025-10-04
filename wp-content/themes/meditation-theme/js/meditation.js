jQuery(document).ready(function($) {
    
    // Mobile Menu Toggle
    $('.menu-toggle').on('click', function() {
        $(this).toggleClass('active');
        $('.main-navigation').toggleClass('toggled');
    });
    
    // Smooth Scrolling for Anchor Links
    $('a[href*="#"]:not([href="#"])').click(function() {
        if (location.pathname.replace(/^\//, '') == this.pathname.replace(/^\//, '') && location.hostname == this.hostname) {
            var target = $(this.hash);
            target = target.length ? target : $('[name=' + this.hash.slice(1) + ']');
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 1000);
                return false;
            }
        }
    });
    
    // Header Scroll Effect
    $(window).scroll(function() {
        var scroll = $(window).scrollTop();
        if (scroll >= 50) {
            $('.site-header').addClass('scrolled');
        } else {
            $('.site-header').removeClass('scrolled');
        }
    });
    
    // Fade in elements on scroll
    function fadeInOnScroll() {
        $('.fade-in-element').each(function() {
            var elementTop = $(this).offset().top;
            var elementBottom = elementTop + $(this).outerHeight();
            var viewportTop = $(window).scrollTop();
            var viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('fade-in');
            }
        });
    }
    
    $(window).scroll(fadeInOnScroll);
    fadeInOnScroll(); // Run on page load
    
    // Event Registration Form
    $('.event-registration-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('.submit-btn');
        var originalText = submitBtn.text();
        
        // Show loading state
        submitBtn.html('<span class="loading"></span> Processing...').prop('disabled', true);
        
        var formData = {
            action: 'event_registration',
            nonce: meditation_ajax.nonce,
            event_id: form.find('input[name="event_id"]').val(),
            user_name: form.find('input[name="user_name"]').val(),
            user_email: form.find('input[name="user_email"]').val(),
            user_phone: form.find('input[name="user_phone"]').val()
        };
        
        $.ajax({
            url: meditation_ajax.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.data);
                    form[0].reset();
                } else {
                    showNotification('error', response.data);
                }
            },
            error: function() {
                showNotification('error', 'An error occurred. Please try again.');
            },
            complete: function() {
                submitBtn.text(originalText).prop('disabled', false);
            }
        });
    });
    
    // Payment Form Handling
    $('.payment-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('.submit-btn');
        var originalText = submitBtn.text();
        
        // Basic form validation
        var isValid = true;
        form.find('input[required]').each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        });
        
        if (!isValid) {
            showNotification('error', 'Please fill in all required fields.');
            return;
        }
        
        // Show loading state
        submitBtn.html('<span class="loading"></span> Processing Payment...').prop('disabled', true);
        
        // Simulate payment processing (in real implementation, integrate with Stripe/PayPal)
        setTimeout(function() {
            showNotification('success', 'Payment processed successfully!');
            submitBtn.text(originalText).prop('disabled', false);
            form[0].reset();
        }, 2000);
    });
    
    // Newsletter Subscription
    $('.newsletter-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var email = form.find('input[type="email"]').val();
        var submitBtn = form.find('button');
        var originalText = submitBtn.text();
        
        if (!isValidEmail(email)) {
            showNotification('error', 'Please enter a valid email address.');
            return;
        }
        
        submitBtn.html('<span class="loading"></span>').prop('disabled', true);
        
        // Simulate subscription process
        setTimeout(function() {
            showNotification('success', 'Successfully subscribed to newsletter!');
            submitBtn.text(originalText).prop('disabled', false);
            form[0].reset();
        }, 1500);
    });
    
    // Notification System
    function showNotification(type, message) {
        var notification = $('<div class="notification notification-' + type + '">' +
            '<span class="notification-message">' + message + '</span>' +
            '<button class="notification-close">&times;</button>' +
            '</div>');
        
        $('body').append(notification);
        
        setTimeout(function() {
            notification.addClass('show');
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            removeNotification(notification);
        }, 5000);
        
        // Manual close
        notification.find('.notification-close').on('click', function() {
            removeNotification(notification);
        });
    }
    
    function removeNotification(notification) {
        notification.removeClass('show');
        setTimeout(function() {
            notification.remove();
        }, 300);
    }
    
    // Email validation helper
    function isValidEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    // Search functionality
    $('.search-form').on('submit', function(e) {
        var searchTerm = $(this).find('input[type="search"]').val().trim();
        if (!searchTerm) {
            e.preventDefault();
            showNotification('error', 'Please enter a search term.');
        }
    });
    
    // Image lazy loading
    function lazyLoadImages() {
        $('img[data-src]').each(function() {
            var img = $(this);
            var rect = this.getBoundingClientRect();
            
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                img.attr('src', img.data('src'));
                img.removeAttr('data-src');
                img.addClass('loaded');
            }
        });
    }
    
    $(window).scroll(lazyLoadImages);
    lazyLoadImages(); // Run on page load
    
    // Parallax effect for hero section
    $(window).scroll(function() {
        var scrolled = $(this).scrollTop();
        var hero = $('.hero-section');
        var rate = scrolled * -0.5;
        
        hero.css('transform', 'translateY(' + rate + 'px)');
    });
    
    // Counter animation
    function animateCounters() {
        $('.counter').each(function() {
            var counter = $(this);
            var target = parseInt(counter.data('count'));
            var current = 0;
            var increment = target / 100;
            
            var timer = setInterval(function() {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                counter.text(Math.floor(current));
            }, 20);
        });
    }
    
    // Trigger counter animation when in view
    $(window).scroll(function() {
        $('.counter').each(function() {
            var counter = $(this);
            if (!counter.hasClass('animated') && isInViewport(counter[0])) {
                counter.addClass('animated');
                animateCounters();
            }
        });
    });
    
    // Check if element is in viewport
    function isInViewport(element) {
        var rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }
    
    // Modal functionality
    $('.modal-trigger').on('click', function(e) {
        e.preventDefault();
        var targetModal = $($(this).attr('href'));
        targetModal.addClass('show');
        $('body').addClass('modal-open');
    });
    
    $('.modal-close, .modal-overlay').on('click', function() {
        $('.modal').removeClass('show');
        $('body').removeClass('modal-open');
    });
    
    // Escape key to close modal
    $(document).keyup(function(e) {
        if (e.keyCode === 27) { // Escape key
            $('.modal').removeClass('show');
            $('body').removeClass('modal-open');
        }
    });
    
    // Form field focus effects
    $('.form-field input, .form-field textarea').on('focus blur', function() {
        $(this).parent().toggleClass('focused');
    });
    
    // Add to calendar functionality
    $('.add-to-calendar').on('click', function(e) {
        e.preventDefault();
        
        var eventTitle = $(this).data('title');
        var eventDate = $(this).data('date');
        var eventTime = $(this).data('time');
        var eventLocation = $(this).data('location');
        
        // Generate Google Calendar URL
        var googleCalendarUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text=' +
            encodeURIComponent(eventTitle) +
            '&dates=' + formatDateForCalendar(eventDate, eventTime) +
            '&location=' + encodeURIComponent(eventLocation);
        
        window.open(googleCalendarUrl, '_blank');
    });
    
    function formatDateForCalendar(date, time) {
        // Convert date and time to Google Calendar format (YYYYMMDDTHHMMSSZ)
        var dateTime = new Date(date + ' ' + time);
        return dateTime.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z';
    }
    
    // Initialize tooltips
    $('[data-tooltip]').hover(
        function() {
            var tooltip = $('<div class="tooltip">' + $(this).data('tooltip') + '</div>');
            $('body').append(tooltip);
            
            var pos = $(this).offset();
            tooltip.css({
                top: pos.top - tooltip.outerHeight() - 10,
                left: pos.left + ($(this).outerWidth() / 2) - (tooltip.outerWidth() / 2)
            }).addClass('show');
        },
        function() {
            $('.tooltip').remove();
        }
    );
    
});

// Add CSS for notifications and other dynamic elements
var dynamicCSS = `
    <style>
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #333;
            color: white;
            padding: 15px 20px;
            border-radius: 5px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 10000;
            min-width: 300px;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        .notification-success {
            background: #28a745;
        }
        
        .notification-error {
            background: #dc3545;
        }
        
        .notification-close {
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            float: right;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .form-field.focused label {
            color: #6B73FF;
        }
        
        .form-field input.error,
        .form-field textarea.error {
            border-color: #dc3545;
        }
        
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 9999;
        }
        
        .modal.show {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            position: relative;
            transform: scale(0.8);
            transition: transform 0.3s ease;
        }
        
        .modal.show .modal-content {
            transform: scale(1);
        }
        
        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
        }
        
        body.modal-open {
            overflow: hidden;
        }
        
        .tooltip {
            position: absolute;
            background: #333;
            color: white;
            padding: 8px 12px;
            border-radius: 4px;
            font-size: 14px;
            z-index: 9999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .tooltip.show {
            opacity: 1;
        }
        
        .tooltip::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 5px solid transparent;
            border-top-color: #333;
        }
        
        .site-header.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        
        .fade-in-element {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }
        
        .fade-in-element.fade-in {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
`;

jQuery(document).ready(function() {
    jQuery('head').append(dynamicCSS);
});