<?php

declare(strict_types=1);

use App\Domains\Insights\Http\Controllers\InsightController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Insight Routes
|--------------------------------------------------------------------------
*/

Route::prefix('insights')->name('insights.')->group(function (): void {
    Route::get('/', [InsightController::class, 'index'])->name('index');
    Route::post('/', [InsightController::class, 'store'])->name('store');
    Route::get('{insight}', [InsightController::class, 'show'])->name('show');
    Route::put('{insight}', [InsightController::class, 'update'])->name('update');
    Route::delete('{insight}', [InsightController::class, 'destroy'])->name('destroy');
    Route::post('{symbol}/summary', [InsightController::class, 'summary'])->name('summary');
});
