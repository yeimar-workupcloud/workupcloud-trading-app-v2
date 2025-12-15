<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab;

use App\Services\Integrations\CSchwab\Clients\SchwabAuthClient;
use App\Services\Integrations\CSchwab\Clients\SchwabMarketClient;
use Illuminate\Support\ServiceProvider;

final class CSchwabServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            app()->basePath('config/schwab.php'),
            'schwab'
        );

        $this->app->singleton(SchwabAuthClient::class);

        $this->app->singleton(SchwabMarketClient::class, function ($app) {
            return new SchwabMarketClient($app->make(SchwabAuthClient::class));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../../../config/schwab.php' => config_path('schwab.php'),
        ], 'schwab-config');
    }
}
