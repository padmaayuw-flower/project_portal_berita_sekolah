<?php

namespace App\Http\Controllers;

use App\Events\CommentCreated;
use App\Models\News;
use App\Models\Comment;
use App\Services\ThreadedCommentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(ThreadedCommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * Store a new comment.
     */
    public function store(Request $request, News $news)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
        ]);

        $comment = $this->commentService->createComment($request, $news, Auth::id());

        // Dispatch event for email notifications
        if ($comment) {
            event(new CommentCreated($comment));
        }

        return redirect()
            ->route('news.show', $news)
            ->with('success', 'Your comment has been posted successfully.');
    }

    /**
     * Delete a comment (only by the comment owner).
     */
    public function destroy(Comment $comment)
    {
        // Check if user owns this comment
        if (Auth::id() !== $comment->user_id) {
            return redirect()->back()->with('error', 'You can only delete your own comments.');
        }

        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted successfully.');
    }
}
