<?php

declare(strict_types=1);

use App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Job Routes
|--------------------------------------------------------------------------
*/

Route::prefix('system')->name('system.')->group(function (): void {
    // Job Progress
    Route::get('{id}', [QueueController::class, 'progress'])->name('show');
    Route::apiResource('jobs', QueueController::class)->only(['index', 'show']);

});
