// Meditation Payment Gateway JavaScript

jQuery(document).ready(function($) {
    
    // Initialize Stripe
    var stripe;
    var elements;
    var card;
    
    if (typeof Stripe !== 'undefined' && meditation_payment_ajax.stripe_publishable_key) {
        stripe = Stripe(meditation_payment_ajax.stripe_publishable_key);
        elements = stripe.elements();
        
        // Custom styling for Stripe elements
        var style = {
            base: {
                fontSize: '16px',
                color: '#424770',
                '::placeholder': {
                    color: '#aab7c4',
                },
                padding: '10px 12px',
            },
            invalid: {
                color: '#9e2146',
            },
        };
        
        // Create card element
        card = elements.create('card', {style: style});
    }
    
    // Mount Stripe card element if container exists
    if ($('#stripe-card-element').length && card) {
        card.mount('#stripe-card-element');
        
        // Handle real-time validation errors from the card Element
        card.on('change', function(event) {
            var displayError = document.getElementById('stripe-card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
                displayError.style.display = 'block';
            } else {
                displayError.textContent = '';
                displayError.style.display = 'none';
            }
        });
    }
    
    // Payment method selection
    $('.payment-method-selector input[type="radio"]').on('change', function() {
        var method = $(this).val();
        
        $('.payment-method-details').hide();
        $('#' + method + '-details').show();
        
        // Update form action or behavior based on payment method
        $('.payment-form').attr('data-payment-method', method);
    });
    
    // Enhanced event registration form submission
    $('.event-registration-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('.submit-btn');
        var originalText = submitBtn.text();
        var paymentMethod = form.find('input[name="payment_method"]:checked').val() || 'stripe';
        var eventPrice = parseFloat(form.find('input[name="event_price"]').val()) || 0;
        
        // Validate form
        if (!validateForm(form)) {
            return;
        }
        
        submitBtn.html('<span class="loading"></span> Processing...').prop('disabled', true);
        
        if (eventPrice > 0) {
            // Process payment
            if (paymentMethod === 'stripe') {
                processStripePayment(form, submitBtn, originalText);
            } else if (paymentMethod === 'paypal') {
                processPayPalPayment(form, submitBtn, originalText);
            }
        } else {
            // Free event registration
            processFreeRegistration(form, submitBtn, originalText);
        }
    });
    
    // Service booking form submission
    $('.service-booking-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var submitBtn = form.find('.submit-btn');
        var originalText = submitBtn.text();
        var paymentMethod = form.find('input[name="payment_method"]:checked').val() || 'stripe';
        
        if (!validateForm(form)) {
            return;
        }
        
        submitBtn.html('<span class="loading"></span> Processing Payment...').prop('disabled', true);
        
        if (paymentMethod === 'stripe') {
            processStripePayment(form, submitBtn, originalText);
        } else if (paymentMethod === 'paypal') {
            processPayPalPayment(form, submitBtn, originalText);
        }
    });
    
    function validateForm(form) {
        var isValid = true;
        var errors = [];
        
        // Check required fields
        form.find('input[required], select[required], textarea[required]').each(function() {
            var field = $(this);
            var value = field.val().trim();
            
            if (!value) {
                isValid = false;
                field.addClass('error');
                errors.push(field.attr('name') + ' is required');
            } else {
                field.removeClass('error');
            }
        });
        
        // Validate email
        var emailField = form.find('input[type="email"]');
        if (emailField.length && !isValidEmail(emailField.val())) {
            isValid = false;
            emailField.addClass('error');
            errors.push('Please enter a valid email address');
        }
        
        // Validate payment fields if required
        var amount = parseFloat(form.find('input[name="amount"], input[name="event_price"]').val());
        if (amount > 0) {
            var paymentMethod = form.find('input[name="payment_method"]:checked').val();
            
            if (paymentMethod === 'stripe') {
                // Stripe validation will be handled in processStripePayment
            } else if (paymentMethod === 'paypal') {
                // PayPal validation
                if (!form.find('input[name="paypal_email"]').val()) {
                    isValid = false;
                    errors.push('PayPal email is required');
                }
            }
        }
        
        if (!isValid) {
            showNotification('error', 'Please fill in all required fields correctly.');
        }
        
        return isValid;
    }
    
    function processStripePayment(form, submitBtn, originalText) {
        if (!stripe || !card) {
            showNotification('error', 'Stripe is not properly configured.');
            resetButton(submitBtn, originalText);
            return;
        }
        
        var formData = getFormData(form);
        
        // Create payment method
        stripe.createPaymentMethod({
            type: 'card',
            card: card,
            billing_details: {
                name: formData.user_name || formData.billing_name,
                email: formData.user_email,
            },
        }).then(function(result) {
            if (result.error) {
                showNotification('error', result.error.message);
                resetButton(submitBtn, originalText);
            } else {
                // Submit payment to server
                submitPayment(form, result.paymentMethod.id, submitBtn, originalText);
            }
        });
    }
    
    function processPayPalPayment(form, submitBtn, originalText) {
        // For demo purposes, simulate PayPal payment
        var formData = getFormData(form);
        
        setTimeout(function() {
            // Simulate PayPal payment success
            submitPayment(form, 'paypal_simulation_token', submitBtn, originalText);
        }, 2000);
    }
    
    function processFreeRegistration(form, submitBtn, originalText) {
        var formData = getFormData(form);
        formData.action = 'event_registration';
        formData.nonce = meditation_payment_ajax.nonce;
        
        $.ajax({
            url: meditation_payment_ajax.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.data);
                    form[0].reset();
                    
                    // Redirect or update UI
                    setTimeout(function() {
                        window.location.reload();
                    }, 2000);
                } else {
                    showNotification('error', response.data);
                }
            },
            error: function() {
                showNotification('error', 'Registration failed. Please try again.');
            },
            complete: function() {
                resetButton(submitBtn, originalText);
            }
        });
    }
    
    function submitPayment(form, paymentMethodId, submitBtn, originalText) {
        var formData = getFormData(form);
        formData.action = 'process_stripe_payment';
        formData.nonce = meditation_payment_ajax.nonce;
        formData.payment_method_id = paymentMethodId;
        
        $.ajax({
            url: meditation_payment_ajax.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    showNotification('success', response.data.message);
                    form[0].reset();
                    
                    // Show success page or redirect
                    showPaymentSuccess(response.data);
                } else {
                    showNotification('error', response.data);
                }
            },
            error: function() {
                showNotification('error', 'Payment processing failed. Please try again.');
            },
            complete: function() {
                resetButton(submitBtn, originalText);
            }
        });
    }
    
    function getFormData(form) {
        var data = {};
        
        form.find('input, select, textarea').each(function() {
            var field = $(this);
            var name = field.attr('name');
            var type = field.attr('type');
            
            if (name) {
                if (type === 'checkbox' || type === 'radio') {
                    if (field.is(':checked')) {
                        data[name] = field.val();
                    }
                } else {
                    data[name] = field.val();
                }
            }
        });
        
        return data;
    }
    
    function showPaymentSuccess(data) {
        var modal = $('<div class="payment-success-modal">' +
            '<div class="modal-content">' +
                '<div class="success-icon">' +
                    '<i class="fas fa-check-circle"></i>' +
                '</div>' +
                '<h2>Payment Successful!</h2>' +
                '<p>Thank you for your payment. Here are your details:</p>' +
                '<div class="payment-details">' +
                    '<p><strong>Transaction ID:</strong> ' + (data.transaction_id || 'N/A') + '</p>' +
                    '<p><strong>Amount:</strong> $' + (data.amount || '0.00') + '</p>' +
                '</div>' +
                '<div class="success-actions">' +
                    '<button class="btn btn-primary" onclick="window.print()">Print Receipt</button>' +
                    '<button class="btn btn-outline close-modal">Close</button>' +
                '</div>' +
            '</div>' +
        '</div>');
        
        $('body').append(modal);
        modal.show();
        
        modal.find('.close-modal').on('click', function() {
            modal.remove();
            window.location.reload();
        });
        
        // Auto-close after 10 seconds
        setTimeout(function() {
            if (modal.is(':visible')) {
                modal.remove();
                window.location.reload();
            }
        }, 10000);
    }
    
    function resetButton(button, originalText) {
        button.text(originalText).prop('disabled', false);
    }
    
    function isValidEmail(email) {
        var regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return regex.test(email);
    }
    
    // Payment plan selection
    $('.payment-plan').on('click', function() {
        $('.payment-plan').removeClass('selected');
        $(this).addClass('selected');
        
        var plan = $(this).data('plan');
        var amount = $(this).data('amount');
        
        $('.selected-plan-name').text($(this).find('.plan-name').text());
        $('.selected-plan-amount').text('$' + amount);
        $('.payment-form input[name="amount"]').val(amount);
        $('.payment-form input[name="plan"]').val(plan);
    });
    
    // Coupon code functionality
    $('.apply-coupon-btn').on('click', function() {
        var couponCode = $('.coupon-input').val().trim();
        var button = $(this);
        var originalText = button.text();
        
        if (!couponCode) {
            showNotification('error', 'Please enter a coupon code.');
            return;
        }
        
        button.html('<span class="loading"></span>').prop('disabled', true);
        
        // Simulate coupon validation
        setTimeout(function() {
            // Demo coupon codes
            var validCoupons = {
                'FIRST10': 0.10,
                'WELCOME20': 0.20,
                'STUDENT15': 0.15
            };
            
            if (validCoupons[couponCode.toUpperCase()]) {
                var discount = validCoupons[couponCode.toUpperCase()];
                var currentAmount = parseFloat($('.payment-form input[name="amount"]').val()) || 0;
                var discountAmount = currentAmount * discount;
                var newAmount = currentAmount - discountAmount;
                
                $('.payment-form input[name="amount"]').val(newAmount.toFixed(2));
                $('.selected-plan-amount').html('$' + newAmount.toFixed(2) + ' <small>(was $' + currentAmount.toFixed(2) + ')</small>');
                
                showNotification('success', 'Coupon applied! You saved $' + discountAmount.toFixed(2));
                $('.coupon-section').addClass('applied');
                button.text('Applied').addClass('applied');
            } else {
                showNotification('error', 'Invalid coupon code.');
                button.text(originalText).prop('disabled', false);
            }
        }, 1500);
    });
    
    // Real-time form validation
    $('.payment-form input, .event-registration-form input').on('blur', function() {
        var field = $(this);
        var value = field.val().trim();
        var type = field.attr('type');
        var required = field.attr('required');
        
        if (required && !value) {
            field.addClass('error');
        } else if (type === 'email' && value && !isValidEmail(value)) {
            field.addClass('error');
        } else {
            field.removeClass('error');
        }
    });
    
    // Auto-format card input for demo
    $('input[name="card_number"]').on('input', function() {
        var value = $(this).val().replace(/\D/g, '');
        var formattedValue = value.replace(/(\d{4})(?=\d)/g, '$1 ');
        $(this).val(formattedValue);
    });
    
    $('input[name="expiry_date"]').on('input', function() {
        var value = $(this).val().replace(/\D/g, '');
        if (value.length >= 2) {
            value = value.substring(0, 2) + '/' + value.substring(2, 4);
        }
        $(this).val(value);
    });
    
});

// Additional CSS for payment elements
var paymentCSS = `
<style>
.payment-success-modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
}

.payment-success-modal .modal-content {
    background: white;
    padding: 3rem;
    border-radius: 15px;
    text-align: center;
    max-width: 500px;
    width: 90%;
}

.success-icon {
    font-size: 4rem;
    color: #28a745;
    margin-bottom: 1rem;
}

.payment-details {
    background: #f8f9fa;
    padding: 1.5rem;
    border-radius: 10px;
    margin: 2rem 0;
    text-align: left;
}

.success-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 2rem;
}

.payment-plan {
    border: 2px solid #ddd;
    border-radius: 15px;
    padding: 2rem;
    margin-bottom: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
}

.payment-plan:hover {
    border-color: #6B73FF;
    transform: translateY(-2px);
}

.payment-plan.selected {
    border-color: #6B73FF;
    background: rgba(107, 115, 255, 0.1);
}

.plan-name {
    font-size: 1.5rem;
    font-weight: 600;
    color: #333;
}

.plan-price {
    font-size: 2rem;
    color: #6B73FF;
    font-weight: bold;
}

.coupon-section {
    margin: 2rem 0;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.coupon-section.applied {
    background: #d4edda;
    border: 1px solid #c3e6cb;
}

.coupon-input {
    flex: 1;
    margin-right: 0.5rem;
}

.apply-coupon-btn.applied {
    background: #28a745;
    color: white;
}

.form-group input.error,
.form-group select.error,
.form-group textarea.error {
    border-color: #dc3545;
    background-color: #fff5f5;
}

.payment-method-selector {
    margin-bottom: 2rem;
}

.payment-method-option {
    display: flex;
    align-items: center;
    padding: 1rem;
    border: 2px solid #ddd;
    border-radius: 10px;
    margin-bottom: 0.5rem;
    cursor: pointer;
}

.payment-method-option input[type="radio"] {
    margin-right: 1rem;
}

.payment-method-option:hover {
    border-color: #6B73FF;
}

.payment-method-details {
    display: none;
    margin-top: 1rem;
    padding: 1.5rem;
    background: #f8f9fa;
    border-radius: 10px;
}

#stripe-card-element {
    padding: 10px 12px;
    border: 2px solid #ddd;
    border-radius: 8px;
    background: white;
}

#stripe-card-errors {
    color: #dc3545;
    font-size: 14px;
    margin-top: 0.5rem;
    display: none;
}
</style>
`;

jQuery(document).ready(function() {
    jQuery('head').append(paymentCSS);
});