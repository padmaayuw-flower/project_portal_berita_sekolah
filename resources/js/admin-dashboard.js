/**
 * Admin Dashboard Real-time Updates
 * Handles real-time data refresh and interactive features
 */

class AdminDashboard {
    constructor() {
        this.refreshInterval = 30000; // 30 seconds
        this.init();
    }

    init() {
        this.bindEvents();
        this.startRealtimeUpdates();
        this.initializeCharts();
    }

    /**
     * Bind event listeners for dashboard interactions
     */
    bindEvents() {
        // Manual refresh button
        const refreshBtn = document.querySelector('[data-dashboard-refresh]');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => {
                this.refreshDashboard();
            });
        }

        // Export data button
        const exportBtn = document.querySelector('[data-export-data]');
        if (exportBtn) {
            exportBtn.addEventListener('click', () => {
                this.exportData();
            });
        }

        // Period selector for charts
        const periodSelect = document.querySelector('[data-chart-period]');
        if (periodSelect) {
            periodSelect.addEventListener('change', (e) => {
                this.updateChartData(e.target.value);
            });
        }
    }

    /**
     * Start real-time dashboard updates
     */
    startRealtimeUpdates() {
        // Initial load
        this.refreshDashboard();

        // Set up periodic updates
        setInterval(() => {
            this.refreshDashboard();
        }, this.refreshInterval);
    }

    /**
     * Refresh dashboard data
     */
    async refreshDashboard() {
        try {
            this.showLoading(true);

            const response = await fetch('/admin/dashboard/realtime');
            const data = await response.json();

            if (data.success) {
                this.updateStats(data.data.stats);
                this.updateEngagementStats(data.data.engagement);
                this.updateLastRefreshTime();
            } else {
                throw new Error(data.message || 'Failed to refresh dashboard data');
            }

        } catch (error) {
            console.error('Dashboard refresh error:', error);
            this.showError(error.message || 'Failed to refresh dashboard data');
        } finally {
            this.showLoading(false);
        }
    }

    /**
     * Update statistics cards
     */
    updateStats(stats) {
        const statElements = {
            'total_news': stats.total_news,
            'published_news': stats.published_news,
            'total_views': this.formatNumber(stats.total_views),
            'views_this_month': this.formatNumber(stats.views_this_month),
            'total_reactions': stats.total_reactions,
            'reactions_today': stats.reactions_today,
            'total_bookmarks': stats.total_bookmarks,
            'subscribers': stats.subscribers,
            'verified_subscribers': stats.verified_subscribers,
            'pending_comments': stats.pending_comments,
            'total_users': stats.total_users,
            'comments_today': stats.comments_today,
            'total_categories': stats.total_categories,
            'news_this_week': stats.news_this_week
        };

        Object.keys(statElements).forEach(key => {
            const element = document.querySelector(`[data-stat="${key}"]`);
            if (element) {
                const oldValue = element.textContent;
                const newValue = statElements[key];
                
                if (oldValue !== newValue.toString()) {
                    element.textContent = newValue;
                    this.animateValue(element, oldValue, newValue);
                }
            }
        });
    }

    /**
     * Update engagement statistics
     */
    updateEngagementStats(engagement) {
        // Update top reacted news
        if (engagement.top_reacted_news) {
            this.updateTopReactedNews(engagement.top_reacted_news);
        }

        // Update top bookmarked news
        if (engagement.top_bookmarked_news) {
            this.updateTopBookmarkedNews(engagement.top_bookmarked_news);
        }

        // Update most viewed this week
        if (engagement.most_viewed_this_week) {
            this.updateMostViewedThisWeek(engagement.most_viewed_this_week);
        }
    }

    /**
     * Update top reacted news section
     */
    updateTopReactedNews(news) {
        const container = document.querySelector('[data-top-reacted]');
        if (!container) return;

        const html = news.map((article, index) => `
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 bg-pink-100 text-pink-600 rounded-full flex items-center justify-center font-semibold text-sm">
                        ${index + 1}
                    </span>
                    <div>
                        <h4 class="font-medium text-gray-900 text-sm line-clamp-1">${article.title}</h4>
                        <p class="text-xs text-gray-500">${article.category?.name || 'Uncategorized'}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-pink-600">${article.reactions_count}</p>
                    <p class="text-xs text-gray-500">reactions</p>
                </div>
            </div>
        `).join('');

        container.innerHTML = html;
    }

    /**
     * Update top bookmarked news section
     */
    updateTopBookmarkedNews(news) {
        const container = document.querySelector('[data-top-bookmarked]');
        if (!container) return;

        const html = news.map((article, index) => `
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center font-semibold text-sm">
                        ${index + 1}
                    </span>
                    <div>
                        <h4 class="font-medium text-gray-900 text-sm line-clamp-1">${article.title}</h4>
                        <p class="text-xs text-gray-500">${article.category?.name || 'Uncategorized'}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-yellow-600">${article.bookmarks_count}</p>
                    <p class="text-xs text-gray-500">bookmarks</p>
                </div>
            </div>
        `).join('');

        container.innerHTML = html;
    }

    /**
     * Update most viewed this week section
     */
    updateMostViewedThisWeek(news) {
        const container = document.querySelector('[data-most-viewed-week]');
        if (!container) return;

        const html = news.map((article, index) => `
            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-semibold text-sm">
                        ${index + 1}
                    </span>
                    <div>
                        <h4 class="font-medium text-gray-900 text-sm line-clamp-1">${article.title}</h4>
                        <p class="text-xs text-gray-500">${article.category?.name || 'Uncategorized'}</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-green-600">${this.formatNumber(article.views_count)}</p>
                    <p class="text-xs text-gray-500">views</p>
                </div>
            </div>
        `).join('');

        container.innerHTML = html;
    }

    /**
     * Initialize charts
     */
    async initializeCharts() {
        const chartContainer = document.querySelector('[data-dashboard-chart]');
        if (!chartContainer) return;

        try {
            const response = await fetch('/admin/dashboard/chart-data?period=30');
            const data = await response.json();

            if (data.success) {
                this.renderChart(data.data);
            }
        } catch (error) {
            console.error('Failed to load chart data:', error);
        }
    }

    /**
     * Render dashboard chart
     */
    renderChart(data) {
        // Simple chart implementation using CSS and HTML
        // In a real implementation, you might use Chart.js or similar
        const chartContainer = document.querySelector('[data-dashboard-chart]');
        if (!chartContainer) return;

        const maxNewsCount = Math.max(...data.news.map(item => item.count));
        const maxViewsCount = Math.max(...data.views.map(item => parseInt(item.views)));

        const chartHtml = `
            <div class="space-y-4">
                <div>
                    <h4 class="text-sm font-medium text-gray-600 mb-2">Articles Published</h4>
                    <div class="space-y-2">
                        ${data.news.map(item => `
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-gray-500 w-16">${item.date}</span>
                                <div class="flex-1 bg-gray-200 rounded-full h-6 relative overflow-hidden">
                                    <div class="bg-blue-500 h-full rounded-full transition-all duration-500" 
                                         style="width: ${(item.count / maxNewsCount) * 100}%"></div>
                                    <span class="absolute inset-0 flex items-center justify-center text-xs font-medium text-white">
                                        ${item.count}
                                    </span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-600 mb-2">Total Views</h4>
                    <div class="space-y-2">
                        ${data.views.map(item => `
                            <div class="flex items-center gap-3">
                                <span class="text-xs text-gray-500 w-16">${item.date}</span>
                                <div class="flex-1 bg-gray-200 rounded-full h-6 relative overflow-hidden">
                                    <div class="bg-green-500 h-full rounded-full transition-all duration-500" 
                                         style="width: ${(parseInt(item.views) / maxViewsCount) * 100}%"></div>
                                    <span class="absolute inset-0 flex items-center justify-center text-xs font-medium text-white">
                                        ${this.formatNumber(item.views)}
                                    </span>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </div>
        `;

        chartContainer.innerHTML = chartHtml;
    }

    /**
     * Update chart data for different periods
     */
    async updateChartData(period) {
        try {
            const response = await fetch(`/admin/dashboard/chart-data?period=${period}`);
            const data = await response.json();

            if (data.success) {
                this.renderChart(data.data);
            }
        } catch (error) {
            console.error('Failed to update chart data:', error);
        }
    }

    /**
     * Export dashboard data
     */
    exportData() {
        window.open('/admin/dashboard/export', '_blank');
    }

    /**
     * Update last refresh time
     */
    updateLastRefreshTime() {
        const element = document.querySelector('[data-last-refresh]');
        if (element) {
            element.textContent = new Date().toLocaleTimeString();
        }
    }

    /**
     * Show/hide loading state
     */
    showLoading(show) {
        const loadingElements = document.querySelectorAll('[data-dashboard-loading]');
        loadingElements.forEach(element => {
            element.style.display = show ? 'block' : 'none';
        });
    }

    /**
     * Show error message
     */
    showError(message) {
        const errorElement = document.querySelector('[data-dashboard-error]');
        if (errorElement) {
            errorElement.textContent = message;
            errorElement.style.display = 'block';
            
            setTimeout(() => {
                errorElement.style.display = 'none';
            }, 5000);
        }
    }

    /**
     * Animate value changes
     */
    animateValue(element, start, end) {
        element.classList.add('animate-pulse');
        setTimeout(() => {
            element.classList.remove('animate-pulse');
        }, 1000);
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
}

// Initialize dashboard when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => new AdminDashboard());
} else {
    new AdminDashboard();
}

// Export for use in other modules
window.AdminDashboard = AdminDashboard;
