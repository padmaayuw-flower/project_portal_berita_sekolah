<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\UserEngagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    protected $engagementService;

    public function __construct(UserEngagementService $engagementService)
    {
        $this->engagementService = $engagementService;
    }

    /**
     * Store a new bookmark.
     */
    public function store(Request $request, News $news)
    {
        $added = $this->engagementService->toggleBookmark($news, Auth::id());

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $added ? 'Article bookmarked!' : 'Bookmark removed!'
            ]);
        }

        return redirect()
            ->back()
            ->with('success', $added ? 'Article bookmarked!' : 'Bookmark removed!');
    }
}
