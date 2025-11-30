function pagination() {
    // Get pagination data from data attributes
    const paginationElement = document.getElementById('enhanced-pagination');
    if (!paginationElement) return {};
    
    const data = paginationElement.dataset;
    
    return {
        currentPage: parseInt(data.currentPage) || 1,
        lastPage: parseInt(data.lastPage) || 1,
        jumpToPage: null,
        
        goToPage() {
            const url = new URL(window.location);
            url.searchParams.set('page', this.currentPage);
            window.location.href = url.toString();
        },
        
        jumpTo() {
            const page = parseInt(this.jumpToPage);
            if (page >= 1 && page <= this.lastPage) {
                const url = new URL(window.location);
                url.searchParams.set('page', page);
                window.location.href = url.toString();
            }
        }
    };
}

function itemsPerPage() {
    // Get items per page data from data attributes
    const paginationElement = document.getElementById('enhanced-pagination');
    if (!paginationElement) return {};
    
    const data = paginationElement.dataset;
    
    return {
        perPage: parseInt(data.perPage) || 20,
        
        updatePerPage() {
            const url = new URL(window.location);
            url.searchParams.set('per_page', this.perPage);
            url.searchParams.set('page', '1'); // Reset to first page
            window.location.href = url.toString();
        }
    };
}
