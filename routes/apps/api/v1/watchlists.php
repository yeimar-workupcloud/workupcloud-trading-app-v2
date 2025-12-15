<?php

declare(strict_types=1);

use App\Domains\Watchlists\Http\Controllers\WatchlistController;
use App\Domains\Watchlists\Http\Controllers\WatchlistTickerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Watchlist Routes
|--------------------------------------------------------------------------
*/

// Watchlists
Route::apiResource('watchlists', WatchlistController::class);

// Watchlist Tickers (Nested)
Route::prefix('watchlists/{watchlist_id}/tickers')->name('watchlists.tickers.')->group(function () {
    Route::get('/', [WatchlistTickerController::class, 'index'])->name('index');
    Route::post('/', [WatchlistTickerController::class, 'store'])->name('store');
    Route::get('/{ticker}', [WatchlistTickerController::class, 'show'])->name('show');
    Route::delete('/{ticker}', [WatchlistTickerController::class, 'destroy'])->name('destroy');
});
