<?php

namespace App\Providers;

use App\Services\Integrations\Prism\Providers\Perplexity\Perplexity;
use Illuminate\Support\ServiceProvider;
use Prism\Prism\PrismManager;

class PrismServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->resolving(PrismManager::class, function (PrismManager $prism) {
            $prism->extend('perplexity', function ($app, $config) {
                return new Perplexity(
                    apiKey: $config['api_key'] ?? '',
                    url: $config['url'] ?? 'https://api.perplexity.ai',
                );
            });
        });
    }

    public function boot(): void
    {
    }
}
