/**
 * Meditation Timer JavaScript
 * Provides meditation timer functionality with sound alerts
 */

(function($) {
    'use strict';

    let timer = null;
    let totalSeconds = 300; // Default 5 minutes
    let remainingSeconds = totalSeconds;
    let isRunning = false;
    let isPaused = false;

    // Audio context for chime sound
    let audioContext = null;
    let chimeEnabled = true;

    $(document).ready(function() {
        initTimer();
        initAudio();
    });

    function initTimer() {
        // Time preset buttons
        $('.timer-btn-sm').on('click', function() {
            const time = parseInt($(this).data('time'));
            setTimer(time);
            
            // Update active button
            $('.timer-btn-sm').removeClass('active');
            $(this).addClass('active');
        });

        // Control buttons
        $('#start-timer').on('click', startTimer);
        $('#pause-timer').on('click', pauseTimer);
        $('#reset-timer').on('click', resetTimer);

        // Chime setting
        $('#chime-sound').on('change', function() {
            chimeEnabled = $(this).is(':checked');
        });

        // Initialize default time
        setTimer(300); // 5 minutes
        $('.timer-btn-sm[data-time="300"]').addClass('active');
    }

    function initAudio() {
        try {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
        } catch (e) {
            console.log('Web Audio API not supported');
        }
    }

    function setTimer(seconds) {
        if (isRunning) {
            stopTimer();
        }
        
        totalSeconds = seconds;
        remainingSeconds = seconds;
        updateDisplay();
        resetUI();
    }

    function startTimer() {
        if (isPaused) {
            // Resume from pause
            isPaused = false;
        } else {
            // Start fresh
            remainingSeconds = totalSeconds;
        }
        
        isRunning = true;
        updateUI();
        
        timer = setInterval(function() {
            remainingSeconds--;
            updateDisplay();
            
            if (remainingSeconds <= 0) {
                completeTimer();
            }
        }, 1000);
    }

    function pauseTimer() {
        if (isRunning) {
            clearInterval(timer);
            isRunning = false;
            isPaused = true;
            updateUI();
        }
    }

    function resetTimer() {
        stopTimer();
        remainingSeconds = totalSeconds;
        updateDisplay();
        resetUI();
    }

    function stopTimer() {
        clearInterval(timer);
        isRunning = false;
        isPaused = false;
    }

    function completeTimer() {
        stopTimer();
        updateDisplay();
        
        // Play chime if enabled
        if (chimeEnabled && audioContext) {
            playChime();
        }
        
        // Show completion message
        showCompletionMessage();
        resetUI();
    }

    function updateDisplay() {
        const minutes = Math.floor(remainingSeconds / 60);
        const seconds = remainingSeconds % 60;
        
        $('#minutes').text(minutes.toString().padStart(2, '0'));
        $('#seconds').text(seconds.toString().padStart(2, '0'));
        
        // Update progress if available
        const progress = ((totalSeconds - remainingSeconds) / totalSeconds) * 100;
        $('.timer-progress').css('width', `${progress}%`);
    }

    function updateUI() {
        if (isRunning) {
            $('#start-timer').hide();
            $('#pause-timer').show();
            $('.timer-controls').addClass('disabled');
            $('.time-display').addClass('running');
        } else {
            $('#start-timer').show();
            $('#pause-timer').hide();
            $('.timer-controls').removeClass('disabled');
            $('.time-display').removeClass('running');
        }
    }

    function resetUI() {
        $('#start-timer').show();
        $('#pause-timer').hide();
        $('.timer-controls').removeClass('disabled');
        $('.time-display').removeClass('running');
        $('.timer-progress').css('width', '0%');
        isPaused = false;
    }

    function playChime() {
        if (!audioContext) return;
        
        try {
            // Create a simple chime sound
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            // Configure the sound
            oscillator.type = 'sine';
            oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
            oscillator.frequency.exponentialRampToValueAtTime(400, audioContext.currentTime + 1);
            
            gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 1);
            
            // Play the sound
            oscillator.start(audioContext.currentTime);
            oscillator.stop(audioContext.currentTime + 1);
        } catch (e) {
            console.log('Error playing chime:', e);
        }
    }

    function showCompletionMessage() {
        const message = `
            <div class="timer-complete-message">
                <div class="complete-icon">🧘‍♀️</div>
                <h3>Meditation Complete!</h3>
                <p>Well done! You've completed your ${Math.floor(totalSeconds / 60)}-minute meditation session.</p>
                <div class="complete-actions">
                    <button class="btn btn-primary" onclick="$('.timer-complete-message').remove()">Continue</button>
                    <button class="btn btn-secondary" onclick="startAnotherSession()">Start Another</button>
                </div>
            </div>
        `;
        
        $('.timer-content').append(message);
        
        // Auto-remove after 10 seconds
        setTimeout(function() {
            $('.timer-complete-message').fadeOut(function() {
                $(this).remove();
            });
        }, 10000);
    }

    // Global function for starting another session
    window.startAnotherSession = function() {
        $('.timer-complete-message').remove();
        resetTimer();
    };

    // Keyboard shortcuts
    $(document).on('keydown', function(e) {
        if ($('#meditation-timer').hasClass('active')) {
            switch(e.key) {
                case ' ': // Spacebar
                    e.preventDefault();
                    if (isRunning) {
                        pauseTimer();
                    } else {
                        startTimer();
                    }
                    break;
                case 'Escape':
                    e.preventDefault();
                    resetTimer();
                    break;
                case '1':
                    e.preventDefault();
                    setTimer(300); // 5 minutes
                    break;
                case '2':
                    e.preventDefault();
                    setTimer(600); // 10 minutes
                    break;
                case '3':
                    e.preventDefault();
                    setTimer(900); // 15 minutes
                    break;
                case '4':
                    e.preventDefault();
                    setTimer(1200); // 20 minutes
                    break;
                case '5':
                    e.preventDefault();
                    setTimer(1800); // 30 minutes
                    break;
            }
        }
    });

    // Breathing guide (optional feature)
    function startBreathingGuide() {
        const breathingGuide = $(`
            <div class="breathing-guide">
                <div class="breath-circle">
                    <div class="breath-text">Breathe In</div>
                </div>
                <div class="breath-instructions">
                    <p>Follow the circle to guide your breathing</p>
                </div>
            </div>
        `);
        
        $('.timer-content').append(breathingGuide);
        
        // Breathing animation cycle (4 seconds in, 4 seconds out)
        let breathingInterval = setInterval(function() {
            const circle = $('.breath-circle');
            const text = $('.breath-text');
            
            // Breathe in
            circle.addClass('expand');
            text.text('Breathe In');
            
            setTimeout(function() {
                // Breathe out
                circle.removeClass('expand');
                text.text('Breathe Out');
            }, 4000);
        }, 8000);
        
        // Stop breathing guide when timer completes
        const originalComplete = completeTimer;
        completeTimer = function() {
            clearInterval(breathingInterval);
            $('.breathing-guide').remove();
            originalComplete();
        };
    }

    // Expose timer functions globally
    window.meditationTimer = {
        start: startTimer,
        pause: pauseTimer,
        reset: resetTimer,
        setTime: setTimer,
        startBreathingGuide: startBreathingGuide
    };

})(jQuery);

// Add timer-specific styles
const timerStyles = `
<style>
.timer-progress {
    position: absolute;
    bottom: 0;
    left: 0;
    height: 4px;
    background: var(--gradient-primary);
    width: 0%;
    transition: width 1s ease;
}

.timer-content {
    position: relative;
    overflow: hidden;
}

.time-display.running {
    color: var(--success-color);
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.7; }
    100% { opacity: 1; }
}

.timer-controls.disabled .timer-btn-sm {
    opacity: 0.5;
    pointer-events: none;
}

.timer-complete-message {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255, 255, 255, 0.98);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
    border-radius: 12px;
}

.complete-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.complete-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.breathing-guide {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
}

.breath-circle {
    width: 100px;
    height: 100px;
    border: 3px solid var(--primary-color);
    border-radius: 50%;
    margin: 0 auto 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 4s ease-in-out;
    background: rgba(107, 115, 255, 0.1);
}

.breath-circle.expand {
    transform: scale(1.5);
    background: rgba(107, 115, 255, 0.2);
}

.breath-text {
    font-weight: 500;
    color: var(--primary-color);
}

.breath-instructions {
    color: var(--text-light);
    font-size: 0.875rem;
}
</style>
`;

document.head.insertAdjacentHTML('beforeend', timerStyles);