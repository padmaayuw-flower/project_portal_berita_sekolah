// Custom Analytics Tracker
window.SchoolAnalytics = {
    track: function(eventName, properties) {
        // Send to Google Analytics
        if (typeof gtag !== 'undefined') {
            gtag('event', eventName, properties);
        }
        
        // Send to Facebook Pixel
        if (typeof fbq !== 'undefined') {
            fbq('trackCustom', eventName, properties);
        }
        
        // Custom tracking
        this.sendToBackend(eventName, properties);
    },
    
    trackPageView: function(pageName, properties) {
        const defaultProperties = {
            page_title: document.title,
            page_location: window.location.href,
            page_path: window.location.pathname,
            user_agent: navigator.userAgent,
            timestamp: new Date().toISOString()
        };
        
        const mergedProperties = Object.assign(defaultProperties, properties || {});
        
        // Get analytics config from data attribute
        const configElement = document.getElementById('analytics-config');
        if (configElement && typeof gtag !== 'undefined') {
            const config = JSON.parse(configElement.dataset.config);
            if (config.googleAnalyticsId) {
                // Initialize Google Analytics
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', config.googleAnalyticsId, {
                    'anonymize_ip': true,
                    'cookie_flags': 'SameSite=Lax;Secure',
                    'custom_map': {'dimension1': 'user_type'}
                });
                
                // Track page view
                gtag('config', config.googleAnalyticsId, {
                    page_title: pageName,
                    page_location: window.location.href,
                    page_path: window.location.pathname
                });
            }
            
            // Initialize Facebook Pixel
            if (config.facebookPixelId && typeof fbq !== 'undefined') {
                fbq('init', config.facebookPixelId);
                fbq('track', 'PageView');
            }
            
            // Initialize Hotjar
            if (config.hotjarId) {
                h._hjSettings = {hjid: config.hotjarId, hjsv: 6};
            }
        }
        
        this.track('page_view', mergedProperties);
    },
    
    trackUserEngagement: function(action, properties) {
        const defaultProperties = {
            action: action,
            timestamp: new Date().toISOString(),
            session_id: this.getSessionId()
        };
        
        const mergedProperties = Object.assign(defaultProperties, properties || {});
        this.track('user_engagement', mergedProperties);
    },
    
    trackNewsInteraction: function(newsId, action, properties) {
        const defaultProperties = {
            news_id: newsId,
            action: action,
            category: 'news_interaction',
            timestamp: new Date().toISOString()
        };
        
        const mergedProperties = Object.assign(defaultProperties, properties || {});
        this.track('news_interaction', mergedProperties);
    },
    
    trackSearch: function(query, resultsCount, properties) {
        const defaultProperties = {
            search_query: query,
            results_count: resultsCount,
            category: 'search',
            timestamp: new Date().toISOString()
        };
        
        const mergedProperties = Object.assign(defaultProperties, properties || {});
        this.track('search', mergedProperties);
    },
    
    trackFormSubmission: function(formName, properties) {
        const defaultProperties = {
            form_name: formName,
            category: 'form_submission',
            timestamp: new Date().toISOString()
        };
        
        const mergedProperties = Object.assign(defaultProperties, properties || {});
        this.track('form_submission', mergedProperties);
    },
    
    getSessionId: function() {
        let sessionId = sessionStorage.getItem('school_session_id');
        if (!sessionId) {
            sessionId = 'session_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            sessionStorage.setItem('school_session_id', sessionId);
        }
        return sessionId;
    },
    
    sendToBackend: function(eventName, properties) {
        // Send to custom analytics endpoint
        fetch('/api/analytics/track', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
            },
            body: JSON.stringify({
                event: eventName,
                properties: properties,
                url: window.location.href,
                user_agent: navigator.userAgent,
                referrer: document.referrer,
                timestamp: new Date().toISOString()
            })
        }).catch(function(error) {
            console.log('Analytics tracking error:', error);
        });
    },
    
    // Initialize page tracking
    init: function() {
        // Track initial page view
        this.trackPageView('initial_page_load');
        
        // Track scroll depth
        this.trackScrollDepth();
        
        // Track time on page
        this.trackTimeOnPage();
        
        // Track outbound links
        this.trackOutboundLinks();
        
        // Track downloads
        this.trackDownloads();
    },
    
    trackScrollDepth: function() {
        const thresholds = [25, 50, 75, 90, 100];
        let trackedThresholds = [];
        
        window.addEventListener('scroll', function() {
            const scrollPercentage = Math.round(
                (window.scrollY / (document.body.scrollHeight - window.innerHeight)) * 100
            );
            
            thresholds.forEach(function(threshold) {
                if (scrollPercentage >= threshold && !trackedThresholds.includes(threshold)) {
                    trackedThresholds.push(threshold);
                    window.SchoolAnalytics.trackUserEngagement('scroll_depth', {
                        scroll_percentage: threshold,
                        scroll_position: window.scrollY
                    });
                }
            });
        });
    },
    
    trackTimeOnPage: function() {
        let startTime = Date.now();
        let lastActivity = Date.now();
        
        // Track activity
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(function(event) {
            document.addEventListener(event, function() {
                lastActivity = Date.now();
            });
        });
        
        // Track time on page when user leaves
        window.addEventListener('beforeunload', function() {
            const timeOnPage = Math.round((Date.now() - startTime) / 1000);
            const timeSinceLastActivity = Math.round((Date.now() - lastActivity) / 1000);
            
            window.SchoolAnalytics.trackUserEngagement('time_on_page', {
                time_on_page_seconds: timeOnPage,
                time_since_last_activity_seconds: timeSinceLastActivity
            });
        });
    },
    
    trackOutboundLinks: function() {
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.hostname && link.hostname !== window.location.hostname) {
                window.SchoolAnalytics.trackUserEngagement('outbound_link_click', {
                    link_url: link.href,
                    link_text: link.textContent.trim(),
                    link_hostname: link.hostname
                });
            }
        });
    },
    
    trackDownloads: function() {
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.href) {
                const fileExtensions = ['.pdf', '.doc', '.docx', '.xls', '.xlsx', '.ppt', '.pptx', '.zip', '.rar'];
                const hasDownloadExtension = fileExtensions.some(function(ext) {
                    return link.href.toLowerCase().includes(ext);
                });
                
                if (hasDownloadExtension) {
                    window.SchoolAnalytics.trackUserEngagement('file_download', {
                        file_url: link.href,
                        file_name: link.href.split('/').pop(),
                        file_extension: link.href.split('.').pop()
                    });
                }
            }
        });
    }
};

// Initialize analytics when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    window.SchoolAnalytics.init();
});
