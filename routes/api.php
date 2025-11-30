<?php

use App\Http\Controllers\Api\NewsApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// News API routes
Route::prefix('news')->group(function () {
    Route::get('/recent-published', [NewsApiController::class, 'getRecentPublished']);
    Route::get('/latest', [NewsApiController::class, 'getLatestNews']);
    Route::post('/{news}/reading-progress', [NewsApiController::class, 'updateReadingProgress']);
});