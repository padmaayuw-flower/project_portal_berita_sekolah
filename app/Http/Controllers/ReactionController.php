<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\UserEngagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReactionController extends Controller
{
    protected $engagementService;

    public function __construct(UserEngagementService $engagementService)
    {
        $this->engagementService = $engagementService;
    }

    /**
     * Store a new reaction.
     */
    public function store(Request $request, News $news)
    {
        $request->validate([
            'reaction_type' => 'required|string|in:like,love,laugh,surprise,sad,angry',
        ]);

        $added = $this->engagementService->addReaction($news, Auth::id(), $request->reaction_type);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'message' => $added ? 'Reaction added!' : 'Reaction removed!',
                'counts' => $this->engagementService->getReactionCounts($news)
            ]);
        }

        return redirect()
            ->back()
            ->with('success', $added ? 'Reaction added!' : 'Reaction removed!');
    }
}
