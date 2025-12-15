<?php

declare(strict_types=1);

use App\Http\Controllers\Web\Tickers\ShowController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function (): void {
    // Route::get('tickers/{symbol}', ShowController::class)->name('explore.tickers.show');
});
