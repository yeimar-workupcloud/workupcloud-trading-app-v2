<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => to_route('dashboard'))->name('home');

require __DIR__.'/apps/web/dashboard.php';
// require __DIR__ . '/apps/web/tickers.php';
// require __DIR__ . '/apps/web/agents.php';
// require __DIR__ . '/apps/web/watchlists.php';
require __DIR__.'/apps/web/settings.php';
// require __DIR__ . '/apps/web/auth.php';
// require __DIR__ . '/apps/web/oauth.php';
