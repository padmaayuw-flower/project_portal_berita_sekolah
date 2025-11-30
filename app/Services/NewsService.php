<?php

namespace App\Services;

use App\Events\NewsPublished;
use App\Exceptions\ServiceException;
use App\Models\News;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * NewsService handles all business logic related to news articles.
 * 
 * This service provides methods for creating, updating, retrieving, and managing
 * news articles, including image handling, caching, and soft deletes.
 * 
 * @package App\Services
 */
class NewsService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * @var ImageService The image service instance for image operations
     */
    protected $imageService;

    /**
     * Create a new NewsService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     * @param ImageService $imageService The image service for image operations
     */
    public function __construct(CacheService $cacheService, ImageService $imageService)
    {
        $this->cacheService = $cacheService;
        $this->imageService = $imageService;
    }

    /**
     * Get paginated news articles with optional filters.
     *
     * This method retrieves news articles with applied filters and pagination.
     * Results are cached for improved performance.
     *
     * @param Request $request The HTTP request containing filter parameters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated news articles
     */
    public function getNewsWithFilters(Request $request)
    {
        // Create a cache key based on filters
        $cacheKey = 'news_' . md5(serialize($request->only(['search', 'category', 'status', 'trashed', 'page'])));
        
        return $this->cacheService->rememberMedium($cacheKey, function () use ($request) {
            $query = News::with(['category', 'author']);

            // Search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('content', 'like', "%{$search}%");
                });
            }

            // Category filter
            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            // Status filter
            if ($request->filled('status')) {
                if ($request->status === 'published') {
                    $query->published();
                } elseif ($request->status === 'draft') {
                    $query->whereNull('published_at');
                }
            }

            // Include trashed if requested
            if ($request->filled('trashed') && $request->trashed === '1') {
                $query->onlyTrashed();
            }

            return $query->latest()->paginate(15);
        });
    }

    /**
     * Create a new news article.
     *
     * This method creates a new news article with the provided data.
     * If an image is provided, it will be processed and uploaded.
     * Cache is cleared after creation.
     *
     * @param Request $request The HTTP request containing news article data
     * @return News The created news article
     * @throws ServiceException If the news article cannot be created
     */
    public function createNews(Request $request)
    {
        try {
            $data = $request->except('image');
            $data['created_by'] = Auth::id();

            // Set default status and published_at if not provided
            if (!isset($data['status']) || empty($data['status'])) {
                $data['status'] = 'published';
            }
            if ((!isset($data['published_at']) || empty($data['published_at'])) && $data['status'] === 'published') {
                $data['published_at'] = now();
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                $data['featured_image'] = $this->imageService->uploadImage($request->file('image'), 'news');
            }

            $news = News::create($data);

            // Fire NewsPublished event if article is published upon creation
            if ($news->isPublished()) {
                event(new NewsPublished($news));
            }

            // Clear all news-related cache since database cache doesn't support tags well
            $this->cacheService->clear();

            return $news;
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to create news article: ' . $e->getMessage(),
                'NEWS_CREATE_FAILED'
            );
        }
    }

    /**
     * Update an existing news article.
     *
     * This method updates an existing news article with the provided data.
     * If a new image is provided, the old image is deleted and the new one is processed.
     * If image removal is requested, the old image is deleted.
     * Cache is cleared after update.
     *
     * @param News $news The news article to update
     * @param Request $request The HTTP request containing updated news article data
     * @return News The updated news article
     * @throws ServiceException If the news article cannot be updated
     */
    public function updateNews(News $news, Request $request)
    {
        try {
            \Log::info('UpdateNews called', [
                'news_id' => $news->id,
                'has_file' => $request->hasFile('image'),
                'file_info' => $request->hasFile('image') ? [
                    'name' => $request->file('image')->getClientOriginalName(),
                    'size' => $request->file('image')->getSize()
                ] : null,
                'remove_image' => $request->input('remove_image'),
                'all_files' => $request->allFiles()
            ]);

            $data = $request->except(['image', 'remove_image']);

            // Handle image removal
            if ($request->input('remove_image') == '1') {
                \Log::info('Removing image for news ID: ' . $news->id);
                $this->imageService->deleteImage($news->featured_image);
                $data['featured_image'] = null;
            }
            // Handle new image upload
            elseif ($request->hasFile('image')) {
                \Log::info('Uploading new image for news ID: ' . $news->id);
                // Delete old image if exists
                if ($news->featured_image) {
                    $this->imageService->deleteImage($news->featured_image);
                }
                // Upload new image
                $data['featured_image'] = $this->imageService->uploadImage($request->file('image'), 'news');
                \Log::info('New image path: ' . $data['featured_image']);
            } else {
                \Log::info('No image file detected for news ID: ' . $news->id);
            }

            // Handle publishing
            $wasPublishedBefore = $news->isPublished();
            if ($request->input('publish_now') == '1') {
                $data['published_at'] = now();
            } elseif (!$request->filled('published_at')) {
                // If no publish date is set and not publishing now, keep as draft
                $data['published_at'] = null;
            }

            $news->update($data);

            // Fire NewsPublished event if article was just published
            if (!$wasPublishedBefore && $news->isPublished()) {
                event(new NewsPublished($news));
            }

            // Clear all news-related cache since database cache doesn't support tags well
            $this->cacheService->clear();

            return $news;
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to update news article: ' . $e->getMessage(),
                'NEWS_UPDATE_FAILED'
            );
        }
    }

    /**
     * Delete a news article (soft delete).
     *
     * This method soft-deletes a news article.
     * Cache is cleared after deletion.
     *
     * @param News $news The news article to delete
     * @return News The deleted news article
     */
    public function deleteNews(News $news)
    {
        $news->delete();

        // Clear all news-related cache since database cache doesn't support tags well
        $this->cacheService->clear();

        return $news;
    }

    /**
     * Restore a trashed news article.
     *
     * This method restores a soft-deleted news article.
     * Cache is cleared after restoration.
     *
     * @param int $id The ID of the trashed news article
     * @return News The restored news article
     */
    public function restoreNews($id)
    {
        $news = News::onlyTrashed()->findOrFail($id);
        $news->restore();

        // Clear all news-related cache since database cache doesn't support tags well
        $this->cacheService->clear();

        return $news;
    }

    /**
     * Permanently delete a trashed news article.
     *
     * This method permanently deletes a soft-deleted news article.
     * Associated image is also deleted from storage.
     * Cache is cleared after deletion.
     *
     * @param int $id The ID of the trashed news article
     * @return News The deleted news article
     */
    public function forceDeleteNews($id)
    {
        $news = News::onlyTrashed()->findOrFail($id);
        
        // Delete image if exists
        $this->imageService->deleteImage($news->featured_image);

        $news->forceDelete();
        
        // Clear all news-related cache since database cache doesn't support tags well
        $this->cacheService->clear();
        
        return $news;
    }


    /**
     * Get all categories.
     *
     * This method retrieves all categories with long-term caching.
     *
     * @return \Illuminate\Database\Eloquent\Collection|Category[] All categories
     */
    public function getAllCategories()
    {
        return $this->cacheService->rememberLong('all_categories', function () {
            return Category::all();
        });
    }
}