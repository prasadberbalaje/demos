<?php
/**
 * Meditation-specific features and functionality
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class MeditationFeatures {
    
    public function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        // AJAX hooks
        add_action('wp_ajax_update_meditation_progress', array($this, 'update_meditation_progress'));
        add_action('wp_ajax_nopriv_update_meditation_progress', array($this, 'update_meditation_progress'));
        
        add_action('wp_ajax_save_meditation_session', array($this, 'save_meditation_session'));
        add_action('wp_ajax_nopriv_save_meditation_session', array($this, 'save_meditation_session'));
        
        add_action('wp_ajax_get_user_stats', array($this, 'get_user_stats'));
        
        // Add shortcodes
        add_shortcode('meditation_timer', array($this, 'meditation_timer_shortcode'));
        add_shortcode('progress_tracker', array($this, 'progress_tracker_shortcode'));
        add_shortcode('meditation_audio_player', array($this, 'audio_player_shortcode'));
        add_shortcode('user_dashboard', array($this, 'user_dashboard_shortcode'));
        
        // Enqueue additional scripts for meditation features
        add_action('wp_enqueue_scripts', array($this, 'enqueue_meditation_scripts'));
    }
    
    public function enqueue_meditation_scripts() {
        wp_enqueue_script('web-audio-api', get_template_directory_uri() . '/assets/js/web-audio.js', array('jquery'), '1.0.0', true);
        wp_enqueue_script('meditation-analytics', get_template_directory_uri() . '/assets/js/analytics.js', array('jquery'), '1.0.0', true);
    }
    
    public function update_meditation_progress() {
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $class_id = intval($_POST['class_id']);
        $progress = intval($_POST['progress']);
        $user_id = get_current_user_id();
        
        if (!$user_id) {
            // For non-logged-in users, use session/localStorage (handled in JS)
            wp_send_json_success(['message' => 'Progress saved locally']);
            return;
        }
        
        // Save to user meta
        $progress_data = get_user_meta($user_id, 'meditation_progress', true) ?: array();
        $progress_data[$class_id] = $progress;
        
        update_user_meta($user_id, 'meditation_progress', $progress_data);
        
        wp_send_json_success(['message' => 'Progress saved successfully']);
    }
    
    public function save_meditation_session() {
        if (!wp_verify_nonce($_POST['nonce'], 'meditation_nonce')) {
            wp_die('Security check failed');
        }
        
        $duration = intval($_POST['duration']); // in seconds
        $type = sanitize_text_field($_POST['type']); // timer, guided, etc.
        $completed = $_POST['completed'] === 'true';
        $user_id = get_current_user_id();
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'meditation_sessions';
        
        // Create sessions table if it doesn't exist
        $this->create_sessions_table();
        
        $session_data = array(
            'user_id' => $user_id ?: 0,
            'duration' => $duration,
            'type' => $type,
            'completed' => $completed ? 1 : 0,
            'session_date' => current_time('mysql'),
            'user_ip' => $_SERVER['REMOTE_ADDR']
        );
        
        $result = $wpdb->insert($table_name, $session_data);
        
        if ($result !== false) {
            // Update user stats
            if ($user_id && $completed) {
                $this->update_user_stats($user_id, $duration);
            }
            
            wp_send_json_success([
                'session_id' => $wpdb->insert_id,
                'message' => 'Session saved successfully'
            ]);
        } else {
            wp_send_json_error(['message' => 'Failed to save session']);
        }
    }
    
    private function update_user_stats($user_id, $duration) {
        $stats = get_user_meta($user_id, 'meditation_stats', true) ?: array(
            'total_sessions' => 0,
            'total_minutes' => 0,
            'streak_days' => 0,
            'last_session_date' => '',
            'longest_session' => 0,
            'favorite_duration' => 300
        );
        
        $stats['total_sessions']++;
        $stats['total_minutes'] += round($duration / 60);
        
        if ($duration > $stats['longest_session']) {
            $stats['longest_session'] = $duration;
        }
        
        // Update streak
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        
        if ($stats['last_session_date'] === $yesterday) {
            $stats['streak_days']++;
        } elseif ($stats['last_session_date'] !== $today) {
            $stats['streak_days'] = 1;
        }
        
        $stats['last_session_date'] = $today;
        
        update_user_meta($user_id, 'meditation_stats', $stats);
    }
    
    public function get_user_stats() {
        $user_id = get_current_user_id();
        
        if (!$user_id) {
            wp_send_json_error(['message' => 'User not logged in']);
        }
        
        $stats = get_user_meta($user_id, 'meditation_stats', true) ?: array(
            'total_sessions' => 0,
            'total_minutes' => 0,
            'streak_days' => 0,
            'last_session_date' => '',
            'longest_session' => 0,
            'favorite_duration' => 300
        );
        
        // Get recent sessions
        global $wpdb;
        $table_name = $wpdb->prefix . 'meditation_sessions';
        
        $recent_sessions = $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table_name WHERE user_id = %d ORDER BY session_date DESC LIMIT 10",
            $user_id
        ));
        
        wp_send_json_success([
            'stats' => $stats,
            'recent_sessions' => $recent_sessions
        ]);
    }
    
    public function meditation_timer_shortcode($atts) {
        $atts = shortcode_atts(array(
            'default_time' => 300,
            'show_presets' => true,
            'show_breathing_guide' => true,
            'theme' => 'default'
        ), $atts);
        
        ob_start();
        ?>
        <div class="meditation-timer-widget" data-theme="<?php echo esc_attr($atts['theme']); ?>">
            <div class="timer-display">
                <div class="time-circle">
                    <svg class="progress-ring" width="200" height="200">
                        <circle class="progress-ring-circle" stroke="var(--primary-color)" stroke-width="4" fill="transparent" r="90" cx="100" cy="100"/>
                    </svg>
                    <div class="time-text">
                        <span class="minutes">05</span>:<span class="seconds">00</span>
                    </div>
                </div>
            </div>
            
            <?php if ($atts['show_presets'] === 'true'): ?>
            <div class="timer-presets">
                <button class="preset-btn active" data-time="300">5 min</button>
                <button class="preset-btn" data-time="600">10 min</button>
                <button class="preset-btn" data-time="900">15 min</button>
                <button class="preset-btn" data-time="1200">20 min</button>
                <button class="preset-btn" data-time="1800">30 min</button>
            </div>
            <?php endif; ?>
            
            <div class="timer-controls">
                <button class="control-btn start-btn">
                    <i class="fas fa-play"></i>
                    <span>Start</span>
                </button>
                <button class="control-btn pause-btn" style="display: none;">
                    <i class="fas fa-pause"></i>
                    <span>Pause</span>
                </button>
                <button class="control-btn reset-btn">
                    <i class="fas fa-redo"></i>
                    <span>Reset</span>
                </button>
            </div>
            
            <div class="timer-options">
                <label class="option-toggle">
                    <input type="checkbox" class="chime-toggle" checked>
                    <span>End chime</span>
                </label>
                
                <?php if ($atts['show_breathing_guide'] === 'true'): ?>
                <label class="option-toggle">
                    <input type="checkbox" class="breathing-guide-toggle">
                    <span>Breathing guide</span>
                </label>
                <?php endif; ?>
            </div>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            const timerWidget = $('.meditation-timer-widget');
            let currentTimer = null;
            
            // Initialize timer widget
            initTimerWidget(timerWidget);
        });
        </script>
        <?php
        return ob_get_clean();
    }
    
    public function progress_tracker_shortcode($atts) {
        $atts = shortcode_atts(array(
            'user_id' => get_current_user_id(),
            'show_stats' => true,
            'show_calendar' => true
        ), $atts);
        
        if (!$atts['user_id']) {
            return '<p>Please log in to view your meditation progress.</p>';
        }
        
        $stats = get_user_meta($atts['user_id'], 'meditation_stats', true) ?: array(
            'total_sessions' => 0,
            'total_minutes' => 0,
            'streak_days' => 0,
            'longest_session' => 0
        );
        
        ob_start();
        ?>
        <div class="progress-tracker">
            <?php if ($atts['show_stats'] === 'true'): ?>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">🧘‍♀️</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_sessions']; ?></h3>
                        <p>Total Sessions</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⏱️</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['total_minutes']; ?></h3>
                        <p>Minutes Meditated</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🔥</div>
                    <div class="stat-content">
                        <h3><?php echo $stats['streak_days']; ?></h3>
                        <p>Day Streak</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🏆</div>
                    <div class="stat-content">
                        <h3><?php echo round($stats['longest_session'] / 60); ?></h3>
                        <p>Longest Session (min)</p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($atts['show_calendar'] === 'true'): ?>
            <div class="meditation-calendar">
                <h4>Meditation Calendar</h4>
                <div class="calendar-grid" id="meditation-calendar">
                    <!-- Calendar will be populated by JavaScript -->
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php
        return ob_get_clean();
    }
    
    public function audio_player_shortcode($atts) {
        $atts = shortcode_atts(array(
            'audio_url' => '',
            'title' => 'Guided Meditation',
            'duration' => '',
            'autoplay' => false,
            'controls' => true
        ), $atts);
        
        if (!$atts['audio_url']) {
            return '<p>Please provide an audio URL.</p>';
        }
        
        ob_start();
        ?>
        <div class="meditation-audio-player">
            <div class="player-header">
                <h4 class="audio-title"><?php echo esc_html($atts['title']); ?></h4>
                <?php if ($atts['duration']): ?>
                <span class="audio-duration"><?php echo esc_html($atts['duration']); ?></span>
                <?php endif; ?>
            </div>
            
            <div class="player-controls">
                <button class="play-pause-btn">
                    <i class="fas fa-play"></i>
                </button>
                
                <div class="progress-container">
                    <div class="progress-bar">
                        <div class="progress-fill"></div>
                    </div>
                    <div class="time-display">
                        <span class="current-time">0:00</span>
                        <span class="total-time">0:00</span>
                    </div>
                </div>
                
                <div class="volume-controls">
                    <button class="volume-btn">
                        <i class="fas fa-volume-up"></i>
                    </button>
                    <input type="range" class="volume-slider" min="0" max="100" value="80">
                </div>
            </div>
            
            <audio preload="metadata" <?php echo $atts['autoplay'] ? 'autoplay' : ''; ?>>
                <source src="<?php echo esc_url($atts['audio_url']); ?>" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>
        </div>
        
        <script>
        jQuery(document).ready(function($) {
            initAudioPlayer($('.meditation-audio-player'));
        });
        </script>
        <?php
        return ob_get_clean();
    }
    
    public function user_dashboard_shortcode($atts) {
        if (!is_user_logged_in()) {
            return '<p>Please <a href="' . wp_login_url() . '">log in</a> to access your dashboard.</p>';
        }
        
        $user_id = get_current_user_id();
        $user = get_userdata($user_id);
        
        ob_start();
        ?>
        <div class="user-dashboard">
            <div class="dashboard-header">
                <h2>Welcome back, <?php echo esc_html($user->display_name); ?>!</h2>
                <p>Continue your mindfulness journey</p>
            </div>
            
            <div class="dashboard-grid">
                <div class="dashboard-section">
                    <?php echo do_shortcode('[progress_tracker]'); ?>
                </div>
                
                <div class="dashboard-section">
                    <h3>Quick Actions</h3>
                    <div class="quick-actions">
                        <a href="#meditation-timer" class="action-btn timer-action">
                            <i class="fas fa-clock"></i>
                            <span>Start Meditation</span>
                        </a>
                        <a href="/classes" class="action-btn">
                            <i class="fas fa-calendar-plus"></i>
                            <span>Book Class</span>
                        </a>
                        <a href="/my-bookings" class="action-btn">
                            <i class="fas fa-list"></i>
                            <span>My Bookings</span>
                        </a>
                    </div>
                </div>
                
                <div class="dashboard-section">
                    <h3>Upcoming Classes</h3>
                    <div class="upcoming-classes" id="upcoming-classes">
                        <!-- Populated via AJAX -->
                    </div>
                </div>
                
                <div class="dashboard-section">
                    <h3>Recent Activity</h3>
                    <div class="recent-activity" id="recent-activity">
                        <!-- Populated via AJAX -->
                    </div>
                </div>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    private function create_sessions_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'meditation_sessions';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id bigint(20) DEFAULT 0,
            duration int(11) NOT NULL,
            type varchar(50) NOT NULL DEFAULT 'timer',
            completed tinyint(1) DEFAULT 0,
            session_date datetime DEFAULT CURRENT_TIMESTAMP,
            user_ip varchar(45),
            PRIMARY KEY (id),
            KEY user_id (user_id),
            KEY session_date (session_date)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
}

// Initialize meditation features
new MeditationFeatures();

// Create sessions table on theme activation
add_action('after_switch_theme', function() {
    $features = new MeditationFeatures();
    $reflection = new ReflectionClass($features);
    $method = $reflection->getMethod('create_sessions_table');
    $method->setAccessible(true);
    $method->invoke($features);
});
?>