# Meditation WordPress Website

A comprehensive WordPress website for meditation centers, yoga studios, and wellness practitioners featuring integrated payment gateway, booking system, meditation timer, and responsive design.

## 🌟 Features

### Core Functionality
- **Custom Meditation Theme** - Modern, responsive design with meditation-focused aesthetics
- **Payment Gateway Integration** - Stripe-powered payment processing for classes and memberships
- **Booking System** - Complete class booking and scheduling system
- **Meditation Timer** - Built-in meditation timer with presets and sound alerts
- **Progress Tracking** - User progress and meditation session tracking
- **Multiple Page Templates** - Home, About, Classes, Contact, Booking, and Blog pages

### Advanced Features
- **Custom Post Types** - Meditation Classes and Instructors
- **Membership Plans** - Unlimited access subscription options
- **User Dashboard** - Personal meditation statistics and progress
- **Responsive Design** - Mobile-first, fully responsive across all devices
- **SEO Optimized** - Clean code, fast loading, search engine friendly
- **Audio Player** - Integrated audio player for guided meditations
- **Widget Areas** - Custom widgets for classes, events, quotes, and newsletter

## 🚀 Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.6 or higher
- WordPress 5.0 or higher
- SSL certificate (required for payment processing)

### Setup Instructions

1. **Upload Theme Files**
   ```bash
   # Upload the meditation-theme folder to:
   /wp-content/themes/meditation-theme/
   ```

2. **Activate the Theme**
   - Go to WordPress Admin → Appearance → Themes
   - Activate "Meditation Sanctuary"

3. **Install Required Plugins** (Optional but recommended)
   ```
   - Contact Form 7 (for enhanced contact forms)
   - Yoast SEO (for advanced SEO features)
   - WP Rocket (for caching and performance)
   - Stripe for WordPress (if using real Stripe integration)
   ```

4. **Configure Payment Gateway**
   - Edit `/wp-content/themes/meditation-theme/inc/payment-gateway.php`
   - Replace placeholder Stripe keys with your actual keys:
   ```php
   $this->stripe_secret_key = 'sk_live_your_actual_secret_key';
   $this->stripe_publishable_key = 'pk_live_your_actual_publishable_key';
   ```

5. **Setup Database Tables**
   - Tables are automatically created when theme is activated
   - If needed, manually run the SQL from the theme files

6. **Configure Customizer Settings**
   - Go to Appearance → Customize
   - Set colors, contact information, and social media links

## 📱 Mobile Responsiveness

The theme is fully responsive with breakpoints at:
- **1200px** - Large desktops
- **992px** - Tablets and small laptops  
- **768px** - Mobile phones (landscape)
- **480px** - Mobile phones (portrait)

## 🎨 Customization

### Theme Colors
Edit colors in the WordPress Customizer or modify CSS variables:
```css
:root {
    --primary-color: #6B73FF;
    --secondary-color: #9BB5FF;
    --accent-color: #FFB74D;
}
```

### Adding New Classes
1. Go to WordPress Admin → Classes → Add New
2. Fill in class details including price, duration, and level
3. Set featured image and class description
4. Publish to make available for booking

### Payment Gateway Integration
For production use:
1. Create Stripe account at https://stripe.com
2. Get API keys from Stripe Dashboard
3. Replace test keys in payment-gateway.php
4. Test payments in Stripe test mode first
5. Switch to live mode when ready

## 🔧 Technical Details

### File Structure
```
meditation-theme/
├── style.css                 # Main theme stylesheet
├── index.php                # Main template
├── functions.php            # Theme functions and setup
├── header.php              # Header template
├── footer.php              # Footer template
├── front-page.php          # Homepage template
├── page.php                # Page template
├── sidebar.php             # Sidebar template
├── assets/                 # Assets directory
│   ├── css/               # Additional stylesheets
│   ├── js/                # JavaScript files
│   └── images/            # Theme images
├── inc/                   # PHP includes
│   ├── customizer.php     # Theme customizer
│   ├── widgets.php        # Custom widgets
│   ├── payment-gateway.php # Payment processing
│   ├── booking-system.php  # Booking functionality
│   └── meditation-features.php # Meditation-specific features
├── template-parts/        # Template parts
└── page-templates/        # Custom page templates
```

### Database Tables
The theme creates these custom tables:
- `wp_meditation_bookings` - Class bookings
- `wp_meditation_class_bookings` - Detailed booking records
- `wp_meditation_sessions` - User meditation sessions

### Shortcodes Available
```php
[meditation_timer] - Meditation timer widget
[progress_tracker] - User progress display
[meditation_audio_player] - Audio player for guided sessions
[meditation_payment_form] - Payment form
[membership_plans] - Membership plan display
[class_booking_form] - Class booking form
```

## 🔒 Security Considerations

1. **SSL Certificate** - Required for payment processing
2. **Nonce Verification** - All AJAX requests use WordPress nonces
3. **Data Sanitization** - All user input is sanitized
4. **Payment Security** - Stripe handles all payment data (PCI compliant)
5. **User Permissions** - Proper capability checks for admin functions

## 📊 Performance Optimizations

- **Optimized Images** - WebP support and lazy loading
- **Minified Assets** - Compressed CSS and JavaScript
- **Efficient Database Queries** - Optimized WordPress queries
- **Caching Ready** - Compatible with popular caching plugins
- **Fast Loading** - Minimal external dependencies

## 🎯 SEO Features

- **Clean HTML5** - Semantic markup structure
- **Meta Tags** - Proper title and description tags
- **Schema Markup** - Structured data for better search results
- **Fast Loading** - Optimized for Core Web Vitals
- **Mobile Friendly** - Google mobile-friendly optimized
- **Social Sharing** - Open Graph and Twitter Card support

## 🧘 Meditation Features

### Timer Functionality
- Multiple time presets (5, 10, 15, 20, 30 minutes)
- Start, pause, and reset controls
- End chime with sound alerts
- Progress tracking and session logging
- Breathing guide overlay
- Keyboard shortcuts support

### Progress Tracking
- Total meditation sessions
- Total minutes meditated
- Current streak tracking
- Longest session record
- Calendar view of practice
- Personal statistics dashboard

### Audio Player
- Custom meditation audio support
- Volume controls
- Progress bar with seeking
- Playlist functionality
- Background audio capability

## 🛠️ Troubleshooting

### Common Issues

**Payment not processing:**
- Check Stripe API keys are correct
- Ensure SSL is enabled
- Verify webhook endpoints

**Bookings not saving:**
- Check database permissions
- Verify table creation
- Check PHP error logs

**Mobile layout issues:**
- Clear cache after updates
- Test on multiple devices
- Check responsive CSS loading

**Timer not working:**
- Enable JavaScript in browser
- Check for console errors
- Verify audio permissions

## 📞 Support & Documentation

### Getting Help
1. Check the WordPress admin for error messages
2. Review browser console for JavaScript errors
3. Check server error logs
4. Verify all requirements are met

### Development
- Built with WordPress best practices
- Follows WordPress Coding Standards
- Responsive design principles
- Accessible (WCAG 2.1 compliant)

## 🔮 Future Enhancements

Planned features for future updates:
- Multi-language support (WPML compatibility)
- Advanced booking calendar
- Live streaming integration
- Mobile app connectivity
- Advanced reporting dashboard
- Integration with popular email marketing services

## 📄 License

This theme is licensed under GPL v2 or later. You are free to use, modify, and distribute according to the GPL license terms.

## 🤝 Credits

- **Fonts:** Inter (Google Fonts), Playfair Display
- **Icons:** Font Awesome 6.0
- **Payment Processing:** Stripe API
- **Audio:** Web Audio API
- **Framework:** WordPress, jQuery

---

**Note:** This is a complete, production-ready WordPress theme. For live deployment, ensure you have proper Stripe API keys, SSL certificate, and have tested all functionality in a staging environment first.

For any questions or support, please refer to the WordPress documentation or consult with a WordPress developer.