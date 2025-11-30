/**
 * Homepage JavaScript functionality
 * Optimized for performance and maintainability
 */

// Counter animation for statistics
class CounterAnimation {
    constructor() {
        this.counters = document.querySelectorAll('[data-counter]');
        this.speed = 200;
        this.init();
    }

    init() {
        if (this.counters.length === 0) return;

        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px'
        };

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                    this.observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        this.counters.forEach(counter => {
            this.observer.observe(counter);
        });
    }

    animateCounter(counter) {
        const target = parseInt(counter.getAttribute('data-counter'));
        const increment = target / this.speed;
        let current = 0;

        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.ceil(current).toLocaleString();
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target.toLocaleString();
                if (target > 1000) {
                    counter.textContent = target.toLocaleString() + '+';
                }
            }
        };

        updateCounter();
    }
}

// Image loader with fade-in effect
class ImageLoader {
    constructor() {
        this.lazyImages = document.querySelectorAll('.image-load');
        this.init();
    }

    init() {
        if (this.lazyImages.length === 0) return;

        const imageObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.addEventListener('load', function() {
                        this.classList.add('loaded');
                    });
                    imageObserver.unobserve(img);
                }
            });
        });

        this.lazyImages.forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Smooth scroll for anchor links
class SmoothScroll {
    constructor() {
        this.init();
    }

    init() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }
}

// Ripple effect for buttons
class RippleEffect {
    constructor() {
        this.init();
    }

    init() {
        // Add ripple styles if not already present
        if (!document.querySelector('#ripple-styles')) {
            const style = document.createElement('style');
            style.id = 'ripple-styles';
            style.textContent = `
                .ripple {
                    position: absolute;
                    border-radius: 50%;
                    background: rgba(255, 255, 255, 0.5);
                    transform: scale(0);
                    animation: ripple-animation 0.6s ease-out;
                    pointer-events: none;
                }
                @keyframes ripple-animation {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
                .btn-press {
                    position: relative;
                    overflow: hidden;
                }
            `;
            document.head.appendChild(style);
        }

        document.querySelectorAll('.btn-press').forEach(button => {
            button.addEventListener('click', this.createRipple.bind(this));
        });
    }

    createRipple(e) {
        const button = e.currentTarget;
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.style.width = ripple.style.height = size + 'px';
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');

        button.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }
}

// Enhanced search functionality
class SearchEnhancement {
    constructor() {
        this.init();
    }

    init() {
        const searchInputs = document.querySelectorAll('input[name="q"]');
        searchInputs.forEach(input => {
            let searchTimeout;

            input.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    // Trigger search after user stops typing
                    const event = new CustomEvent('searchDebounced', {
                        detail: { query: this.value }
                    });
                    this.dispatchEvent(event);
                }, 300);
            });
        });
    }
}

// Reading progress indicator
class ReadingProgress {
    constructor() {
        this.progressBar = document.querySelector('.reading-progress');
        this.init();
    }

    init() {
        if (!this.progressBar) return;

        window.addEventListener('scroll', this.updateProgress.bind(this));
    }

    updateProgress() {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;

        this.progressBar.style.width = scrolled + '%';
    }
}

// Auto-hide flash messages
class FlashMessages {
    constructor() {
        this.init();
    }

    init() {
        const flashMessages = document.querySelectorAll('.notification');
        flashMessages.forEach(message => {
            setTimeout(() => {
                message.style.opacity = '0';
                setTimeout(() => {
                    message.remove();
                }, 300);
            }, 5000);
        });
    }
}

// Keyboard navigation for news cards
class KeyboardNavigation {
    constructor() {
        this.init();
    }

    init() {
        document.addEventListener('keydown', this.handleKeyNavigation.bind(this));
    }

    handleKeyNavigation(e) {
        if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
            const focusedCard = document.querySelector('.news-card:focus-within');
            if (focusedCard) {
                const cards = Array.from(document.querySelectorAll('.news-card'));
                const currentIndex = cards.indexOf(focusedCard);
                let newIndex;

                if (e.key === 'ArrowRight') {
                    newIndex = (currentIndex + 1) % cards.length;
                } else {
                    newIndex = (currentIndex - 1 + cards.length) % cards.length;
                }

                cards[newIndex].querySelector('a').focus();
                e.preventDefault();
            }
        }
    }
}

// Form validation and loading states
class FormEnhancement {
    constructor() {
        this.init();
    }

    init() {
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', this.handleFormSubmit.bind(this));
        });
    }

    handleFormSubmit(e) {
        const submitBtn = this.form.querySelector('button[type="submit"]');
        if (submitBtn && !submitBtn.disabled) {
            submitBtn.disabled = true;
            const originalContent = submitBtn.innerHTML;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            `;

            // Reset after 10 seconds in case of errors
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalContent;
            }, 10000);
        }
    }
}

// Initialize all components when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    new CounterAnimation();
    new ImageLoader();
    new SmoothScroll();
    new RippleEffect();
    new SearchEnhancement();
    new ReadingProgress();
    new FlashMessages();
    new KeyboardNavigation();
    new FormEnhancement();
});

// Export classes for potential reuse
export {
    CounterAnimation,
    ImageLoader,
    SmoothScroll,
    RippleEffect,
    SearchEnhancement,
    ReadingProgress,
    FlashMessages,
    KeyboardNavigation,
    FormEnhancement
};
