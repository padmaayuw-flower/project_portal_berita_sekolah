// Dark Mode Toggle functionality
class DarkModeManager {
    constructor() {
        this.storageKey = 'darkMode';
        this.darkClass = 'dark';
        this.init();
    }

    init() {
        // Check for saved preference or system preference
        const savedMode = localStorage.getItem(this.storageKey);
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        
        // Set initial mode
        if (savedMode !== null) {
            this.setMode(savedMode === 'true');
        } else if (systemPrefersDark) {
            this.setMode(true);
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (localStorage.getItem(this.storageKey) === null) {
                this.setMode(e.matches);
            }
        });

        // Setup toggle buttons
        this.setupToggleButtons();
    }

    setupToggleButtons() {
        const toggleButtons = document.querySelectorAll('[data-dark-mode-toggle]');
        
        toggleButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggle();
            });

            // Update button state
            this.updateButtonState(button);
        });
    }

    toggle() {
        const isDark = document.documentElement.classList.contains(this.darkClass);
        this.setMode(!isDark);
    }

    setMode(isDark) {
        const html = document.documentElement;
        
        if (isDark) {
            html.classList.add(this.darkClass);
            localStorage.setItem(this.storageKey, 'true');
        } else {
            html.classList.remove(this.darkClass);
            localStorage.setItem(this.storageKey, 'false');
        }

        // Update all toggle buttons
        this.updateAllButtonStates();
        
        // Dispatch custom event
        window.dispatchEvent(new CustomEvent('darkModeChanged', { 
            detail: { isDark } 
        }));
    }

    updateAllButtonStates() {
        const toggleButtons = document.querySelectorAll('[data-dark-mode-toggle]');
        toggleButtons.forEach(button => this.updateButtonState(button));
    }

    updateButtonState(button) {
        const isDark = document.documentElement.classList.contains(this.darkClass);
        const icon = button.querySelector('[data-dark-mode-icon]');
        const lightIcon = button.querySelector('[data-light-mode-icon]');
        
        if (icon && lightIcon) {
            if (isDark) {
                icon.classList.add('hidden');
                lightIcon.classList.remove('hidden');
            } else {
                icon.classList.remove('hidden');
                lightIcon.classList.add('hidden');
            }
        }

        // Update aria-label for accessibility
        button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
    }

    // Get current mode
    isDark() {
        return document.documentElement.classList.contains(this.darkClass);
    }

    // Enable/disable dark mode programmatically
    enable() {
        this.setMode(true);
    }

    disable() {
        this.setMode(false);
    }
}

// Initialize dark mode when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.darkModeManager = new DarkModeManager();
});

// Export for use in other scripts
window.DarkModeManager = DarkModeManager;
