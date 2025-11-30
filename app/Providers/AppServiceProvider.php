<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\News;
use App\Models\Comment;
use App\Observers\NewsObserver;
use App\Observers\CommentObserver;
use App\Exceptions\Handler as CustomExceptionHandler;
use Illuminate\Contracts\Debug\ExceptionHandler as LaravelExceptionHandler;

/**
 * AppServiceProvider registers application services and bindings.
 * 
 * This service provider handles application-wide service registrations
 * and bootstrap operations, including model observers and exception handling.
 * 
 * @package App\Providers
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        // Bind our custom exception handler
        $this->app->singleton(LaravelExceptionHandler::class, CustomExceptionHandler::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        News::observe(NewsObserver::class);
        Comment::observe(CommentObserver::class);
    }
}
