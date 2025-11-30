<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NewsApiController extends Controller
{
    /**
     * Get recent published news for notifications
     */
    public function getRecentPublished(Request $request)
    {
        $since = $request->get('since', 0);

        // Get news published after the given timestamp
        $recentNews = News::with(['category', 'author'])
            ->published()
            ->where('published_at', '>', now()->createFromTimestamp($since / 1000))
            ->orderBy('published_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($news) {
                return [
                    'id' => $news->id,
                    'title' => $news->title,
                    'slug' => $news->slug,
                    'excerpt' => $news->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($news->content), 150),
                    'category' => $news->category ? $news->category->name : null,
                    'author' => $news->author->name,
                    'published_at' => $news->published_at->format('d M Y H:i'),
                    'image_url' => $news->image_url,
                    'url' => route('news.show', $news->slug),
                ];
            });

        return response()->json([
            'news' => $recentNews,
            'timestamp' => now()->timestamp * 1000,
        ]);
    }

    /**
     * Get latest news for homepage
     */
    public function getLatestNews(Request $request)
    {
        $limit = $request->get('limit', 6);

        $news = Cache::remember('api_latest_news_' . $limit, now()->addMinutes(5), function () use ($limit) {
            return News::with(['category', 'author'])
                ->published()
                ->latest('published_at')
                ->take($limit)
                ->get()
                ->map(function ($news) {
                    return [
                        'id' => $news->id,
                        'title' => $news->title,
                        'slug' => $news->slug,
                        'excerpt' => $news->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($news->content), 150),
                        'category' => $news->category ? $news->category->name : null,
                        'author' => $news->author->name,
                        'published_at' => $news->published_at->format('d M Y'),
                        'image_url' => $news->image_url,
                        'url' => route('news.show', $news->slug),
                        'views' => $news->views_count,
                    ];
                });
        });

        return response()->json([
            'news' => $news,
            'total' => $news->count(),
        ]);
    }
}