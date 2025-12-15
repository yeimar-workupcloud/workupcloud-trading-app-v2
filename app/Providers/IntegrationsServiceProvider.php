<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class IntegrationsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Alpha Vantage Integration
        $this->app->singleton('alpha_vantage', function () {
            return new \App\Services\Integrations\AlphaVantage\AlphaVantage(
                config('services.alpha_vantage.key')
            );
        });

        // Finnhub Client Binding
        $this->app->singleton(\App\Services\Integrations\Finnhub\FinnhubClient::class, function () {
            return new \App\Services\Integrations\Finnhub\FinnhubClient(
                (string)config('services.finnhub.api_key'),
                config('services.finnhub.base_url', 'https://finnhub.io/api/v1'),
                (int)config('services.finnhub.timeout', 30)
            );
        });

        // Finnhub Integration
        $this->app->singleton('finnhub', function ($app) {
            return new \App\Services\Integrations\Finnhub\Finnhub(
                $app->make(\App\Services\Integrations\Finnhub\FinnhubClient::class)
            );
        });

        // Wikipedia Integration
        $this->app->singleton('wikipedia', function () {
            return new \App\Services\Integrations\Wikipedia\Wikipedia;
        });
    }

    public function boot(): void
    {
    }
}
