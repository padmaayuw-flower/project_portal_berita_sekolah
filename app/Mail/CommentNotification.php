<?php

namespace App\Mail;

use App\Models\Comment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CommentNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public Comment $comment;
    public User $recipient;
    public string $notificationType;

    /**
     * Create a new message instance.
     */
    public function __construct(Comment $comment, User $recipient, string $notificationType)
    {
        $this->comment = $comment;
        $this->recipient = $recipient;
        $this->notificationType = $notificationType;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->getSubject();

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.comment-notification',
            with: [
                'comment' => $this->comment,
                'recipient' => $this->recipient,
                'notificationType' => $this->notificationType,
                'article' => $this->comment->news,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Get the subject based on notification type.
     */
    private function getSubject(): string
    {
        return match ($this->notificationType) {
            'author' => "Komentar Baru pada Artikel Anda: {$this->comment->news->title}",
            'commenter' => "Komentar Baru di Artikel yang Anda Komentari",
            'admin' => "Komentar Baru Menunggu Moderasi - {$this->comment->news->title}",
            default => 'Notifikasi Komentar Baru',
        };
    }
}
