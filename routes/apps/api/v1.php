<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| V1 API Routes
|--------------------------------------------------------------------------
|
| Modern, RESTful API.
| Aggregates all modular route files.
|
*/

// Auth Routes (Public & Protected)
require __DIR__.'/v1/auth.php';

// Protected Resource Routes
Route::middleware('auth:sanctum')
    ->group(function () {
        require __DIR__.'/v1/tickers.php';
        require __DIR__.'/v1/watchlists.php';
        require __DIR__.'/v1/alerts.php';
        require __DIR__.'/v1/insights.php';
        require __DIR__.'/v1/news.php';
        require __DIR__.'/v1/copilot.php';
        require __DIR__.'/v1/jobs.php';
        require __DIR__.'/v1/system.php';
    });
