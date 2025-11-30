<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    protected $newsService;

    public function __construct(NewsService $newsService)
    {
        $this->newsService = $newsService;
    }

    /**
     * Display a listing of news articles.
     */
    public function index(Request $request)
    {
        $news = $this->newsService->getNewsWithFilters($request);
        $categories = $this->newsService->getAllCategories();

        return view('admin.news.index', compact('news', 'categories'));
    }

    /**
     * Show the form for creating a new news article.
     */
    public function create()
    {
        $categories = $this->newsService->getAllCategories();
        return view('admin.news.create', compact('categories'));
    }

    /**
     * Store a newly created news article.
     */
    public function store(NewsRequest $request)
    {
        // Handle draft vs publish
        if ($request->input('save_draft') == '1') {
            // For draft, don't set published_at
            $request->merge(['published_at' => null, 'status' => 'draft']);
        }

        $this->newsService->createNews($request);

        $message = $request->input('save_draft') == '1'
            ? 'News article saved as draft successfully!'
            : 'News article created successfully!';

        return redirect()
            ->route('admin.news.index')
            ->with('success', $message);
    }

    /**
     * Display the specified news article.
     */
    public function show(News $news)
    {
        $news->load(['category', 'author', 'comments.user']);
        return view('admin.news.show', compact('news'));
    }

    /**
     * Show the form for editing the news article.
     */
    public function edit(News $news)
    {
        $categories = $this->newsService->getAllCategories();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    /**
     * Update the specified news article.
     */
    public function update(NewsRequest $request, News $news)
    {
        // Debug logging
        \Log::info('Admin NewsController update called', [
            'news_id' => $news->id,
            'has_file_image' => $request->hasFile('image'),
            'file_image' => $request->file('image'),
            'remove_image' => $request->input('remove_image'),
            'auto_save' => $request->input('auto_save'),
            'method' => $request->method(),
            'content_type' => $request->header('Content-Type'),
            'all_files' => $request->allFiles()
        ]);

        // Handle auto-save requests
        if ($request->input('auto_save') == '1') {
            $this->newsService->updateNews($news, $request);
            return response()->json(['success' => true, 'message' => 'Draft saved successfully']);
        }

        $this->newsService->updateNews($news, $request);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article updated successfully!');
    }

    /**
     * Remove the specified news article (soft delete).
     */
    public function destroy(News $news)
    {
        $this->newsService->deleteNews($news);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article moved to trash!');
    }

    /**
     * Restore a trashed news article.
     */
    public function restore($id)
    {
        $this->newsService->restoreNews($id);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article restored successfully!');
    }

    /**
     * Permanently delete a trashed news article.
     */
    public function forceDelete($id)
    {
        $this->newsService->forceDeleteNews($id);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article permanently deleted!');
    }
}
