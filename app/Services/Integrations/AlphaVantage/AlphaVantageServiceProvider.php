<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage;

use Illuminate\Support\ServiceProvider;

final class AlphaVantageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merge the default configuration with the user's if it exists
        $this->mergeConfigFrom(
            app()->basePath('config/alphavantage.php'),
            'alphavantage'
        );

        // Register the Client as a Singleton so it is instantiated only once
        $this->app->singleton(AlphaVantageClient::class, function ($app) {

            return new AlphaVantageClient(
                apiKey: (string) config('alphavantage.key'),
                baseUrl: (string) config('alphavantage.base_url'),
                timeout: (int) config('alphavantage.timeout')
            );
        });
    }

    public function boot(): void
    {
        // Publish the configuration file so the user can modify it
        $this->publishes([
            __DIR__.'/../../../config/alphavantage.php' => config_path('alphavantage.php'),
        ], 'alphavantage-config');
    }
}
