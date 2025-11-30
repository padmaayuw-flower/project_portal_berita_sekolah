<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\Comment;
use App\Models\News;
use Illuminate\Http\Request;

/**
 * ThreadedCommentService handles all business logic related to threaded comments.
 * 
 * This service provides methods for managing comments with threading support,
 * allowing nested replies to comments. It extends the basic comment functionality
 * with parent-child relationships between comments.
 * 
 * @package App\Services
 */
class ThreadedCommentService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * Create a new ThreadedCommentService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     */
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    // Removed getCommentsForNews method - now using direct relationship in controller

    /**
     * Create a new comment.
     *
     * This method creates a new comment for a news article.
     * Comments are automatically approved in the simplified system.
     *
     * @param Request $request The HTTP request containing comment data
     * @param News $news The news article the comment belongs to
     * @param int $userId The ID of the user creating the comment
     * @return Comment The created comment
     * @throws ServiceException If the comment cannot be created
     */
    public function createComment(Request $request, News $news, $userId)
    {
        try {
            $data = $request->only(['content']);
            $data['news_id'] = $news->id;
            $data['user_id'] = $userId;

            $comment = Comment::create($data);

            return $comment;
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to create comment: ' . $e->getMessage(),
                'COMMENT_CREATE_FAILED'
            );
        }
    }

    // Removed approval and filtering methods - simplified comment system
}