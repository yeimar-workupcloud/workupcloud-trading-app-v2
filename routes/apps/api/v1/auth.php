<?php

declare(strict_types=1);

use App\Domains\Identity\Authentication\Http\Controllers\Api\v1\MeController;
use App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignInController;
use App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignOutController;
use App\Domains\Identity\Authentication\Http\Controllers\Api\v1\SignUpController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->name('auth.')->group(function () {
    // Public
    Route::post('sign-in', SignInController::class)->name('sign-in');
    Route::post('sign-up', SignUpController::class)->name('sign-up');

    // Protected
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('sign-out', SignOutController::class)->name('sign-out');
        Route::get('me', MeController::class)->name('me');
    });
});
