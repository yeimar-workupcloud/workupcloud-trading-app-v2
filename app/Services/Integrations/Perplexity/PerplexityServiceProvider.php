<?php

declare(strict_types=1);

namespace App\Services\Integrations\Perplexity;

use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;

final class PerplexityServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // 1. Merge default config
        $this->mergeConfigFrom(
            app()->basePath('config/perplexity.php'),
            'perplexity'
        );

        // 2. Register the main client in the service container
        $this->app->singleton('perplexity.client', function (Application $application): PerplexityClient {
            $config = $application['config']['perplexity'];

            throw_if(empty($config['api_key']), InvalidArgumentException::class, 'Perplexity API key is missing. Please set PERPLEXITY_API_KEY in your .env file.');

            return new PerplexityClient(
                apiKey: $config['api_key'],
                baseUrl: $config['base_url'],
                timeout: $config['timeout']
            );
        });

        // 3. Bind the Facade accessor
        $this->app->alias('perplexity.client', PerplexityClient::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Publish the config file
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/perplexity.php' => $this->app->configPath('perplexity.php'),
            ], 'perplexity-config');
        }
    }
}
