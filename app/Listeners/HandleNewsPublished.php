<?php

namespace App\Listeners;

use App\Events\NewsPublished;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class HandleNewsPublished implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(NewsPublished $event): void
    {
        $news = $event->news;

        // Log the event
        Log::info('New article published', [
            'news_id' => $news->id,
            'title' => $news->title,
            'author' => $news->author->name,
            'published_at' => $news->published_at,
        ]);

        // Store recent news in cache for quick access
        $this->updateRecentNewsCache($news);

        // Clear homepage cache to force refresh
        Cache::forget('homepage_featured_news');
        Cache::forget('homepage_stats');

        // You can add more actions here:
        // - Send push notifications
        // - Update search indexes
        // - Send emails to subscribers
        // - Update social media feeds
    }

    /**
     * Update the recent news cache
     */
    private function updateRecentNewsCache($news): void
    {
        $cacheKey = 'recent_published_news';
        $recentNews = Cache::get($cacheKey, collect());

        // Add new news to the beginning
        $recentNews->prepend([
            'id' => $news->id,
            'title' => $news->title,
            'slug' => $news->slug,
            'excerpt' => $news->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($news->content), 150),
            'category' => $news->category ? $news->category->name : null,
            'author' => $news->author->name,
            'published_at' => $news->published_at,
            'image_url' => $news->image_url,
            'url' => route('news.show', $news->slug),
            'published_timestamp' => $news->published_at->timestamp,
        ]);

        // Keep only the last 10 recent news
        $recentNews = $recentNews->take(10);

        // Cache for 24 hours
        Cache::put($cacheKey, $recentNews, now()->addDay());
    }
}