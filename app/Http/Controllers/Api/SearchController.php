<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SearchController extends Controller
{
    /**
     * Handle autocomplete search requests
     */
    public function autocomplete(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        // Validate query length
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }
        
        // Cache results for better performance
        $cacheKey = 'search_autocomplete_' . md5($query);
        $results = Cache::remember($cacheKey, 300, function () use ($query) {
            return $this->performSearch($query);
        });
        
        return response()->json(['results' => $results]);
    }
    
    /**
     * Perform the actual search
     */
    private function performSearch(string $query): array
    {
        $results = [];
        $limit = 10; // Limit results for autocomplete
        
        // Search news articles
        $newsResults = News::with(['category', 'author'])
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('content', 'LIKE', "%{$query}%")
                  ->orWhere('excerpt', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get();
            
        foreach ($newsResults as $news) {
            $results[] = [
                'id' => $news->id,
                'title' => $news->title,
                'description' => $this->stripTagsAndLimit($news->excerpt ?? $news->content, 100),
                'url' => route('news.show', $news),
                'type' => 'news',
                'typeLabel' => 'Berita',
                'meta' => [
                    'date' => $news->formatted_date ?? $news->created_at->format('d M Y'),
                    'views' => number_format($news->views_count ?? 0),
                    'category' => $news->category->name ?? 'Uncategorized'
                ]
            ];
        }
        
        // Search categories
        if (count($results) < $limit) {
            $categoryResults = Category::where('name', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->limit($limit - count($results))
                ->get();
                
            foreach ($categoryResults as $category) {
                $results[] = [
                    'id' => $category->id,
                    'title' => $category->name,
                    'description' => $this->stripTagsAndLimit($category->description ?? '', 100),
                    'url' => route('categories.show', $category),
                    'type' => 'category',
                    'typeLabel' => 'Kategori',
                    'meta' => [
                        'count' => $category->news_count ?? $category->news()->count()
                    ]
                ];
            }
        }
        
        // Search authors (if needed)
        if (count($results) < $limit) {
            $authorResults = User::where('name', 'LIKE', "%{$query}%")
                ->whereHas('news', function ($q) {
                    $q->where('status', 'published');
                })
                ->withCount(['news' => function ($q) {
                    $q->where('status', 'published');
                }])
                ->limit($limit - count($results))
                ->get();
                
            foreach ($authorResults as $author) {
                $results[] = [
                    'id' => $author->id,
                    'title' => $author->name,
                    'description' => "Penulis {$author->news_count} artikel",
                    'url' => route('search') . '?author=' . $author->id,
                    'type' => 'author',
                    'typeLabel' => 'Penulis',
                    'meta' => [
                        'count' => $author->news_count
                    ]
                ];
            }
        }
        
        return $results;
    }
    
    /**
     * Strip HTML tags and limit text length
     */
    private function stripTagsAndLimit(string $text, int $limit): string
    {
        $text = strip_tags($text);
        $text = preg_replace('/\s+/', ' ', $text); // Normalize whitespace
        return strlen($text) > $limit ? substr($text, 0, $limit) . '...' : $text;
    }
    
    /**
     * Get trending search topics
     */
    public function trending(): JsonResponse
    {
        $trending = Cache::remember('trending_topics', 3600, function () {
            return [
                ['name' => 'Prestasi Siswa', 'count' => 15],
                ['name' => 'Kompetisi Teknologi', 'count' => 12],
                ['name' => 'Kerja Sama Industri', 'count' => 8],
                ['name' => 'Program Unggulan', 'count' => 10],
                ['name' => 'Lomba Robotik', 'count' => 6],
                ['name' => 'Beasiswa', 'count' => 9],
                ['name' => 'Magang', 'count' => 7],
                ['name' => 'Sertifikasi', 'count' => 5]
            ];
        });
        
        return response()->json(['trending' => $trending]);
    }
    
    /**
     * Record search query for analytics
     */
    public function record(Request $request): JsonResponse
    {
        $query = $request->get('q', '');
        
        if (strlen($query) >= 2) {
            // Store search query for analytics (optional)
            // You could implement this with a separate model or analytics service
        }
        
        return response()->json(['success' => true]);
    }
}
