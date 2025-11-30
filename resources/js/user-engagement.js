/**
 * User Engagement Module
 * Handles reactions, bookmarks, and reading progress tracking
 * Integrates with backend API endpoints
 */

class UserEngagement {
    constructor() {
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadEngagementData();
    }

    /**
     * Bind all event listeners for user engagement features
     */
    bindEvents() {
        // Reaction buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('[data-reaction-btn]')) {
                e.preventDefault();
                const btn = e.target.closest('[data-reaction-btn]');
                const newsId = btn.dataset.newsId;
                const reactionType = btn.dataset.reactionType;
                this.handleReaction(newsId, reactionType, btn);
            }
        });


        // Reading progress tracking
        this.initReadingProgress();
    }

    /**
     * Handle user reactions (like, love, etc.)
     */
    async handleReaction(newsId, reactionType, buttonElement) {
        try {
            this.showLoading(buttonElement);

            const newsSlug = buttonElement.dataset.newsSlug;
            const response = await fetch(`/news/${newsSlug}/reactions`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ reaction_type: reactionType })
            });

            const data = await response.json();

            if (data.success) {
                this.updateReactionUI(buttonElement, data);
                this.showToast(data.message, 'success');

                // Update all reaction counts on the page
                this.updateReactionCounts(newsId, data.counts);
            } else {
                throw new Error(data.message || 'Failed to process reaction');
            }

        } catch (error) {
            console.error('Reaction error:', error);
            this.showToast('Failed to process reaction. Please try again.', 'error');
        } finally {
            this.hideLoading(buttonElement);
        }
    }


    /**
     * Update reaction button UI after successful reaction
     */
    updateReactionUI(button, data) {
        const reactionType = button.dataset.reactionType;
        const countSpan = button.querySelector('.reaction-count');
        
        // Update count
        if (countSpan) {
            countSpan.textContent = data.counts[reactionType] || 0;
        }

        // Update button state
        const isActive = data.added;
        button.classList.toggle('active', isActive);
        
        // Update icon and text based on state
        const icon = button.querySelector('svg');
        const text = button.querySelector('.reaction-text');
        
        if (isActive) {
            button.classList.add('bg-blue-100', 'text-blue-800');
            button.classList.remove('bg-gray-100', 'text-gray-700');
            
            if (reactionType === 'like') {
                icon.classList.add('text-blue-600');
            } else if (reactionType === 'love') {
                icon.classList.add('text-red-600');
            }
        } else {
            button.classList.remove('bg-blue-100', 'text-blue-800', 'text-blue-600', 'text-red-600');
            button.classList.add('bg-gray-100', 'text-gray-700');
        }

        // Update aria attributes for accessibility
        button.setAttribute('aria-pressed', isActive);
    }


    /**
     * Update all reaction counts for a news article
     */
    updateReactionCounts(newsId, counts) {
        const newsArticle = document.querySelector(`[data-news-id="${newsId}"]`);
        if (!newsArticle) return;

        // Update each reaction type count
        Object.keys(counts).forEach(reactionType => {
            const button = newsArticle.querySelector(`[data-reaction-type="${reactionType}"] .reaction-count`);
            if (button) {
                button.textContent = counts[reactionType];
            }
        });
    }

    /**
     * Initialize reading progress tracking
     */
    initReadingProgress() {
        const newsArticle = document.querySelector('[data-news-id]');
        if (!newsArticle) return;

        let progress = 0;
        let lastProgress = 0;

        const updateProgress = () => {
            const article = newsArticle.querySelector('.prose');
            if (!article) return;

            const articleTop = article.offsetTop;
            const articleHeight = article.offsetHeight;
            const windowHeight = window.innerHeight;
            const scrollTop = window.pageYOffset;

            const progressTop = Math.max(0, scrollTop - articleTop + windowHeight);
            progress = Math.min(100, Math.max(0, (progressTop / articleHeight) * 100));

            // Only update if progress changed significantly (1% threshold)
            if (Math.abs(progress - lastProgress) >= 1) {
                this.saveReadingProgress(newsArticle.dataset.newsId, Math.round(progress));
                lastProgress = progress;
            }
        };

        // Throttled scroll handler
        let ticking = false;
        const handleScroll = () => {
            if (!ticking) {
                requestAnimationFrame(() => {
                    updateProgress();
                    ticking = false;
                });
                ticking = true;
            }
        };

        window.addEventListener('scroll', handleScroll, { passive: true });
        updateProgress(); // Initial call
    }

    /**
     * Save reading progress to backend
     */
    async saveReadingProgress(newsId, progress) {
        try {
            const newsArticle = document.querySelector(`[data-news-id="${newsId}"]`);
            const newsSlug = newsArticle ? newsArticle.dataset.newsSlug : null;
            if (!newsSlug) return;

            await fetch(`/news/${newsSlug}/reading-progress`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ progress })
            });
        } catch (error) {
            console.error('Failed to save reading progress:', error);
        }
    }

    /**
     * Load existing engagement data on page load
     */
    loadEngagementData() {
        // This will be called after DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            this.preloadEngagementData();
            this.startRealtimeUpdates();
        });
    }

    /**
     * Start real-time updates for engagement data
     */
    startRealtimeUpdates() {
        // Update engagement data every 30 seconds
        this.realtimeInterval = setInterval(() => {
            this.updateRealtimeEngagementData();
        }, 30000);

        // Also update when page becomes visible (user returns to tab)
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) {
                this.updateRealtimeEngagementData();
            }
        });
    }

    /**
     * Update engagement data in real-time
     */
    async updateRealtimeEngagementData() {
        const newsArticles = document.querySelectorAll('[data-news-id]');

        for (const article of newsArticles) {
            const newsId = article.dataset.newsId;
            const newsSlug = article.dataset.newsSlug;
            try {
                const response = await fetch(`/api/news/${newsSlug}/engagement`);
                const data = await response.json();

                if (data.success) {
                    this.updateRealtimeUI(article, data);
                }
            } catch (error) {
                console.log('Failed to update real-time engagement data:', error);
            }
        }
    }

    /**
     * Update UI with real-time data
     */
    updateRealtimeUI(articleElement, data) {
        const { reaction_counts, views_count, comments_count } = data;

        // Update view count
        const viewCountElement = articleElement.querySelector('.view-count, [data-views-count]');
        if (viewCountElement) {
            viewCountElement.textContent = this.formatNumber(views_count);
        }

        // Update comment count
        const commentCountElement = articleElement.querySelector('.comment-count, [data-comments-count]');
        if (commentCountElement) {
            commentCountElement.textContent = this.formatNumber(comments_count);
        }

        // Update reaction counts
        if (reaction_counts) {
            Object.keys(reaction_counts).forEach(type => {
                const countSpan = articleElement.querySelector(`[data-reaction-type="${type}"] .reaction-count`);
                if (countSpan) {
                    const currentCount = parseInt(countSpan.textContent) || 0;
                    const newCount = reaction_counts[type];

                    // Only update if count changed
                    if (currentCount !== newCount) {
                        countSpan.textContent = newCount;

                        // Add visual indicator for count change
                        this.animateCountChange(countSpan);
                    }
                }
            });
        }
    }

    /**
     * Format numbers for display
     */
    formatNumber(num) {
        if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(1) + 'K';
        }
        return num.toString();
    }

    /**
     * Animate count changes
     */
    animateCountChange(element) {
        element.classList.add('count-changed');
        setTimeout(() => {
            element.classList.remove('count-changed');
        }, 1000);
    }

    /**
     * Preload engagement data for all news articles on the page
     */
    async preloadEngagementData() {
        const newsArticles = document.querySelectorAll('[data-news-id]');

        for (const article of newsArticles) {
            const newsId = article.dataset.newsId;
            const newsSlug = article.dataset.newsSlug;
            try {
                const response = await fetch(`/api/news/${newsSlug}/engagement`);
                const data = await response.json();

                if (data.success) {
                    this.applyEngagementData(article, data);
                }
            } catch (error) {
                console.error('Failed to load engagement data:', error);
                // Fallback: try to load from page data if available
                this.loadEngagementDataFromPage(article, newsId);
            }
        }
    }

    /**
     * Fallback method to load engagement data from page variables
     */
    loadEngagementDataFromPage(articleElement, newsId) {
        // Check if data is available from the page (for news detail page)
        if (window.engagementData && window.engagementData[newsId]) {
            this.applyEngagementData(articleElement, window.engagementData[newsId]);
        }
    }

    /**
     * Apply loaded engagement data to the UI
     */
    applyEngagementData(articleElement, data) {
        const { user_reaction, reaction_counts } = data;

        // Apply user reaction state
        if (user_reaction) {
            const reactionBtn = articleElement.querySelector(`[data-reaction-type="${user_reaction.reaction_type}"]`);
            if (reactionBtn) {
                this.updateReactionUI(reactionBtn, {
                    added: true,
                    counts: reaction_counts
                });
            }
        }

        // Apply reaction counts
        if (reaction_counts) {
            Object.keys(reaction_counts).forEach(type => {
                const countSpan = articleElement.querySelector(`[data-reaction-type="${type}"] .reaction-count`);
                if (countSpan) {
                    countSpan.textContent = reaction_counts[type];
                }
            });
        }
    }

    /**
     * Show loading state on button
     */
    showLoading(button) {
        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
        
        // Add spinner
        const spinner = document.createElement('div');
        spinner.className = 'inline-block w-4 h-4 border-2 border-current border-t-transparent rounded-full animate-spin mr-2';
        button.insertBefore(spinner, button.firstChild);
    }

    /**
     * Hide loading state on button
     */
    hideLoading(button) {
        button.disabled = false;
        button.classList.remove('opacity-50', 'cursor-not-allowed');
        
        // Remove spinner
        const spinner = button.querySelector('.animate-spin');
        if (spinner) {
            spinner.remove();
        }
    }

    /**
     * Show toast notification
     */
    showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full ${
            type === 'success' ? 'bg-green-500 text-white' :
            type === 'error' ? 'bg-red-500 text-white' :
            'bg-blue-500 text-white'
        }`;
        toast.textContent = message;

        document.body.appendChild(toast);

        // Animate in
        setTimeout(() => {
            toast.classList.remove('translate-x-full');
        }, 100);

        // Animate out and remove
        setTimeout(() => {
            toast.classList.add('translate-x-full');
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 300);
        }, 3000);
    }
}

// Initialize user engagement when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => new UserEngagement());
} else {
    new UserEngagement();
}

// Export for use in other modules
window.UserEngagement = UserEngagement;