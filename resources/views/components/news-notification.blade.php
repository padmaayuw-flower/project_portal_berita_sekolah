esources/views/components/news-notification.blade.php</path>
<content lines="1-50"><div id="news-notification" class="fixed top-20 right-4 z-50 max-w-sm w-full hidden">
    <div class="bg-white rounded-lg shadow-lg border border-gray-200 overflow-hidden transform transition-all duration-300 ease-in-out">
        <!-- Header -->
        <div class="bg-blue-600 text-white px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path>
                </svg>
                <span class="font-semibold text-sm">Artikel Baru!</span>
            </div>
            <button id="close-notification" class="text-blue-200 hover:text-white transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Content -->
        <div id="notification-content" class="p-4">
            <!-- Will be populated by JavaScript -->
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
            <a href="{{ route('news.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-medium">
                Lihat semua berita →
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notification = document.getElementById('news-notification');
    const closeBtn = document.getElementById('close-notification');
    const content = document.getElementById('notification-content');

    // Close notification
    closeBtn.addEventListener('click', function() {
        hideNotification();
    });

    // Auto-hide after 10 seconds
    let autoHideTimeout;

    function showNotification(newsData) {
        // Clear existing content
        content.innerHTML = '';

        // Create notification content
        const articleDiv = document.createElement('div');
        articleDiv.innerHTML = `
            <div class="flex items-start gap-3">
                ${newsData.image_url ? `
                    <img src="${newsData.image_url.startsWith('http') ? newsData.image_url : '/storage/' + newsData.image_url}"
                         alt="${newsData.title}"
                         class="w-12 h-12 rounded-lg object-cover flex-shrink-0">
                ` : `
                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                    </div>
                `}
                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-semibold text-gray-900 line-clamp-2 mb-1">
                        ${newsData.title}
                    </h4>
                    <p class="text-xs text-gray-600 line-clamp-2 mb-2">
                        ${newsData.excerpt}
                    </p>
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <span>${newsData.category ? newsData.category : 'Berita'}</span>
                        <span>•</span>
                        <span>${newsData.published_at}</span>
                    </div>
                </div>
            </div>
            <div class="mt-3">
                <a href="${newsData.url}"
                   class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-xs font-medium rounded hover:bg-blue-700 transition-colors">
                    Baca Sekarang
                </a>
            </div>
        `;

        content.appendChild(articleDiv);

        // Show notification
        notification.classList.remove('hidden');
        notification.classList.add('animate-in', 'slide-in-from-right');

        // Auto-hide after 10 seconds
        clearTimeout(autoHideTimeout);
        autoHideTimeout = setTimeout(() => {
            hideNotification();
        }, 10000);
    }

    function hideNotification() {
        notification.classList.add('hidden');
        clearTimeout(autoHideTimeout);
    }

    // Listen for news published events (via polling for now)
    let lastCheck = Date.now();
    let checkInterval;

    function checkForNewNews() {
        fetch('/api/news/recent-published?since=' + lastCheck)
            .then(response => response.json())
            .then(data => {
                if (data.news && data.news.length > 0) {
                    // Show notification for the most recent news
                    const latestNews = data.news[0];
                    showNotification(latestNews);
                    lastCheck = Date.now();
                }
            })
            .catch(error => {
                console.log('Error checking for new news:', error);
            });
    }

    // Check for new news every 30 seconds
    checkInterval = setInterval(checkForNewNews, 30000);

    // Initial check
    setTimeout(checkForNewNews, 2000);

    // Clean up on page unload
    window.addEventListener('beforeunload', function() {
        clearInterval(checkInterval);
        clearTimeout(autoHideTimeout);
    });
});
</script>