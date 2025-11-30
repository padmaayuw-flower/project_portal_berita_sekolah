<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\Comment;
use Illuminate\Http\Request;

/**
 * CommentService handles all business logic related to comments.
 * 
 * This service provides methods for managing comments, including approval,
 * deletion, and statistics retrieval with caching.
 * 
 * @package App\Services
 */
class CommentService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * Create a new CommentService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     */
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Get paginated comments with optional status filters.
     *
     * This method retrieves comments with applied filters and pagination.
     * Comments are eager loaded with their associated user and news article.
     *
     * @param Request $request The HTTP request containing filter parameters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated comments
     */
    public function getCommentsWithFilters(Request $request)
    {
        $query = Comment::with(['user', 'news']);

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('content', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'LIKE', '%' . $searchTerm . '%');
                  })
                  ->orWhereHas('news', function ($newsQuery) use ($searchTerm) {
                      $newsQuery->where('title', 'LIKE', '%' . $searchTerm . '%');
                  });
            });
        }

        return $query->latest()->paginate(20);
    }

    /**
     * Get comment statistics.
     *
     * This method retrieves statistics about comments including total count,
     * pending count, and approved count. Results are cached for performance.
     *
     * @return array Comment statistics
     */
    public function getCommentStats()
    {
        return $this->cacheService->rememberDefault('comment_stats', function () {
            return [
                'total' => Comment::count(),
                'pending' => Comment::pending()->count(),
                'approved' => Comment::approved()->count(),
            ];
        });
    }

    /**
     * Approve a comment.
     *
     * This method approves a pending comment and clears the comment stats cache.
     *
     * @param Comment $comment The comment to approve
     * @return Comment The approved comment
     */
    public function approveComment(Comment $comment)
    {
        $comment->approve();
        
        // Clear comment stats cache
        $this->cacheService->forget('comment_stats');
        
        return $comment;
    }

    /**
     * Delete a comment.
     *
     * This method deletes a comment and clears the comment stats cache.
     *
     * @param Comment $comment The comment to delete
     * @return Comment The deleted comment
     */
    public function deleteComment(Comment $comment)
    {
        $comment->delete();

        // Clear comment stats cache
        $this->cacheService->forget('comment_stats');

        return $comment;
    }

    /**
     * Bulk delete comments.
     *
     * This method deletes multiple comments at once and clears the comment stats cache.
     *
     * @param array $commentIds Array of comment IDs to delete
     * @return int Number of comments deleted
     */
    public function bulkDeleteComments(array $commentIds)
    {
        $count = Comment::whereIn('id', $commentIds)->delete();

        // Clear comment stats cache
        $this->cacheService->forget('comment_stats');

        return $count;
    }
}