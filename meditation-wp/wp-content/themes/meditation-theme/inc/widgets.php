<?php
/**
 * Custom Widgets for Meditation Theme
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Register widgets
function meditation_register_widgets() {
    register_widget('Meditation_Recent_Classes_Widget');
    register_widget('Meditation_Upcoming_Events_Widget');
    register_widget('Meditation_Quote_Widget');
    register_widget('Meditation_Newsletter_Widget');
}
add_action('widgets_init', 'meditation_register_widgets');

/**
 * Recent Classes Widget
 */
class Meditation_Recent_Classes_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'meditation_recent_classes',
            __('Meditation: Recent Classes', 'meditation-theme'),
            array('description' => __('Display recent meditation classes', 'meditation-theme'))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Recent Classes', 'meditation-theme');
        $number = !empty($instance['number']) ? absint($instance['number']) : 3;
        
        echo $args['before_widget'];
        echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        
        $classes_query = new WP_Query(array(
            'post_type' => 'meditation_class',
            'posts_per_page' => $number,
            'post_status' => 'publish'
        ));
        
        if ($classes_query->have_posts()) :
            echo '<div class="recent-classes-widget">';
            while ($classes_query->have_posts()) : $classes_query->the_post();
                $price = get_post_meta(get_the_ID(), '_class_price', true);
                $duration = get_post_meta(get_the_ID(), '_class_duration', true);
                ?>
                <div class="recent-class-item">
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="class-thumbnail">
                            <?php the_post_thumbnail('thumbnail'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="class-info">
                        <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                        <div class="class-meta">
                            <?php if ($duration) : ?>
                                <span class="duration"><?php echo $duration; ?> min</span>
                            <?php endif; ?>
                            <?php if ($price) : ?>
                                <span class="price">$<?php echo $price; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            endwhile;
            echo '</div>';
            wp_reset_postdata();
        else :
            echo '<p>' . __('No classes found.', 'meditation-theme') . '</p>';
        endif;
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Recent Classes', 'meditation-theme');
        $number = !empty($instance['number']) ? absint($instance['number']) : 3;
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Title:', 'meditation-theme'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('number')); ?>"><?php _e('Number of classes to show:', 'meditation-theme'); ?></label>
            <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="number" step="1" min="1" value="<?php echo esc_attr($number); ?>" size="3">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['number'] = (!empty($new_instance['number'])) ? absint($new_instance['number']) : 3;
        return $instance;
    }
}

/**
 * Upcoming Events Widget
 */
class Meditation_Upcoming_Events_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'meditation_upcoming_events',
            __('Meditation: Upcoming Events', 'meditation-theme'),
            array('description' => __('Display upcoming meditation events', 'meditation-theme'))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Upcoming Events', 'meditation-theme');
        
        echo $args['before_widget'];
        echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        
        // Sample upcoming events (in real implementation, you'd query from a custom post type or events plugin)
        $upcoming_events = array(
            array(
                'title' => 'Mindfulness Workshop',
                'date' => date('M j, Y', strtotime('+3 days')),
                'time' => '2:00 PM - 4:00 PM',
                'location' => 'Main Hall'
            ),
            array(
                'title' => 'Full Moon Meditation',
                'date' => date('M j, Y', strtotime('+7 days')),
                'time' => '7:00 PM - 8:30 PM',
                'location' => 'Garden Pavilion'
            ),
            array(
                'title' => 'Beginner\'s Session',
                'date' => date('M j, Y', strtotime('+10 days')),
                'time' => '10:00 AM - 11:00 AM',
                'location' => 'Studio A'
            )
        );
        
        echo '<div class="upcoming-events-widget">';
        foreach ($upcoming_events as $event) :
            ?>
            <div class="event-item">
                <div class="event-date">
                    <span class="date"><?php echo $event['date']; ?></span>
                    <span class="time"><?php echo $event['time']; ?></span>
                </div>
                <div class="event-details">
                    <h4 class="event-title"><?php echo $event['title']; ?></h4>
                    <p class="event-location"><?php echo $event['location']; ?></p>
                </div>
            </div>
            <?php
        endforeach;
        echo '</div>';
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Upcoming Events', 'meditation-theme');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Title:', 'meditation-theme'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }
}

/**
 * Daily Quote Widget
 */
class Meditation_Quote_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'meditation_quote',
            __('Meditation: Daily Quote', 'meditation-theme'),
            array('description' => __('Display inspirational meditation quotes', 'meditation-theme'))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Daily Inspiration', 'meditation-theme');
        
        echo $args['before_widget'];
        echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        
        // Array of meditation quotes
        $quotes = array(
            array(
                'quote' => 'Peace comes from within. Do not seek it without.',
                'author' => 'Buddha'
            ),
            array(
                'quote' => 'Meditation is not a way of making your mind quiet. It\'s a way of entering into the quiet that\'s already there.',
                'author' => 'Deepak Chopra'
            ),
            array(
                'quote' => 'The present moment is the only time over which we have dominion.',
                'author' => 'Thích Nhất Hạnh'
            ),
            array(
                'quote' => 'Wherever you are, be there totally.',
                'author' => 'Eckhart Tolle'
            ),
            array(
                'quote' => 'Meditation brings wisdom; lack of meditation leaves ignorance.',
                'author' => 'Buddha'
            )
        );
        
        // Get a quote based on the day (consistent daily quote)
        $day_of_year = date('z');
        $quote_index = $day_of_year % count($quotes);
        $daily_quote = $quotes[$quote_index];
        
        ?>
        <div class="meditation-quote-widget">
            <blockquote class="daily-quote">
                <p>"<?php echo esc_html($daily_quote['quote']); ?>"</p>
                <cite>— <?php echo esc_html($daily_quote['author']); ?></cite>
            </blockquote>
        </div>
        <?php
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Daily Inspiration', 'meditation-theme');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Title:', 'meditation-theme'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        return $instance;
    }
}

/**
 * Newsletter Signup Widget
 */
class Meditation_Newsletter_Widget extends WP_Widget {
    
    public function __construct() {
        parent::__construct(
            'meditation_newsletter',
            __('Meditation: Newsletter Signup', 'meditation-theme'),
            array('description' => __('Newsletter signup form', 'meditation-theme'))
        );
    }
    
    public function widget($args, $instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Stay Connected', 'meditation-theme');
        $description = !empty($instance['description']) ? $instance['description'] : __('Subscribe for meditation tips and updates', 'meditation-theme');
        
        echo $args['before_widget'];
        echo $args['before_title'] . apply_filters('widget_title', $title) . $args['after_title'];
        
        ?>
        <div class="newsletter-widget">
            <p><?php echo esc_html($description); ?></p>
            <form class="newsletter-signup-form" action="#" method="post">
                <div class="form-group">
                    <input type="email" name="newsletter_email" placeholder="Your email address" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Subscribe</button>
                </div>
                <div class="privacy-notice">
                    <small>We respect your privacy. Unsubscribe anytime.</small>
                </div>
            </form>
        </div>
        <?php
        
        echo $args['after_widget'];
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Stay Connected', 'meditation-theme');
        $description = !empty($instance['description']) ? $instance['description'] : __('Subscribe for meditation tips and updates', 'meditation-theme');
        ?>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('title')); ?>"><?php _e('Title:', 'meditation-theme'); ?></label>
            <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo esc_attr($this->get_field_id('description')); ?>"><?php _e('Description:', 'meditation-theme'); ?></label>
            <textarea class="widefat" id="<?php echo esc_attr($this->get_field_id('description')); ?>" name="<?php echo esc_attr($this->get_field_name('description')); ?>" rows="3"><?php echo esc_textarea($description); ?></textarea>
        </p>
        <?php
    }
    
    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? sanitize_text_field($new_instance['title']) : '';
        $instance['description'] = (!empty($new_instance['description'])) ? sanitize_textarea_field($new_instance['description']) : '';
        return $instance;
    }
}
?>