<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'news_id',
        'user_id',
        'content',
        'approved',
    ];

    /**
     * Get the news article that owns the comment.
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }

    /**
     * Get the user who created the comment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Removed parent/child relationships for simplified comment system

    /**
     * Scope a query to only include approved comments.
     */
    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }

    /**
     * Scope a query to only include pending comments.
     */
    public function scopePending($query)
    {
        return $query->where('approved', false);
    }

    /**
     * Approve the comment.
     */
    public function approve()
    {
        $this->approved = true;
        $this->save();
    }

    /**
     * Get the author name (user or guest).
     */
    public function getAuthorNameAttribute(): string
    {
        if ($this->user) {
            return $this->user->name;
        }
        return $this->guest_name ?? 'Guest';
    }

    /**
     * Get the author email (user or guest).
     */
    public function getAuthorEmailAttribute(): ?string
    {
        if ($this->user) {
            return $this->user->email;
        }
        return $this->guest_email;
    }

    /**
     * Get the formatted created date.
     */
    public function getFormattedCreatedDateAttribute(): string
    {
        return $this->created_at->format('d F Y, H:i');
    }

    /**
     * Get the human readable created date.
     */
    public function getHumanCreatedDateAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }
}
