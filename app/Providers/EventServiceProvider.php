<?php

namespace App\Providers;

use App\Events\CommentCreated;
use App\Events\NewsPublished;
use App\Listeners\SendCommentNotification;
use App\Listeners\HandleNewsPublished;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        CommentCreated::class => [
            SendCommentNotification::class,
        ],
        NewsPublished::class => [
            HandleNewsPublished::class,
        ],
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
