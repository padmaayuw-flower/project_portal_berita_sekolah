/**
 * Search Module
 * Handles autocomplete search, trending topics, and search functionality
 */

class SearchModule {
    constructor() {
        this.searchInput = null;
        this.searchResults = null;
        this.minQueryLength = 2;
        this.debounceDelay = 300;
        this.debounceTimer = null;
        this.currentQuery = '';
        this.selectedIndex = -1;
        this.init();
    }

    init() {
        this.bindElements();
        this.bindEvents();
        this.loadTrendingTopics();
    }

    /**
     * Find and cache DOM elements
     */
    bindElements() {
        this.searchInput = document.querySelector('[data-search-input]');
        this.searchResults = document.querySelector('[data-search-results]');
        this.searchForm = document.querySelector('[data-search-form]');
        this.trendingContainer = document.querySelector('[data-trending-topics]');
    }

    /**
     * Bind event listeners
     */
    bindEvents() {
        if (this.searchInput) {
            // Input event for autocomplete
            this.searchInput.addEventListener('input', (e) => {
                this.handleInput(e.target.value);
            });

            // Keyboard navigation
            this.searchInput.addEventListener('keydown', (e) => {
                this.handleKeyNavigation(e);
            });

            // Focus events
            this.searchInput.addEventListener('focus', () => {
                this.showResults();
            });

            this.searchInput.addEventListener('blur', () => {
                // Delay hiding to allow clicking on results
                setTimeout(() => this.hideResults(), 200);
            });
        }

        // Close results when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('[data-search-container]')) {
                this.hideResults();
            }
        });

        // Form submission
        if (this.searchForm) {
            this.searchForm.addEventListener('submit', (e) => {
                this.handleFormSubmit(e);
            });
        }
    }

    /**
     * Handle input with debouncing
     */
    handleInput(query) {
        this.currentQuery = query.trim();

        // Clear existing timer
        if (this.debounceTimer) {
            clearTimeout(this.debounceTimer);
        }

        if (this.currentQuery.length < this.minQueryLength) {
            this.hideResults();
            this.showTrendingTopics();
            return;
        }

        // Debounce search
        this.debounceTimer = setTimeout(() => {
            this.performSearch(this.currentQuery);
        }, this.debounceDelay);
    }

    /**
     * Perform autocomplete search
     */
    async performSearch(query) {
        try {
            const response = await fetch(`/api/search/autocomplete?q=${encodeURIComponent(query)}`);
            const data = await response.json();

            if (data.results && data.results.length > 0) {
                this.displayResults(data.results);
                this.recordSearch(query);
            } else {
                this.displayNoResults();
            }

        } catch (error) {
            console.error('Search error:', error);
            this.displayError();
        }
    }

    /**
     * Display search results
     */
    displayResults(results) {
        if (!this.searchResults) return;

        const html = results.map((result, index) => `
            <div class="search-result-item ${index === this.selectedIndex ? 'selected' : ''}" 
                 data-index="${index}"
                 data-url="${result.url}">
                <div class="flex items-start gap-3 p-3 hover:bg-gray-50 cursor-pointer transition-colors">
                    <div class="shrink-0">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium ${
                            result.type === 'news' ? 'bg-blue-100 text-blue-700' :
                            result.type === 'category' ? 'bg-green-100 text-green-700' :
                            'bg-purple-100 text-purple-700'
                        }">
                            ${result.typeLabel}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-medium text-gray-900 line-clamp-1">${this.highlightMatch(result.title, this.currentQuery)}</h4>
                        <p class="text-xs text-gray-500 line-clamp-2 mt-1">${result.description}</p>
                        <div class="flex items-center gap-3 mt-2 text-xs text-gray-400">
                            ${result.meta.date ? `<span>📅 ${result.meta.date}</span>` : ''}
                            ${result.meta.views ? `<span>👁 ${result.meta.views} views</span>` : ''}
                            ${result.meta.category ? `<span>📁 ${result.meta.category}</span>` : ''}
                            ${result.meta.count ? `<span>📊 ${result.meta.count} items</span>` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `).join('');

        this.searchResults.innerHTML = html;
        this.showResults();
        this.bindResultEvents();
    }

    /**
     * Display no results message
     */
    displayNoResults() {
        if (!this.searchResults) return;

        this.searchResults.innerHTML = `
            <div class="p-4 text-center text-gray-500">
                <svg class="w-8 h-8 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <p class="text-sm">Tidak ada hasil untuk "${this.currentQuery}"</p>
                <p class="text-xs mt-1">Coba kata kunci yang berbeda</p>
            </div>
        `;
        this.showResults();
    }

    /**
     * Display error message
     */
    displayError() {
        if (!this.searchResults) return;

        this.searchResults.innerHTML = `
            <div class="p-4 text-center text-red-500">
                <svg class="w-8 h-8 mx-auto mb-2 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-sm">Terjadi kesalahan saat mencari</p>
                <p class="text-xs mt-1">Silakan coba lagi nanti</p>
            </div>
        `;
        this.showResults();
    }

    /**
     * Show trending topics
     */
    showTrendingTopics() {
        if (!this.trendingContainer || this.currentQuery.length >= this.minQueryLength) return;

        const trending = this.getTrendingFromStorage();
        if (trending && trending.length > 0) {
            const html = `
                <div class="p-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-3">🔥 Trending Topics</h4>
                    <div class="flex flex-wrap gap-2">
                        ${trending.map(topic => `
                            <button class="trending-topic px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs rounded-full transition-colors"
                                    data-query="${topic.name}">
                                ${topic.name}
                            </button>
                        `).join('')}
                    </div>
                </div>
            `;
            this.trendingContainer.innerHTML = html;
            this.bindTrendingEvents();
        }
    }

    /**
     * Load trending topics from API
     */
    async loadTrendingTopics() {
        try {
            const response = await fetch('/api/search/trending');
            const data = await response.json();
            
            if (data.trending) {
                localStorage.setItem('trending_topics', JSON.stringify(data.trending));
                this.showTrendingTopics();
            }
        } catch (error) {
            console.error('Failed to load trending topics:', error);
        }
    }

    /**
     * Get trending topics from localStorage
     */
    getTrendingFromStorage() {
        try {
            const stored = localStorage.getItem('trending_topics');
            return stored ? JSON.parse(stored) : [];
        } catch {
            return [];
        }
    }

    /**
     * Bind trending topic events
     */
    bindTrendingEvents() {
        const topics = this.trendingContainer?.querySelectorAll('.trending-topic');
        topics?.forEach(topic => {
            topic.addEventListener('click', () => {
                const query = topic.dataset.query;
                this.searchInput.value = query;
                this.handleInput(query);
            });
        });
    }

    /**
     * Bind result item events
     */
    bindResultEvents() {
        const items = this.searchResults?.querySelectorAll('.search-result-item');
        items?.forEach(item => {
            item.addEventListener('click', () => {
                const url = item.dataset.url;
                if (url) {
                    window.location.href = url;
                }
            });

            item.addEventListener('mouseenter', () => {
                this.selectedIndex = parseInt(item.dataset.index);
                this.updateSelection();
            });
        });
    }

    /**
     * Handle keyboard navigation
     */
    handleKeyNavigation(e) {
        const items = this.searchResults?.querySelectorAll('.search-result-item');
        if (!items || items.length === 0) return;

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                this.selectedIndex = Math.min(this.selectedIndex + 1, items.length - 1);
                this.updateSelection();
                break;
            case 'ArrowUp':
                e.preventDefault();
                this.selectedIndex = Math.max(this.selectedIndex - 1, -1);
                this.updateSelection();
                break;
            case 'Enter':
                e.preventDefault();
                if (this.selectedIndex >= 0) {
                    const selectedItem = items[this.selectedIndex];
                    const url = selectedItem.dataset.url;
                    if (url) {
                        window.location.href = url;
                    }
                } else {
                    this.submitSearch();
                }
                break;
            case 'Escape':
                this.hideResults();
                this.searchInput.blur();
                break;
        }
    }

    /**
     * Update visual selection
     */
    updateSelection() {
        const items = this.searchResults?.querySelectorAll('.search-result-item');
        items?.forEach((item, index) => {
            if (index === this.selectedIndex) {
                item.classList.add('selected');
                item.scrollIntoView({ block: 'nearest' });
            } else {
                item.classList.remove('selected');
            }
        });
    }

    /**
     * Handle form submission
     */
    handleFormSubmit(e) {
        const query = this.searchInput?.value.trim();
        if (!query) {
            e.preventDefault();
            return;
        }

        this.recordSearch(query);
        // Allow normal form submission
    }

    /**
     * Submit search programmatically
     */
    submitSearch() {
        if (this.searchForm) {
            this.searchForm.submit();
        }
    }

    /**
     * Record search query for analytics
     */
    async recordSearch(query) {
        try {
            await fetch('/api/search/record', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                },
                body: JSON.stringify({ q: query })
            });
        } catch (error) {
            console.error('Failed to record search:', error);
        }
    }

    /**
     * Highlight matching text
     */
    highlightMatch(text, query) {
        if (!query) return text;
        
        const regex = new RegExp(`(${query})`, 'gi');
        return text.replace(regex, '<mark class="bg-yellow-200 text-yellow-900">$1</mark>');
    }

    /**
     * Show search results
     */
    showResults() {
        if (this.searchResults) {
            this.searchResults.style.display = 'block';
        }
    }

    /**
     * Hide search results
     */
    hideResults() {
        if (this.searchResults) {
            this.searchResults.style.display = 'none';
            this.selectedIndex = -1;
        }
    }
}

// Initialize search module when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => new SearchModule());
} else {
    new SearchModule();
}

// Export for use in other modules
window.SearchModule = SearchModule;
