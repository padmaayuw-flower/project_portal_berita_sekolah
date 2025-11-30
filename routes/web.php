<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\ContactController;

// SEO Routes
Route::get('/robots.txt', function () {
    return response()->view('robots')->header('Content-Type', 'text/plain');
});

Route::get('/sitemap.xml', function () {
    // Generate sitemap dynamically or return static file
    if (file_exists(public_path('sitemap.xml'))) {
        return response()->file(public_path('sitemap.xml'), [
            'Content-Type' => 'text/xml; charset=UTF-8'
        ]);
    }
    
    // Generate basic sitemap if file doesn't exist
    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
    $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    $sitemap .= '<url><loc>' . url('/') . '</loc><lastmod>' . now()->format('Y-m-d') . '</lastmod><priority>1.0</priority></url>';
    $sitemap .= '</urlset>';
    
    return response($sitemap)->header('Content-Type', 'text/xml; charset=UTF-8');
});

// Public routes
Route::get('/', [NewsController::class, 'index'])->name('home')->middleware('cache.response:300'); // Cache for 5 minutes
Route::get('/news', [NewsController::class, 'newsIndex'])->name('news.index')->middleware('cache.response:300'); // Cache for 5 minutes
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show')->middleware('cache.response:600'); // Cache for 10 minutes
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show')->middleware('cache.response:300'); // Cache for 5 minutes
Route::get('/search', SearchController::class)->name('search.results')->middleware('cache.response:120'); // Cache for 2 minutes
// Alias for search route used in error views
Route::get('/search', SearchController::class)->name('search')->middleware('cache.response:120'); // Cache for 2 minutes
Route::get('/about', [PageController::class, 'about'])->name('pages.about')->middleware('cache.response:600'); // Cache for 10 minutes
Route::get('/contact', [PageController::class, 'contact'])->name('pages.contact')->middleware('cache.response:600'); // Cache for 10 minutes
// Contact form submission
Route::post('/contact', [ContactController::class, 'store'])->name('pages.contact.submit');

// Public API Routes (no authentication required)
Route::prefix('api')->middleware(['throttle:1000,1'])->group(function () {
    // User engagement API endpoints (public data)
    Route::get('/news/{news:slug}/engagement', [NewsController::class, 'getEngagementData'])->middleware('throttle:300,1');
    Route::get('/news/trending', [NewsController::class, 'getTrendingNews']);
    Route::get('/news/popular-by-category/{category}', [NewsController::class, 'getPopularByCategory']);
    Route::get('/news/stats', [NewsController::class, 'getNewsStats'])->middleware('throttle:60,1');
});

// Authenticated API Routes
Route::prefix('api')->middleware(['api', 'throttle:1000,1'])->group(function () {
    Route::get('/search/autocomplete', [App\Http\Controllers\Api\SearchController::class, 'autocomplete'])->middleware('throttle:60,1');
    Route::get('/search/trending', [App\Http\Controllers\Api\SearchController::class, 'trending']);
    Route::post('/search/record', [App\Http\Controllers\Api\SearchController::class, 'record'])->middleware('throttle:60,1');
});

// Newsletter subscription
Route::post('/subscribe', [SubscriberController::class, 'subscribe'])->name('subscribe')->middleware('throttle:10,1');
Route::get('/verify/{token}', [SubscriberController::class, 'verify'])->name('subscribe.verify');
Route::get('/unsubscribe/{email}', [SubscriberController::class, 'unsubscribe'])->name('subscribe.unsubscribe');

// Auth routes
require __DIR__.'/auth.php';

// Authenticated user routes
Route::middleware(['auth', 'throttle:60,1'])->group(function () {
    // Submit a comment on a news article
    Route::post('/news/{news}/comments', [CommentController::class, 'store'])->name('comments.store')->middleware('throttle:30,1');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy')->middleware('throttle:30,1');

    // User engagement routes
    Route::post('/news/{news:slug}/reactions', [App\Http\Controllers\ReactionController::class, 'store'])->name('reactions.store')->middleware('throttle:100,1');
    Route::post('/news/{news:slug}/bookmark', [App\Http\Controllers\BookmarkController::class, 'store'])->name('bookmarks.store')->middleware('throttle:100,1');
    Route::post('/news/{news:slug}/reading-progress', [NewsController::class, 'saveReadingProgress'])->name('reading.progress.save')->middleware('throttle:300,1');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'check.admin'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/realtime', [\App\Http\Controllers\Admin\DashboardController::class, 'getRealtimeData'])->name('dashboard.realtime');
    Route::get('/dashboard/chart-data', [\App\Http\Controllers\Admin\DashboardController::class, 'getNewsChartData'])->name('dashboard.chart');
    Route::get('/dashboard/export', [\App\Http\Controllers\Admin\DashboardController::class, 'exportData'])->name('dashboard.export');
    
    // News management
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);
    
    // Category management
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class)->except(['show']);
    
    // Comment management
    Route::get('/comments', [\App\Http\Controllers\Admin\CommentController::class, 'index'])->name('comments.index');
    Route::delete('/comments/{comment}', [\App\Http\Controllers\Admin\CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/comments/bulk-delete', [\App\Http\Controllers\Admin\CommentController::class, 'bulkDelete'])->name('comments.bulk-delete');
    
    // User management
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [\App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
    Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [\App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
});
