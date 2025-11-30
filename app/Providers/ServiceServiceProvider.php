<?php

namespace App\Providers;

use App\Services\CacheService;
use App\Services\CategoryService;
use App\Services\CommentService;
use App\Services\ImageService;
use App\Services\NewsService;
use App\Services\ProfileService;
use App\Services\SearchService;
use App\Services\ThreadedCommentService;
use App\Services\UserEngagementService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

/**
 * ServiceServiceProvider registers application services.
 * 
 * This service provider handles the registration and binding of application services,
 * ensuring proper dependency injection and service container management.
 * 
 * @package App\Providers
 */
class ServiceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register(): void
    {
        // Register CacheService as a singleton
        $this->app->singleton(CacheService::class, function ($app) {
            return new CacheService();
        });

        // Register ImageService as a singleton
        $this->app->singleton(ImageService::class, function ($app) {
            return new ImageService();
        });

        // Register services with their dependencies
        $this->app->bind(NewsService::class, function ($app) {
            return new NewsService(
                $app->make(CacheService::class),
                $app->make(ImageService::class)
            );
        });

        $this->app->bind(CategoryService::class, function ($app) {
            return new CategoryService($app->make(CacheService::class));
        });

        $this->app->bind(CommentService::class, function ($app) {
            return new CommentService($app->make(CacheService::class));
        });

        $this->app->bind(ThreadedCommentService::class, function ($app) {
            return new ThreadedCommentService($app->make(CacheService::class));
        });

        $this->app->bind(UserService::class, function ($app) {
            return new UserService(
                $app->make(CacheService::class),
                $app->make(ImageService::class)
            );
        });

        $this->app->bind(UserEngagementService::class, function ($app) {
            return new UserEngagementService($app->make(CacheService::class));
        });

        $this->app->bind(SearchService::class, function ($app) {
            return new SearchService($app->make(CacheService::class));
        });

        $this->app->bind(ProfileService::class, function ($app) {
            return new ProfileService($app->make(CacheService::class));
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }
}