<?php

declare(strict_types=1);

use App\Domains\System\Settings\Http\Controllers\Web\PasswordController;
use App\Domains\System\Settings\Http\Controllers\Web\ProfileController;
use App\Domains\System\Settings\Http\Controllers\Web\TwoFactorAuthenticationController;
use App\Http\Controllers\Web\Settings\OAuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function (): void {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('settings/password', [PasswordController::class, 'edit'])->name('password.edit');

    Route::put('settings/password', [PasswordController::class, 'update'])
        ->middleware('throttle:6,1')
        ->name('password.update');

    Route::get('settings/appearance', fn () => Inertia::render('settings/Appearance'))->name('appearance.edit');

    Route::get('settings/two-factor', [TwoFactorAuthenticationController::class, 'show'])
        ->name('two-factor.show');

    Route::get('settings/oauth', [OAuthController::class, 'index'])
        ->name('oauth.index');
});
