<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * CategoryService handles all business logic related to news categories.
 * 
 * This service provides methods for creating, updating, retrieving, and deleting
 * news categories, including validation to prevent deletion of categories with news.
 * 
 * @package App\Services
 */
class CategoryService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * Create a new CategoryService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     */
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Get all categories with their associated news counts.
     *
     * This method retrieves all categories along with the count of news articles
     * in each category. Results are cached for improved performance.
     *
     * @return \Illuminate\Database\Eloquent\Collection|Category[] All categories with news counts
     */
    public function getAllCategoriesWithNewsCount()
    {
        return $this->cacheService->rememberDefault('categories_with_news_count', function () {
            return Category::withCount('news')->get();
        });
    }

    /**
     * Get news articles by category.
     *
     * This method retrieves news articles for a specific category with pagination.
     *
     * @param Category $category The category to get news for
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated news articles
     */
    public function getNewsByCategory(Category $category)
    {
        return $category->news()
            ->with(['author', 'category'])
            ->published()
            ->latest()
            ->paginate(12);
    }

    /**
     * Create a new category.
     *
     * This method creates a new category with the provided data.
     * Cache is cleared after creation.
     *
     * @param Request $request The HTTP request containing category data
     * @return Category The created category
     * @throws ServiceException If the category cannot be created
     */
    public function createCategory(Request $request)
    {
        try {
            $category = Category::create($request->all());
            
            // Clear categories cache
            $this->cacheService->forget('categories_with_news_count');
            
            return $category;
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to create category: ' . $e->getMessage(),
                'CATEGORY_CREATE_FAILED'
            );
        }
    }

    /**
     * Update an existing category.
     *
     * This method updates an existing category with the provided data.
     * Cache is cleared after update.
     *
     * @param Category $category The category to update
     * @param Request $request The HTTP request containing updated category data
     * @return Category The updated category
     */
    public function updateCategory(Category $category, Request $request)
    {
        $category->update($request->all());
        
        // Clear categories cache
        $this->cacheService->forget('categories_with_news_count');
        
        return $category;
    }

    /**
     * Delete a category.
     *
     * This method deletes a category only if it has no associated news articles.
     * Cache is cleared after deletion.
     *
     * @param Category $category The category to delete
     * @return bool True if deletion was successful, false if category has news
     */
    public function deleteCategory(Category $category)
    {
        // Check if category has news
        if ($category->news()->count() > 0) {
            return false;
        }

        $category->delete();
        
        // Clear categories cache
        $this->cacheService->forget('categories_with_news_count');
        
        return true;
    }
}