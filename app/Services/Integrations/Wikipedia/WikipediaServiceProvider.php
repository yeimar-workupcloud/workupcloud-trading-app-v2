<?php

declare(strict_types=1);

namespace App\Services\Integrations\Wikipedia;

use Illuminate\Support\ServiceProvider;

final class WikipediaServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Merge configuration
        $this->mergeConfigFrom(
            app()->basePath('config/wikipedia.php'),
            'wikipedia'
        );

        // Register the Client as a Singleton
        $this->app->singleton(WikipediaClient::class, function ($app) {
            $config = $app['config']['wikipedia'];

            return new WikipediaClient(
                baseUrl: (string) $config['base_url'],
                timeout: (int) $config['timeout']
            );
        });
    }

    public function boot(): void
    {
        // Publish configuration
        $this->publishes([
            __DIR__.'/../../../config/wikipedia.php' => config_path('wikipedia.php'),
        ], 'wikipedia-config');
    }
}
