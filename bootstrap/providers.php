<?php

return [
    App\Providers\DatabaseMigrationServiceProvider::class,
    App\Providers\AppServiceProvider::class,
    App\Providers\FortifyServiceProvider::class,
    App\Domains\Shared\Providers\MixinsServiceProvider::class,
    App\Services\Integrations\Perplexity\PerplexityServiceProvider::class,
    App\Services\Integrations\CSchwab\CSchwabServiceProvider::class,
    App\Services\Integrations\AlphaVantage\AlphaVantageServiceProvider::class,
    App\Services\Integrations\Finnhub\FinnhubServiceProvider::class,
    App\Services\Integrations\Wikipedia\WikipediaServiceProvider::class,
    App\Providers\IntegrationsServiceProvider::class,
    App\Providers\PrismServiceProvider::class,
];
