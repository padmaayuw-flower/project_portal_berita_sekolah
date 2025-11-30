<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\ReadingHistory;
use App\Services\ThreadedCommentService;
use App\Services\UserEngagementService;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NewsController extends Controller
{
    protected $commentService;
    protected $engagementService;

    public function __construct(
        ThreadedCommentService $commentService,
        UserEngagementService $engagementService
    ) {
        $this->commentService = $commentService;
        $this->engagementService = $engagementService;
    }

    /**
     * Display homepage with hero section and featured news.
     */
    public function index()
    {
        // Get featured news for homepage with eager loading to prevent N+1
        $featuredNews = News::with(['category', 'author'])
            ->published()
            ->latest('published_at')
            ->take(6)
            ->get();
            
        return view('home', compact('featuredNews'));
    }

    /**
     * Display a listing of all news articles.
     */
    public function newsIndex(Request $request)
    {
        // Get category filter from request
        $categorySlug = $request->input('category');

        // Optimized query with eager loading and select only needed columns
        $newsQuery = News::with(['category:id,name,slug', 'author:id,name'])
            ->select('id', 'title', 'slug', 'excerpt', 'featured_image', 'category_id', 'created_by', 'published_at', 'views_count')
            ->published()
            ->latest();

        // Apply category filter if provided
        if ($categorySlug) {
            $newsQuery->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            });
        }

        $news = $newsQuery->paginate(10);

        // Cache categories count
        $categories = Category::withCount(['news' => function($query) {
                $query->published();
            }])
            ->select('id', 'name', 'slug')
            ->orderBy('name')
            ->get();

        return view('news.index', compact('news', 'categories', 'categorySlug'));
    }

    /**
     * Update the specified news article.
     */
    public function update(Request $request, News $news)
    {
        $imageService = app(ImageService::class);

        // Validate the request
        $validator = Validator::make($request->all(), [
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Handle image upload if provided
        if ($request->hasFile('image')) {
            try {
                // Replace old image with new one
                $imagePath = $imageService->replaceImage($news->featured_image, $request->file('image'), 'news');

                // Update the news article with new image path
                $news->featured_image = $imagePath;
                $news->save();
            } catch (\Exception $e) {
                return back()->withErrors(['image' => 'Failed to upload image: ' . $e->getMessage()])->withInput();
            }
        }

        return redirect()->back()->with('success', 'News article updated successfully!');
    }

    /**
     * Display the specified news article.
     */
    public function show(News $news)
    {
        // Check if news is published
        if (!$news->isPublished()) {
            abort(404);
        }

        // Increment view count with rate limiting to prevent spam
        $this->incrementViewCount($news);

        // Get comments
        $comments = $news->comments;

        // Get user engagement data if logged in
        $reactionCounts = [];
        $userReaction = null;

        if (Auth::check()) {
            $reactionCounts = $this->engagementService->getReactionCounts($news);
            $userReaction = $this->engagementService->hasUserReacted($news, Auth::id());
        }

        // Get related news from same category
        $relatedNews = News::with(['category', 'author'])
            ->published()
            ->where('category_id', $news->category_id)
            ->where('id', '!=', $news->id)
            ->latest()
            ->take(3)
            ->get();

        return view('news.show', compact(
            'news',
            'comments',
            'relatedNews',
            'reactionCounts',
            'userReaction'
        ));
    }


    /**
     * Get engagement data for a news article (API endpoint)
     * Used by JavaScript to preload user engagement state
     */
    public function getEngagementData(News $news)
    {
        $data = [
            'success' => true,
            'reaction_counts' => [],
            'user_reaction' => null,
            'views_count' => $news->views_count,
            'comments_count' => $news->comments()->count(),
        ];

        if (Auth::check()) {
            $userId = Auth::id();

            // Get reaction counts
            $data['reaction_counts'] = $this->engagementService->getReactionCounts($news);

            // Get user's reaction (if any)
            $userReaction = \App\Models\Reaction::where([
                'news_id' => $news->id,
                'user_id' => $userId
            ])->first();

            if ($userReaction) {
                $data['user_reaction'] = $userReaction;
            }

            // Get reading progress
            $readingHistory = \App\Models\ReadingHistory::where([
                'news_id' => $news->id,
                'user_id' => $userId
            ])->first();

            if ($readingHistory) {
                $data['reading_progress'] = $readingHistory->progress;
                $data['last_read_at'] = $readingHistory->last_read_at;
            }
        }

        return response()->json($data);
    }

    /**
     * Save reading progress for a news article
     */
    public function saveReadingProgress(Request $request, News $news)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'You must be logged in to track reading progress.'
            ], 401);
        }

        $request->validate([
            'progress' => 'required|integer|min:0|max:100',
        ]);

        try {
            $progress = $request->input('progress');
            
            // Only save progress if it's significantly different (>5% difference)
            $existingHistory = \App\Models\ReadingHistory::where([
                'news_id' => $news->id,
                'user_id' => Auth::id()
            ])->first();

            if ($existingHistory) {
                $progressDiff = abs($progress - $existingHistory->progress);
                if ($progressDiff < 5) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Progress already saved',
                        'progress' => $existingHistory->progress
                    ]);
                }
            }

            $this->engagementService->updateReadingHistory($news, Auth::id(), $progress);

            return response()->json([
                'success' => true,
                'message' => 'Reading progress saved',
                'progress' => $progress
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to save reading progress: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save reading progress'
            ], 500);
        }
    }

    /**
     * Get trending news for homepage widgets
     */
    public function getTrendingNews()
    {
        $trendingNews = News::with(['category', 'author'])
            ->published()
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $trendingNews->map(function ($news) {
                return [
                    'id' => $news->id,
                    'title' => $news->title,
                    'slug' => $news->slug,
                    'excerpt' => $news->excerpt,
                    'image_url' => $news->image_url,
                    'published_at' => $news->published_at->format('Y-m-d H:i:s'),
                    'views_count' => $news->views_count,
                    'category' => [
                        'name' => $news->category->name ?? null,
                        'slug' => $news->category->slug ?? null
                    ],
                    'author' => [
                        'name' => $news->author->name ?? null
                    ]
                ];
            })
        ]);
    }

    /**
     * Get popular news by category
     */
    public function getPopularByCategory(Category $category)
    {
        $popularNews = $category->publishedNews()
            ->with(['author'])
            ->orderBy('views_count', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $popularNews->map(function ($news) {
                return [
                    'id' => $news->id,
                    'title' => $news->title,
                    'slug' => $news->slug,
                    'excerpt' => $news->excerpt,
                    'image_url' => $news->image_url,
                    'published_at' => $news->published_at->format('Y-m-d H:i:s'),
                    'views_count' => $news->views_count,
                    'author' => [
                        'name' => $news->author->name ?? null
                    ]
                ];
            })
        ]);
    }

    /**
     * Get news statistics for admin dashboard
     */
    public function getNewsStats()
    {
        $stats = [
            'total_news' => News::count(),
            'published_news' => News::published()->count(),
            'draft_news' => News::whereNull('published_at')->count(),
            'total_views' => News::sum('views_count'),
            'total_comments' => \App\Models\Comment::count(),
            'trending_this_week' => News::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->orderBy('views_count', 'desc')
                ->take(5)
                ->get(['id', 'title', 'slug', 'views_count']),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Search news articles (API endpoint for autocomplete)
     */
    public function searchApi(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2|max:100',
            'limit' => 'integer|min:1|max:20'
        ]);

        $query = $request->input('q');
        $limit = $request->input('limit', 10);

        $results = News::published()
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%");
            })
            ->with(['category', 'author'])
            ->orderBy('views_count', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($news) {
                return [
                    'id' => $news->id,
                    'title' => $news->title,
                    'slug' => $news->slug,
                    'excerpt' => $news->excerpt,
                    'image_url' => $news->image_url,
                    'published_at' => $news->published_at->format('Y-m-d'),
                    'category' => [
                        'name' => $news->category->name ?? null,
                        'slug' => $news->category->slug ?? null
                    ],
                    'url' => route('news.show', $news->slug)
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $results,
            'query' => $query
        ]);
    }

    /**
     * Increment view count with rate limiting to prevent spam views
     */
    private function incrementViewCount(News $news)
    {
        $ip = request()->ip();
        $userAgent = request()->userAgent();
        $sessionId = session()->getId();

        // Create a unique identifier for this view
        $viewKey = "news_view_{$news->id}_{$ip}_{$sessionId}";

        // Check if this view was already counted in the last hour
        $cacheKey = "view_counted_{$viewKey}";
        if (!cache()->has($cacheKey)) {
            // Increment the view count
            $news->increment('views_count');

            // Mark this view as counted for the next hour
            cache()->put($cacheKey, true, now()->addHour());

            // Also update the dashboard cache
            cache()->forget('dashboard_stats');
        }
    }

}
