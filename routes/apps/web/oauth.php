<?php

declare(strict_types=1);

use App\Http\Controllers\Web\Oauth\CSchwab\CallbackController as SchwabCallbackController;
use App\Http\Controllers\Web\Oauth\CSchwab\DisconnectController as SchwabDisconnectController;
use App\Http\Controllers\Web\Oauth\CSchwab\RedirectController as SchwabRedirectController;
use Illuminate\Support\Facades\Route;

Route::prefix('oauth')->group(function (): void {
    Route::name('schwab.')->prefix('schwab')->group(function (): void {
        // This route initiates the OAuth flow and requires the user to be logged in.
        Route::get('/redirect', SchwabRedirectController::class)
            ->middleware(['auth', 'verified'])
            ->name('redirect');

        // This route handles the callback from the OAuth provider and should not have session auth middleware.
        Route::get('/callback', SchwabCallbackController::class)->name('callback');

        // This route disconnects the user's Schwab OAuth connection.
        Route::delete('/disconnect', SchwabDisconnectController::class)
            ->middleware(['auth', 'verified'])
            ->name('disconnect');
    });

});
