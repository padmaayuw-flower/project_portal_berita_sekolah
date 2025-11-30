<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Services\CommentService;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * Display a listing of comments.
     */
    public function index(Request $request)
    {
        $comments = $this->commentService->getCommentsWithFilters($request);
        $stats = $this->commentService->getCommentStats();

        return view('admin.comments.index', compact('comments', 'stats'));
    }

    /**
     * Approve a comment.
     */
    public function approve(Comment $comment)
    {
        $this->commentService->approveComment($comment);

        return redirect()
            ->back()
            ->with('success', 'Comment approved successfully!');
    }

    /**
     * Delete a comment.
     */
    public function destroy(Comment $comment)
    {
        $this->commentService->deleteComment($comment);

        return redirect()
            ->back()
            ->with('success', 'Comment deleted successfully!');
    }

    /**
     * Bulk delete comments.
     */
    public function bulkDelete(Request $request)
    {
        $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'required|integer|exists:comments,id'
        ]);

        $count = $this->commentService->bulkDeleteComments($request->comment_ids);

        return response()->json([
            'success' => true,
            'message' => "Successfully deleted {$count} comment(s)",
            'count' => $count
        ]);
    }
}
