<?php

namespace App\Observers;

use App\Models\News;
use Illuminate\Support\Facades\Cache;

class NewsObserver
{
    /**
     * Handle the News "created" event.
     */
    public function created(News $news): void
    {
        // Clear news-related caches
        Cache::forget('all_categories');
        // Use a pattern-based approach instead of tags since database cache doesn't support tagging
        $this->clearNewsCaches();
    }

    /**
     * Handle the News "updated" event.
     */
    public function updated(News $news): void
    {
        // Clear news-related caches
        Cache::forget("news_{$news->id}_comments");
        Cache::forget("news_{$news->id}_reactions");
        // Use a pattern-based approach instead of tags since database cache doesn't support tagging
        $this->clearNewsCaches();
    }

    /**
     * Handle the News "deleted" event.
     */
    public function deleted(News $news): void
    {
        // Clear news-related caches
        Cache::forget("news_{$news->id}_comments");
        Cache::forget("news_{$news->id}_reactions");
        // Use a pattern-based approach instead of tags since database cache doesn't support tagging
        $this->clearNewsCaches();
    }

    /**
     * Handle the News "restored" event.
     */
    public function restored(News $news): void
    {
        // Use a pattern-based approach instead of tags since database cache doesn't support tagging
        $this->clearNewsCaches();
    }

    /**
     * Handle the News "force deleted" event.
     */
    public function forceDeleted(News $news): void
    {
        // Clear news-related caches
        Cache::forget("news_{$news->id}_comments");
        Cache::forget("news_{$news->id}_reactions");
        // Use a pattern-based approach instead of tags since database cache doesn't support tagging
        $this->clearNewsCaches();
    }

    /**
     * Clear all news-related caches using pattern matching approach
     */
    private function clearNewsCaches(): void
    {
        // Clear common news cache keys
        Cache::forget('featured_news');
        Cache::forget('latest_news');
        Cache::forget('popular_news');
        Cache::forget('all_categories');
        
        // Note: For database cache, we can't easily clear all keys with a pattern
        // In production, consider switching to Redis cache which supports tagging
    }
}