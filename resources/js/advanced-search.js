function advancedSearch() {
    return {
        query: '',
        results: [],
        categories: [],
        recentSearches: JSON.parse(localStorage.getItem('recentSearches') || '[]'),
        showResults: false,
        suggestions: ['berita', 'pengumuman', 'prestasi', 'kegiatan', 'sekolah'],
        loading: false,
        debounceTimer: null,
        
        init() {
            // Load categories from data attribute
            const categoriesData = document.getElementById('advanced-search')?.dataset.categories;
            if (categoriesData) {
                this.categories = JSON.parse(categoriesData);
            }
            
            // Load recent searches
            this.recentSearches = JSON.parse(localStorage.getItem('recentSearches') || '[]');
            
            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!e.target.closest('#advanced-search')) {
                    this.showResults = false;
                }
            });
        },
        
        search() {
            // Clear previous timer
            if (this.debounceTimer) {
                clearTimeout(this.debounceTimer);
            }
            
            // Don't search if query is too short
            if (this.query.length < 2) {
                this.results = [];
                this.showResults = false;
                return;
            }
            
            // Debounce search
            this.debounceTimer = setTimeout(() => {
                this.performSearch();
            }, 300);
        },
        
        performSearch() {
            this.loading = true;
            
            // Call search API
            fetch(`/api/search?q=${encodeURIComponent(this.query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                this.results = data.results || [];
                this.showResults = true;
                this.loading = false;
                
                // Add to recent searches
                this.addToRecentSearches(this.query);
            })
            .catch(error => {
                console.error('Search error:', error);
                this.loading = false;
            });
        },
        
        addToRecentSearches(query) {
            // Remove if already exists
            this.recentSearches = this.recentSearches.filter(item => item !== query);
            
            // Add to beginning
            this.recentSearches.unshift(query);
            
            // Keep only last 5
            this.recentSearches = this.recentSearches.slice(0, 5);
            
            // Save to localStorage
            localStorage.setItem('recentSearches', JSON.stringify(this.recentSearches));
        },
        
        selectSuggestion(suggestion) {
            this.query = suggestion;
            this.performSearch();
        },
        
        selectRecentSearch(search) {
            this.query = search;
            this.performSearch();
        },
        
        clearRecentSearches() {
            this.recentSearches = [];
            localStorage.removeItem('recentSearches');
        },
        
        goToResult(result) {
            window.location.href = result.url;
        },
        
        clearSearch() {
            this.query = '';
            this.results = [];
            this.showResults = false;
        },
        
        handleKeydown(e) {
            if (e.key === 'Escape') {
                this.showResults = false;
            } else if (e.key === 'Enter') {
                if (this.results.length > 0) {
                    this.goToResult(this.results[0]);
                }
            }
        }
    };
}
