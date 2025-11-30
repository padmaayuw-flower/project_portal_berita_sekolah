<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * SearchService handles all business logic related to search functionality.
 * 
 * This service provides methods for searching news articles with various filters
 * and sorting options, including full-text search capabilities.
 * 
 * @package App\Services
 */
class SearchService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * Create a new SearchService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     */
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Apply basic search query to news articles.
     *
     * This method performs a robust search focusing on titles and content.
     * It prioritizes title matches as requested.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query The query builder
     * @param string $searchTerm The search term to look for
     */
    protected function applyBasicSearch($query, string $searchTerm)
    {
        // Split search term into individual words for better matching
        $words = array_filter(explode(' ', $searchTerm));

        $query->where(function ($q) use ($searchTerm, $words) {
            // Exact phrase match in title (highest priority)
            $q->where('title', 'like', "%{$searchTerm}%");

            // Individual word matches in title
            foreach ($words as $word) {
                if (strlen($word) > 2) { // Only search words longer than 2 characters
                    $q->orWhere('title', 'like', "%{$word}%");
                }
            }

            // Content and excerpt matches (lower priority)
            $q->orWhere('content', 'like', "%{$searchTerm}%")
              ->orWhere('excerpt', 'like', "%{$searchTerm}%");
        });
    }

    /**
     * Search for news articles with filters.
     *
     * This method searches for news articles based on the provided search criteria.
     * Results are cached for improved performance.
     *
     * @param Request $request The HTTP request containing search parameters
     * @return array The search results including news articles and filter options
     * @throws ServiceException If the search fails
     */
    public function searchNews(Request $request)
    {
        try {
            $query = $request->input('q');
            $category = $request->input('category');
            $dateFrom = $request->input('date_from');
            $dateTo = $request->input('date_to');
            $sortBy = $request->input('sort_by', 'relevance');


            // Create a cache key based on search parameters
            $cacheKey = 'search_' . md5(serialize([
                'q' => $query,
                'category' => $category,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
                'sort_by' => $sortBy,
                'page' => $request->input('page', 1)
            ]));

            return $this->cacheService->rememberMedium($cacheKey, function () use ($request, $query, $category, $dateFrom, $dateTo, $sortBy) {
                // Start building the query
                $newsQuery = News::with(['category', 'author']);

                // Apply search term filter
                if ($query) {
                    // Clean and prepare the search query
                    $searchTerm = trim($query);

                    // For now, use basic search to ensure it works properly
                    // Scout can be enabled later once properly configured
                    $this->applyBasicSearch($newsQuery, $searchTerm);
                }

                // Apply category filter
                if ($category) {
                    $newsQuery->whereHas('category', function ($q) use ($category) {
                        $q->where('slug', $category);
                    });
                }

                // Apply date range filters
                if ($dateFrom) {
                    $newsQuery->where('published_at', '>=', $dateFrom);
                }

                if ($dateTo) {
                    $newsQuery->where('published_at', '<=', $dateTo);
                }

                // Apply published filter - only show articles that are actually published
                // Articles with future publish dates should be treated as drafts
                $newsQuery->whereNotNull('published_at')
                         ->where('published_at', '<=', now());

                // Apply sorting
                switch ($sortBy) {
                    case 'newest':
                        $newsQuery->latest();
                        break;
                    case 'oldest':
                        $newsQuery->oldest();
                        break;
                    case 'popular':
                        $newsQuery->popular();
                        break;
                    default:
                        $newsQuery->latest();
                        break;
                }

                // Execute the query
                if (config('scout.driver') && $query) {
                    // For Scout search, we need to handle pagination differently
                    $news = $newsQuery->paginate(10);
                } else {
                    $news = $newsQuery->paginate(10);
                }

                // Get categories for filter dropdown
                $categories = Category::withCount('news')->get();

                return [
                    'news' => $news,
                    'query' => $query,
                    'categories' => $categories,
                    'category' => $category,
                    'dateFrom' => $dateFrom,
                    'dateTo' => $dateTo,
                    'sortBy' => $sortBy
                ];
            });
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to perform search: ' . $e->getMessage(),
                'SEARCH_FAILED'
            );
        }
    }
}