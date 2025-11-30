<?php

namespace App\Observers;

use App\Models\Comment;
use Illuminate\Support\Facades\Cache;

class CommentObserver
{
    /**
     * Handle the Comment "created" event.
     */
    public function created(Comment $comment): void
    {
        // Clear comment-related caches
        Cache::forget("news_{$comment->news_id}_comments");
    }

    /**
     * Handle the Comment "updated" event.
     */
    public function updated(Comment $comment): void
    {
        // Clear comment-related caches
        Cache::forget("news_{$comment->news_id}_comments");
    }

    /**
     * Handle the Comment "deleted" event.
     */
    public function deleted(Comment $comment): void
    {
        // Clear comment-related caches
        Cache::forget("news_{$comment->news_id}_comments");
    }

    /**
     * Handle the Comment "restored" event.
     */
    public function restored(Comment $comment): void
    {
        // Clear comment-related caches
        Cache::forget("news_{$comment->news_id}_comments");
    }

    /**
     * Handle the Comment "force deleted" event.
     */
    public function forceDeleted(Comment $comment): void
    {
        // Clear comment-related caches
        Cache::forget("news_{$comment->news_id}_comments");
    }
}
