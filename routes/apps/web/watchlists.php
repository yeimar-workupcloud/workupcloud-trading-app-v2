<?php

declare(strict_types=1);

use App\Http\Controllers\Web\Watchlists\IndexController;
use App\Http\Controllers\Web\Watchlists\ShowController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function (): void {
    // Route::get('watchlists', IndexController::class)->name('explore.watchlists.index');
    // Route::get('watchlists/create', CreateController::class)->name('explore.watchlists.create');
    // Route::get('watchlists/{watchlist}', ShowController::class)->name('explore.watchlists.show');
});
