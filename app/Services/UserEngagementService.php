<?php

namespace App\Services;

use App\Exceptions\ServiceException;
use App\Models\News;
use App\Models\Reaction;
use App\Models\Bookmark;
use App\Models\ReadingHistory;
use Illuminate\Http\Request;

/**
 * UserEngagementService handles all business logic related to user engagement features.
 * 
 * This service provides methods for managing user reactions, bookmarks, and reading history
 * to enhance user interaction with news articles.
 * 
 * @package App\Services
 */
class UserEngagementService
{
    /**
     * @var CacheService The cache service instance for caching operations
     */
    protected $cacheService;

    /**
     * Create a new UserEngagementService instance.
     *
     * @param CacheService $cacheService The cache service for caching operations
     */
    public function __construct(CacheService $cacheService)
    {
        $this->cacheService = $cacheService;
    }

    /**
     * Add or remove a reaction to a news article.
     *
     * This method toggles a user's reaction to a news article.
     * If the user has already reacted with the same type, the reaction is removed.
     * Otherwise, a new reaction is created. Cache is cleared after the operation.
     *
     * @param News $news The news article to react to
     * @param int $userId The ID of the user reacting
     * @param string $reactionType The type of reaction
     * @return bool True if reaction was added, false if removed
     * @throws ServiceException If the reaction cannot be processed
     */
    public function addReaction(News $news, $userId, $reactionType)
    {
        try {
            // Check if user already reacted with this type
            $existingReaction = Reaction::where([
                'user_id' => $userId,
                'news_id' => $news->id,
                'reaction_type' => $reactionType
            ])->first();

            if ($existingReaction) {
                // Remove the reaction if it already exists
                $existingReaction->delete();
                
                // Clear reaction cache
                $this->cacheService->forget("news_{$news->id}_reactions");
                $this->cacheService->forget("user_{$userId}_reading_history_10");
                
                return false;
            }

            // Create the reaction
            Reaction::create([
                'user_id' => $userId,
                'news_id' => $news->id,
                'reaction_type' => $reactionType
            ]);
            
            // Clear reaction cache
            $this->cacheService->forget("news_{$news->id}_reactions");
            $this->cacheService->forget("user_{$userId}_reading_history_10");

            return true;
        } catch (\Exception $e) {
            throw new ServiceException(
                'Failed to process reaction: ' . $e->getMessage(),
                'REACTION_PROCESS_FAILED'
            );
        }
    }

    /**
     * Get reaction counts for a news article.
     *
     * This method retrieves the count of each reaction type for a news article.
     * Results are cached for improved performance.
     *
     * @param News $news The news article to get reactions for
     * @return array Reaction counts indexed by reaction type
     */
    public function getReactionCounts(News $news)
    {
        $cacheKey = "news_{$news->id}_reactions";
        
        return $this->cacheService->rememberDefault($cacheKey, function () use ($news) {
            return $news->reactions()
                ->select('reaction_type')
                ->selectRaw('count(*) as count')
                ->groupBy('reaction_type')
                ->pluck('count', 'reaction_type')
                ->toArray();
        });
    }

    /**
     * Check if user has reacted to a news article.
     *
     * This method checks if a user has reacted to a news article,
     * optionally with a specific reaction type.
     *
     * @param News $news The news article to check reactions for
     * @param int $userId The ID of the user to check
     * @param string|null $reactionType Optional specific reaction type to check
     * @return bool True if user has reacted, false otherwise
     */
    public function hasUserReacted(News $news, $userId, $reactionType = null)
    {
        $query = Reaction::where([
            'user_id' => $userId,
            'news_id' => $news->id
        ]);

        if ($reactionType) {
            $query->where('reaction_type', $reactionType);
        }

        return $query->exists();
    }

    /**
     * Toggle bookmark for a news article.
     *
     * This method toggles a user's bookmark for a news article.
     * If the article is already bookmarked, the bookmark is removed.
     * Otherwise, a new bookmark is created. Cache is cleared after the operation.
     *
     * @param News $news The news article to bookmark
     * @param int $userId The ID of the user bookmarking
     * @return bool True if bookmark was added, false if removed
     */
    public function toggleBookmark(News $news, $userId)
    {
        $bookmark = Bookmark::where([
            'user_id' => $userId,
            'news_id' => $news->id
        ])->first();

        if ($bookmark) {
            $bookmark->delete();
            
            // Clear bookmark cache
            $this->cacheService->forget("user_{$userId}_bookmarks_10");
            
            return false; // Removed bookmark
        }

        Bookmark::create([
            'user_id' => $userId,
            'news_id' => $news->id
        ]);
        
        // Clear bookmark cache
        $this->cacheService->forget("user_{$userId}_bookmarks_10");

        return true; // Added bookmark
    }

    /**
     * Check if user has bookmarked a news article.
     *
     * This method checks if a user has bookmarked a specific news article.
     *
     * @param News $news The news article to check
     * @param int $userId The ID of the user to check
     * @return bool True if article is bookmarked, false otherwise
     */
    public function isBookmarked(News $news, $userId)
    {
        return Bookmark::where([
            'user_id' => $userId,
            'news_id' => $news->id
        ])->exists();
    }

    /**
     * Update reading history for a news article.
     *
     * This method updates or creates a reading history record for a user
     * and a news article, tracking their reading progress and last read time.
     * Cache is cleared after the operation.
     *
     * @param News $news The news article being read
     * @param int $userId The ID of the user reading
     * @param int $progress The reading progress percentage (0-100)
     * @return ReadingHistory The updated or created reading history record
     */
    public function updateReadingHistory(News $news, $userId, $progress)
    {
        $readingHistory = ReadingHistory::updateOrCreate(
            [
                'user_id' => $userId,
                'news_id' => $news->id
            ],
            [
                'progress' => $progress,
                'last_read_at' => now()
            ]
        );
        
        // Clear reading history cache
        $this->cacheService->forget("user_{$userId}_reading_history_10");

        return $readingHistory;
    }

    /**
     * Get user's reading history.
     *
     * This method retrieves a user's recent reading history with associated
     * news articles. Results are cached for improved performance.
     *
     * @param int $userId The ID of the user
     * @param int $limit The maximum number of records to return
     * @return \Illuminate\Database\Eloquent\Collection|ReadingHistory[] Reading history records
     */
    public function getUserReadingHistory($userId, $limit = 10)
    {
        $cacheKey = "user_{$userId}_reading_history_{$limit}";
        
        return $this->cacheService->rememberMedium($cacheKey, function () use ($userId, $limit) {
            return ReadingHistory::where('user_id', $userId)
                ->with('news.category', 'news.author')
                ->orderBy('last_read_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }

    /**
     * Get user's bookmarks.
     *
     * This method retrieves a user's recent bookmarks with associated
     * news articles. Results are cached for improved performance.
     *
     * @param int $userId The ID of the user
     * @param int $limit The maximum number of records to return
     * @return \Illuminate\Database\Eloquent\Collection|Bookmark[] Bookmark records
     */
    public function getUserBookmarks($userId, $limit = 10)
    {
        $cacheKey = "user_{$userId}_bookmarks_{$limit}";
        
        return $this->cacheService->rememberMedium($cacheKey, function () use ($userId, $limit) {
            return Bookmark::where('user_id', $userId)
                ->with('news.category', 'news.author')
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();
        });
    }
}