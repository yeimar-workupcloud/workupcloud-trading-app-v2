<?php

declare(strict_types=1);

use App\Domains\System\Queue\Http\Controllers\Api\v1\QueueController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| System Routes
|--------------------------------------------------------------------------
|
| Prefix: /api/v1/system
| Middleware: auth:sanctum
|
*/

Route::prefix('jobs')->group(function (): void {
    // Job Progress
    Route::get('{id}', [QueueController::class, 'progress'])->name('progress');
    Route::get('{id}/stream', [QueueController::class, 'streamBatch'])->name('stream');
});

Route::group(['prefix' => 'queue'], function () {
    // Job Batches
    Route::get('batches', [QueueController::class, 'batches'])->name('system.queue.batches.index');
    Route::get('batches/{id}', [QueueController::class, 'showBatch'])->name('system.queue.batches.show');
    Route::post('batches/{id}/retry', [QueueController::class, 'retryBatch'])->name('system.queue.batches.retry');
    Route::post('batches/{id}/cancel', [QueueController::class, 'cancelBatch'])->name('system.queue.batches.cancel');
    Route::get('batches/{id}/stream', [QueueController::class, 'streamBatch'])->name('system.queue.batches.stream');

    // Failed Jobs
    Route::get('failed-jobs', [QueueController::class, 'failedJobs'])->name('system.queue.failed-jobs.index');
    Route::get('failed-jobs/{id}', [QueueController::class, 'showFailedJob'])->name('system.queue.failed-jobs.show');
    Route::post('failed-jobs/{uuid}/retry', [QueueController::class, 'retryFailedJob'])->name('system.queue.failed-jobs.retry');
    Route::delete('failed-jobs/{id}', [QueueController::class, 'destroyFailedJob'])->name('system.queue.failed-jobs.destroy');

    // Maintenance
    Route::post('prune-batches', [QueueController::class, 'pruneBatches'])->name('system.queue.prune-batches');
});
