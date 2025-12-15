<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub;

use Illuminate\Support\ServiceProvider;

final class FinnhubServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merge configuration
        $this->mergeConfigFrom(
            app()->basePath('config/finnhub.php'),
            'finnhub'
        );

        // Register the Client as a Singleton
        $this->app->singleton(FinnhubClient::class, function ($app) {
            $config = $app['config']['finnhub'];

            return new FinnhubClient(
                apiKey: (string) ($config['api_key'] ?? $config['key'] ?? ''),
                baseUrl: (string) ($config['base_url'] ?? 'https://finnhub.io/api/v1'),
                timeout: (int) ($config['timeout'] ?? 30)
            );
        });
    }

    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__.'/../../../config/finnhub.php' => config_path('finnhub.php'),
        ], 'finnhub-config');
    }
}
