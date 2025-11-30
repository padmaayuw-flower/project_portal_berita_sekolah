<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Laravel\Scout\Searchable;

class News extends Model
{
    use HasFactory, SoftDeletes, HasSlug, Searchable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'image_alt',
        'category_id',
        'created_by',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
        'is_featured',
        'is_breaking',
        'allow_comments',
        'published_at',
        'views_count',
        'likes_count',
        'shares_count',
        'comments_count',
        'reading_time',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'shares_count' => 'integer',
        'comments_count' => 'integer',
        'reading_time' => 'integer',
        'is_featured' => 'boolean',
        'is_breaking' => 'boolean',
        'allow_comments' => 'boolean',
    ];

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug')
            ->doNotGenerateSlugsOnUpdate();
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the indexable data array for the model.
     */
    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => strip_tags($this->content),
            'excerpt' => $this->excerpt,
        ];
    }

    /**
     * Get the category that owns the news article.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the user who created the news article.
     */
    public function author()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the image URL attribute.
     */
    public function getImageUrlAttribute()
    {
        $imageService = app(\App\Services\ImageService::class);
        return $imageService->getImageUrl($this->featured_image);
    }

    /**
     * Check if the news article has a valid image.
     */
    public function hasImage()
    {
        $imageService = app(\App\Services\ImageService::class);
        return $imageService->imageExists($this->featured_image);
    }

    /**
     * Get the image storage path.
     */
    public function getImagePath()
    {
        return $this->featured_image;
    }

    /**
     * Delete the associated image.
     */
    public function deleteImage()
    {
        $imageService = app(\App\Services\ImageService::class);
        return $imageService->deleteImage($this->featured_image);
    }

    /**
     * Get formatted date for display.
     */
    public function getFormattedDateAttribute()
    {
        return $this->published_at?->format('d M Y') ?? $this->created_at->format('d M Y');
    }

    /**
     * Scope a query to only include published news.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    /**
     * Scope a query to only include featured news.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Get all comments for this news article.
     */
    public function comments()
    {
        return $this->hasMany(Comment::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get reactions for this news article.
     */
    public function reactions()
    {
        return $this->hasMany(Reaction::class);
    }

    /**
     * Get bookmarks for this news article.
     */
    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    /**
     * Get reading history for this news article.
     */
    public function readingHistories()
    {
        return $this->hasMany(ReadingHistory::class);
    }

    /**
     * Scope a query to order by most recent.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    /**
     * Scope a query to order by most viewed.
     */
    public function scopePopular($query)
    {
        return $query->orderBy('views_count', 'desc');
    }

    /**
     * Increment the views count.
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Check if the news is published.
     */
    public function isPublished(): bool
    {
        return !is_null($this->published_at) && $this->published_at <= now();
    }

    /**
     * Get estimated reading time in minutes
     */
    public function getReadingTimeAttribute()
    {
        $words = str_word_count(strip_tags($this->content));
        $minutes = ceil($words / 200); // Average 200 words per minute
        return max(1, $minutes); // Minimum 1 minute
    }

    /**
     * Get reading time formatted string
     */
    public function getReadingTimeTextAttribute()
    {
        $time = $this->reading_time;
        return $time . ' min read';
    }

    /**
     * Get the formatted published date.
     */
    public function getFormattedPublishedDateAttribute(): string
    {
        return $this->published_at?->format('d F Y') ?? '';
    }

    /**
     * Get the human readable published date.
     */
    public function getHumanPublishedDateAttribute(): string
    {
        return $this->published_at?->diffForHumans() ?? '';
    }
}
