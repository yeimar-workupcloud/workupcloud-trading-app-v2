<?php

declare(strict_types=1);

use App\Domains\News\Http\Controllers\NewsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| News Routes
|--------------------------------------------------------------------------
|
| Prefix: /api/v1/news
| Middleware: auth:sanctum
|
*/

Route::prefix('news')->group(function (): void {
    // List all news with pagination and filters
    Route::get('/', [NewsController::class, 'index']);

    // Store (sync) news for a specific ticker
    Route::post('/', [NewsController::class, 'store']);

    // General market news
    Route::get('general', [NewsController::class, 'general']);

    // News for specific ticker
    Route::get('ticker/{symbol}', [NewsController::class, 'ticker']);

    // News for multiple tickers
    Route::get('tickers', [NewsController::class, 'tickers']);

    // Get specific news article (must be last to avoid route conflicts)
    // Only match UUID format to avoid conflicts with other routes
    Route::get('{id}', [NewsController::class, 'show'])->where('id', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}');
});
