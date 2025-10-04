/**
 * Payment Gateway JavaScript
 * Handles Stripe payment integration for class bookings and memberships
 */

(function($) {
    'use strict';

    let stripe = null;
    let elements = null;
    let cardElement = null;

    $(document).ready(function() {
        initStripe();
        initPaymentForms();
        initMembershipPlans();
    });

    function initStripe() {
        // Initialize Stripe (replace with your publishable key)
        if (typeof Stripe !== 'undefined') {
            stripe = Stripe('pk_test_your_stripe_publishable_key_here');
            elements = stripe.elements();
            setupCardElement();
        } else {
            console.log('Stripe.js not loaded');
            // Fallback to basic form processing
            initBasicPayment();
        }
    }

    function setupCardElement() {
        // Create card element
        cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '16px',
                    color: '#424770',
                    '::placeholder': {
                        color: '#aab7c4',
                    },
                },
                invalid: {
                    color: '#9e2146',
                },
            },
        });

        // Mount card element
        if ($('#card-element').length) {
            cardElement.mount('#card-element');

            // Handle real-time validation errors from the card Element
            cardElement.on('change', function(event) {
                const displayError = $('#card-errors');
                if (event.error) {
                    displayError.text(event.error.message);
                } else {
                    displayError.text('');
                }
            });
        }
    }

    function initPaymentForms() {
        // Class booking payment
        $('.class-payment-form').on('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = $(form).find('button[type="submit"]');
            const originalText = submitBtn.text();
            
            submitBtn.text('Processing...').prop('disabled', true);

            if (stripe && cardElement) {
                handleStripePayment(form, submitBtn, originalText);
            } else {
                handleBasicPayment(form, submitBtn, originalText);
            }
        });

        // Membership payment
        $('.membership-payment-form').on('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = $(form).find('button[type="submit"]');
            const originalText = submitBtn.text();
            
            submitBtn.text('Processing...').prop('disabled', true);
            
            if (stripe && cardElement) {
                handleMembershipPayment(form, submitBtn, originalText);
            } else {
                handleBasicPayment(form, submitBtn, originalText);
            }
        });
    }

    function handleStripePayment(form, submitBtn, originalText) {
        const formData = new FormData(form);
        const amount = formData.get('amount');
        const currency = formData.get('currency') || 'usd';
        
        // Create payment intent
        $.ajax({
            url: meditation_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'create_payment_intent',
                amount: amount,
                currency: currency,
                nonce: meditation_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    confirmPayment(response.data.client_secret, form, submitBtn, originalText);
                } else {
                    showPaymentError(response.data.message);
                    submitBtn.text(originalText).prop('disabled', false);
                }
            },
            error: function() {
                showPaymentError('Network error. Please try again.');
                submitBtn.text(originalText).prop('disabled', false);
            }
        });
    }

    function confirmPayment(clientSecret, form, submitBtn, originalText) {
        const formData = new FormData(form);
        
        stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: cardElement,
                billing_details: {
                    name: formData.get('customer_name'),
                    email: formData.get('customer_email'),
                    phone: formData.get('customer_phone'),
                }
            }
        }).then(function(result) {
            if (result.error) {
                showPaymentError(result.error.message);
                submitBtn.text(originalText).prop('disabled', false);
            } else {
                // Payment succeeded
                handlePaymentSuccess(result.paymentIntent, form);
            }
        });
    }

    function handlePaymentSuccess(paymentIntent, form) {
        const formData = new FormData(form);
        
        // Save booking/purchase to database
        $.ajax({
            url: meditation_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'process_payment_success',
                payment_intent_id: paymentIntent.id,
                customer_name: formData.get('customer_name'),
                customer_email: formData.get('customer_email'),
                customer_phone: formData.get('customer_phone'),
                item_type: formData.get('item_type'),
                item_id: formData.get('item_id'),
                amount: formData.get('amount'),
                nonce: meditation_ajax.nonce
            },
            success: function(response) {
                if (response.success) {
                    showPaymentSuccess();
                    // Redirect to success page
                    setTimeout(function() {
                        window.location.href = '/booking-confirmation?payment_intent=' + paymentIntent.id;
                    }, 2000);
                } else {
                    showPaymentError('Payment processed but booking failed. Please contact support.');
                }
            }
        });
    }

    function handleBasicPayment(form, submitBtn, originalText) {
        // Simulate basic payment processing for demo
        setTimeout(function() {
            const isSuccess = Math.random() > 0.1; // 90% success rate for demo
            
            if (isSuccess) {
                showPaymentSuccess();
                // Reset form and redirect
                setTimeout(function() {
                    window.location.href = '/booking-confirmation';
                }, 2000);
            } else {
                showPaymentError('Payment failed. Please try again.');
                submitBtn.text(originalText).prop('disabled', false);
            }
        }, 2000);
    }

    function handleMembershipPayment(form, submitBtn, originalText) {
        const formData = new FormData(form);
        const planId = formData.get('plan_id');
        
        // Create subscription
        $.ajax({
            url: meditation_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'create_subscription',
                plan_id: planId,
                customer_name: formData.get('customer_name'),
                customer_email: formData.get('customer_email'),
                nonce: meditation_ajax.nonce
            },
            success: function(response) {
                if (response.success && stripe) {
                    // Confirm subscription payment
                    stripe.confirmCardPayment(response.data.client_secret, {
                        payment_method: {
                            card: cardElement,
                            billing_details: {
                                name: formData.get('customer_name'),
                                email: formData.get('customer_email'),
                            }
                        }
                    }).then(function(result) {
                        if (result.error) {
                            showPaymentError(result.error.message);
                            submitBtn.text(originalText).prop('disabled', false);
                        } else {
                            showPaymentSuccess('Subscription activated successfully!');
                            setTimeout(function() {
                                window.location.href = '/member-dashboard';
                            }, 2000);
                        }
                    });
                } else {
                    handleBasicPayment(form, submitBtn, originalText);
                }
            }
        });
    }

    function initMembershipPlans() {
        $('.membership-plan').on('click', function() {
            const planId = $(this).data('plan-id');
            const planName = $(this).find('.plan-name').text();
            const planPrice = $(this).find('.plan-price').text();
            
            // Update payment form
            $('#selected-plan').text(planName);
            $('#selected-price').text(planPrice);
            $('input[name="plan_id"]').val(planId);
            
            // Show payment form
            $('.payment-form-container').slideDown();
            
            // Update active plan
            $('.membership-plan').removeClass('selected');
            $(this).addClass('selected');
        });
    }

    function showPaymentError(message) {
        const errorDiv = $('.payment-errors');
        if (errorDiv.length) {
            errorDiv.text(message).show();
        } else {
            window.meditationTheme.showNotification(message, 'error');
        }
    }

    function showPaymentSuccess(message = 'Payment successful!') {
        window.meditationTheme.showNotification(message, 'success');
    }

    // Payment amount calculator
    function calculateTotalAmount() {
        let total = 0;
        
        // Add class fees
        $('.selected-class').each(function() {
            const price = parseFloat($(this).data('price'));
            total += price;
        });
        
        // Add any applicable taxes or fees
        const tax = total * 0.08; // 8% tax
        const processingFee = total * 0.029 + 0.30; // Stripe fees
        
        const finalTotal = total + tax + processingFee;
        
        // Update display
        $('.subtotal-amount').text(`$${total.toFixed(2)}`);
        $('.tax-amount').text(`$${tax.toFixed(2)}`);
        $('.fee-amount').text(`$${processingFee.toFixed(2)}`);
        $('.total-amount').text(`$${finalTotal.toFixed(2)}`);
        
        // Update hidden form field
        $('input[name="amount"]').val(Math.round(finalTotal * 100)); // Stripe expects cents
    }

    // Discount code functionality
    function initDiscountCodes() {
        $('.apply-discount').on('click', function() {
            const code = $('#discount-code').val().trim();
            
            if (!code) {
                showPaymentError('Please enter a discount code.');
                return;
            }
            
            $.ajax({
                url: meditation_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'apply_discount_code',
                    code: code,
                    nonce: meditation_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        const discount = response.data;
                        applyDiscount(discount);
                        showPaymentSuccess(`Discount applied: ${discount.name} (${discount.percent}% off)`);
                    } else {
                        showPaymentError(response.data.message || 'Invalid discount code.');
                    }
                }
            });
        });
    }

    function applyDiscount(discount) {
        const currentTotal = parseFloat($('.total-amount').text().replace('$', ''));
        const discountAmount = currentTotal * (discount.percent / 100);
        const newTotal = currentTotal - discountAmount;
        
        // Show discount line
        const discountLine = `
            <div class="discount-line">
                <span>Discount (${discount.name})</span>
                <span>-$${discountAmount.toFixed(2)}</span>
            </div>
        `;
        
        $('.payment-summary').append(discountLine);
        $('.total-amount').text(`$${newTotal.toFixed(2)}`);
        $('input[name="amount"]').val(Math.round(newTotal * 100));
        
        // Hide discount code input
        $('.discount-code-section').hide();
    }

    // Auto-update total when selections change
    $(document).on('change', '.class-checkbox, .add-on-checkbox', calculateTotalAmount);
    
    // Initialize discount codes
    initDiscountCodes();

    // Expose payment functions globally
    window.meditationPayment = {
        calculateTotal: calculateTotalAmount,
        applyDiscount: applyDiscount,
        showError: showPaymentError,
        showSuccess: showPaymentSuccess
    };

})(jQuery);

// Add payment-specific styles
const paymentStyles = `
<style>
.payment-form {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: var(--shadow-md);
    margin: 2rem 0;
}

.payment-summary {
    background: var(--background-light);
    padding: 1.5rem;
    border-radius: 8px;
    margin-bottom: 2rem;
}

.summary-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}

.summary-line.total {
    border-top: 1px solid var(--border-light);
    padding-top: 0.75rem;
    font-weight: 700;
    font-size: 1.125rem;
    color: var(--primary-color);
}

.discount-line {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
    color: var(--success-color);
}

#card-element {
    padding: 1rem;
    border: 1px solid var(--border-light);
    border-radius: 6px;
    background: white;
}

#card-element.StripeElement--focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(107, 115, 255, 0.1);
}

.payment-errors {
    color: var(--error-color);
    margin-top: 0.5rem;
    font-size: 0.875rem;
}

.membership-plan {
    border: 2px solid var(--border-light);
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.membership-plan:hover {
    border-color: var(--primary-color);
    transform: translateY(-2px);
}

.membership-plan.selected {
    border-color: var(--primary-color);
    background: rgba(107, 115, 255, 0.05);
}

.membership-plan.popular::before {
    content: "Most Popular";
    position: absolute;
    top: -12px;
    left: 50%;
    transform: translateX(-50%);
    background: var(--gradient-primary);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
}

.plan-name {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
}

.plan-price {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.plan-features {
    list-style: none;
    margin-bottom: 2rem;
}

.plan-features li {
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--border-light);
}

.plan-features li:last-child {
    border-bottom: none;
}

.plan-features li:before {
    content: "✓";
    color: var(--success-color);
    font-weight: 700;
    margin-right: 0.5rem;
}

.discount-code-section {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.discount-code-section input {
    flex: 1;
    padding: 0.75rem;
    border: 1px solid var(--border-light);
    border-radius: 6px;
}

.apply-discount {
    padding: 0.75rem 1rem;
    background: var(--secondary-color);
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.apply-discount:hover {
    background: var(--primary-color);
}

.payment-form-container {
    display: none;
}

.selected-class {
    background: rgba(107, 115, 255, 0.1);
    border-color: var(--primary-color);
}

@media (max-width: 768px) {
    .payment-form {
        padding: 1.5rem;
        margin: 1rem 0;
    }
    
    .discount-code-section {
        flex-direction: column;
    }
    
    .membership-plan {
        padding: 1.5rem;
    }
    
    .plan-price {
        font-size: 1.75rem;
    }
}
</style>
`;

document.head.insertAdjacentHTML('beforeend', paymentStyles);