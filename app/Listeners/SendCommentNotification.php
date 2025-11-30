<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use App\Mail\CommentNotification;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendCommentNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * The number of times the job may be attempted.
     */
    public int $tries = 3;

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
    public function handle(CommentCreated $event): void
    {
        $comment = $event->comment;

        // Only send notifications for approved comments
        if (!$comment->approved) {
            return;
        }

        // Send notification to article author (if not the commenter)
        if ($comment->news->author && $comment->news->author->id !== $comment->user_id) {
            Mail::to($comment->news->author->email)
                ->send(new CommentNotification($comment, $comment->news->author, 'author'));
        }

        // Send notifications to other commenters on the same article
        $otherCommenters = $comment->news->comments()
            ->where('approved', true)
            ->where('user_id', '!=', $comment->user_id)
            ->where('user_id', '!=', $comment->news->author->id ?? null)
            ->with('user')
            ->get()
            ->pluck('user')
            ->unique('id');

        foreach ($otherCommenters as $commenter) {
            Mail::to($commenter->email)
                ->send(new CommentNotification($comment, $commenter, 'commenter'));
        }

        // Send notification to admins
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Mail::to($admin->email)
                ->send(new CommentNotification($comment, $admin, 'admin'));
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(CommentCreated $event, \Throwable $exception): void
    {
        // Log the failure or send alert to admin
        Log::error('Failed to send comment notification', [
            'comment_id' => $event->comment->id,
            'error' => $exception->getMessage()
        ]);
    }
}
