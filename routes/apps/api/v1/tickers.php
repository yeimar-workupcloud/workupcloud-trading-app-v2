<?php

declare(strict_types=1);

use App\Domains\Insights\Http\Controllers\InsightController;
use App\Domains\Tickers\Http\Controllers\TickerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Ticker Routes
|--------------------------------------------------------------------------
*/

Route::prefix('tickers')->name('tickers.')->group(function (): void {
    // Ticker CRUD
    Route::get('/', [TickerController::class, 'index'])->name('index');
    Route::post('/', [TickerController::class, 'store'])->name('store');
    Route::get('{ticker}', [TickerController::class, 'show'])->name('show');
    Route::match(['put', 'patch'], '{ticker}', [TickerController::class, 'update'])->name('update');
    Route::delete('{ticker}', [TickerController::class, 'destroy'])->name('destroy');

    // Ticker DataTransferObjects
    Route::get('{ticker}/quote', [TickerController::class, 'quote'])->name('quote');
    Route::get('{ticker}/history', [TickerController::class, 'history'])->name('history');

    // Ticker Insights
    Route::get('{ticker}/insights/{insight}', [InsightController::class, 'show'])->where('insight', '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}')->name('insights.show');
    Route::get('{ticker}/insights', [InsightController::class, 'ticker'])->name('insights.index');
    Route::post('{ticker}/insights', [InsightController::class, 'store'])->name('insights.generate');
});
