<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use App\Models\User;
use App\Models\Comment;
use App\Models\Reaction;
use App\Models\Bookmark;
use App\Models\Subscriber;
use App\Services\UserEngagementService;
use App\Services\CacheService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $engagementService;
    protected $cacheService;

    public function __construct(UserEngagementService $engagementService, CacheService $cacheService)
    {
        $this->engagementService = $engagementService;
        $this->cacheService = $cacheService;
    }

    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        try {
            $stats = $this->getDashboardStats();
            $latestNews = $this->getLatestNews();
            $popularNews = $this->getPopularNews();
            $engagementStats = $this->getEngagementStats();
            $recentComments = $this->getRecentComments();
            $categories = $this->getCategories();

            return view('admin.dashboard', compact(
                'stats',
                'latestNews',
                'popularNews',
                'engagementStats',
                'recentComments',
                'categories'
            ));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Dashboard index error: ' . $e->getMessage());
            return response()->view('errors.500', ['exception' => $e], 500);
        }
    }

    /**
     * Get comprehensive dashboard statistics with caching
     */
    private function getDashboardStats()
    {
        return $this->cacheService->rememberShort('dashboard_stats', function () {
            return [
                'total_news' => News::count(),
                'published_news' => News::published()->count(),
                'draft_news' => News::whereNull('published_at')->count(),
                'total_categories' => Category::count(),
                'total_users' => User::count(),
                'admin_users' => User::where('role', 'admin')->count(),
                'total_comments' => Comment::count(),
                'total_views' => News::sum('views_count'),
                'views_this_month' => News::published()
                    ->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->sum('views_count'),
                'total_reactions' => Reaction::count(),
                'total_bookmarks' => Bookmark::count(),
                'subscribers' => Subscriber::where('is_active', true)->count(),
                'verified_subscribers' => Subscriber::verified()->count(),
                'comments_today' => Comment::whereDate('created_at', today())->count(),
                'reactions_today' => Reaction::whereDate('created_at', today())->count(),
                'news_this_week' => News::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            ];
        });
    }

    /**
     * Get latest news with engagement data
     */
    private function getLatestNews()
    {
        return News::with(['category', 'author'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($news) {
                $news->comments_count = $news->comments()->count();
                $news->reactions_count = Reaction::where('news_id', $news->id)->count();
                $news->bookmarks_count = Bookmark::where('news_id', $news->id)->count();
                return $news;
            });
    }

    /**
     * Get recent comments for dashboard
     */
    private function getRecentComments()
    {
        return Comment::with(['user', 'news'])
            ->latest()
            ->take(5)
            ->get();
    }

    /**
     * Get categories with article counts
     */
    private function getCategories()
    {
        return Category::withCount('news')
            ->orderBy('name')
            ->take(5)
            ->get();
    }

    /**
     * Get popular news articles
     */
    private function getPopularNews()
    {
        return News::published()
            ->with(['category'])
            ->orderBy('views_count', 'desc')
            ->take(10)
            ->get()
            ->map(function ($news) {
                $news->comments_count = $news->comments()->count();
                return $news;
            });
    }

    /**
     * Get engagement statistics
     */
    private function getEngagementStats()
    {
        $reactionsByType = Reaction::select('reaction_type')
            ->selectRaw('count(*) as count')
            ->groupBy('reaction_type')
            ->pluck('count', 'reaction_type')
            ->toArray();

        $topReactedNews = News::published()
            ->with(['category'])
            ->withCount('reactions')
            ->orderBy('reactions_count', 'desc')
            ->take(5)
            ->get();

        $topBookmarkedNews = News::published()
            ->with(['category'])
            ->withCount('bookmarks')
            ->orderBy('bookmarks_count', 'desc')
            ->take(5)
            ->get();

        $mostViewedThisWeek = News::published()
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->with(['category'])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return [
            'reactions_by_type' => $reactionsByType,
            'top_reacted_news' => $topReactedNews,
            'top_bookmarked_news' => $topBookmarkedNews,
            'most_viewed_this_week' => $mostViewedThisWeek,
        ];
    }

    /**
     * Get real-time dashboard data via API
     */
    public function getRealtimeData()
    {
        try {
            // Force fresh data by bypassing cache for real-time updates
            $stats = $this->getFreshDashboardStats();
            $engagementStats = $this->getFreshEngagementStats();

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'engagement' => $engagementStats,
                    'timestamp' => now()->toISOString(),
                    'last_updated' => now()->diffForHumans(),
                ]
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Dashboard realtime error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard data: ' . $e->getMessage(),
                'timestamp' => now()->toISOString(),
            ], 500);
        }
    }

    /**
     * Get fresh dashboard stats without caching
     */
    private function getFreshDashboardStats()
    {
        return [
            'total_news' => News::count(),
            'published_news' => News::published()->count(),
            'draft_news' => News::whereNull('published_at')->count(),
            'total_categories' => Category::count(),
            'total_users' => User::count(),
            'admin_users' => User::where('role', 'admin')->count(),
            'total_comments' => Comment::count(),
            'total_views' => News::sum('views_count'),
            'views_this_month' => News::published()
                ->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('views_count'),
            'total_reactions' => Reaction::count(),
            'total_bookmarks' => Bookmark::count(),
            'subscribers' => Subscriber::where('is_active', true)->count(),
            'verified_subscribers' => Subscriber::verified()->count(),
            'comments_today' => Comment::whereDate('created_at', today())->count(),
            'reactions_today' => Reaction::whereDate('created_at', today())->count(),
            'news_this_week' => News::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            // Additional engagement metrics
            'avg_views_per_article' => News::published()->count() > 0 ? round(News::sum('views_count') / News::published()->count(), 1) : 0,
            'most_viewed_today' => News::published()
                ->whereDate('created_at', today())
                ->orderBy('views_count', 'desc')
                ->value('views_count') ?? 0,
            'engagement_rate' => $this->calculateEngagementRate(),
        ];
    }

    /**
     * Get fresh engagement stats without caching
     */
    private function getFreshEngagementStats()
    {
        $reactionsByType = Reaction::select('reaction_type')
            ->selectRaw('count(*) as count')
            ->groupBy('reaction_type')
            ->pluck('count', 'reaction_type')
            ->toArray();

        // Get top reacted news
        $topReactedNews = News::published()
            ->with(['category'])
            ->withCount('reactions')
            ->orderBy('reactions_count', 'desc')
            ->take(5)
            ->get();

        // Get top bookmarked news
        $topBookmarkedNews = News::published()
            ->with(['category'])
            ->withCount('bookmarks')
            ->orderBy('bookmarks_count', 'desc')
            ->take(5)
            ->get();

        $mostViewedThisWeek = News::published()
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->with(['category'])
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        // Recent engagement activity
        $recentReactions = Reaction::with(['user', 'news'])
            ->latest()
            ->take(10)
            ->get();

        $recentBookmarks = Bookmark::with(['user', 'news'])
            ->latest()
            ->take(10)
            ->get();

        return [
            'reactions_by_type' => $reactionsByType,
            'top_reacted_news' => $topReactedNews,
            'top_bookmarked_news' => $topBookmarkedNews,
            'most_viewed_this_week' => $mostViewedThisWeek,
            'recent_reactions' => $recentReactions,
            'recent_bookmarks' => $recentBookmarks,
            'total_engagement_today' => Reaction::whereDate('created_at', today())->count() + Bookmark::whereDate('created_at', today())->count(),
        ];
    }

    /**
     * Calculate engagement rate
     */
    private function calculateEngagementRate()
    {
        $totalViews = News::sum('views_count');
        $totalEngagement = Reaction::count() + Bookmark::count() + Comment::count();

        if ($totalViews == 0) return 0;

        return round(($totalEngagement / $totalViews) * 100, 2);
    }

    /**
     * Get news statistics for charts
     */
    public function getNewsChartData(Request $request)
    {
        $period = $request->get('period', '30'); // days
        $endDate = now();
        $startDate = now()->subDays($period);

        $newsData = News::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $viewsData = News::selectRaw('DATE(created_at) as date, SUM(views_count) as views')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'news' => $newsData,
                'views' => $viewsData,
            ]
        ]);
    }

    /**
     * Export dashboard data
     */
    public function exportData()
    {
        $stats = $this->getDashboardStats();
        
        $csv = "Metric,Value\n";
        foreach ($stats as $key => $value) {
            $csv .= '"' . ucwords(str_replace('_', ' ', $key)) . '","' . $value . '"' . "\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="dashboard-stats-' . date('Y-m-d') . '.csv"');
    }
}
