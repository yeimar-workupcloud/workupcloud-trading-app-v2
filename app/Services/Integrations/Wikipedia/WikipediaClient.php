<?php

declare(strict_types=1);

namespace App\Services\Integrations\Wikipedia;

use App\Services\Integrations\Wikipedia\Builders\SearchBuilder;
use App\Services\Integrations\Wikipedia\Exceptions\WikipediaApiException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Central Client for interacting with the MediaWiki API (Wikipedia).
 */
final readonly class WikipediaClient
{
    private PendingRequest $baseRequest;

    public function __construct(
        private string $baseUrl,
        private int $timeout
    ) {
        $this->baseRequest = $this->buildRequest();
    }

    /**
     * Initiates the Builder for all search and content queries.
     * Provides a fluent syntax like: Wikipedia::search()->text('Artificial Intelligence');
     */
    public function search(): SearchBuilder
    {
        return new SearchBuilder($this->baseRequest);
    }

    /**
     * Pass-through to the Http facade's fake method for testing.
     */
    public function fake(array $responses = []): HttpFactory
    {
        if ($responses === []) {
            return Http::fake();
        }

        $fakedResponses = [];
        foreach ($responses as $endpoint => $response) {
            // Allow faking with full URL or just endpoint
            $url = str_starts_with((string) $endpoint, 'http') ? $endpoint : $this->baseUrl.'/'.$endpoint;
            $fakedResponses[$url] = $response;
        }

        return Http::fake($fakedResponses);
    }

    private function buildRequest(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            ->withHeaders([
                'User-Agent' => config('app.name', 'Laravel').'/'.config('app.version', '1.0').' (https://github.com/your-org/your-app)',
            ])
            ->withQueryParameters([
                // Default parameters to get clean JSON and handle CORS
                'action' => 'query',
                'format' => 'json',
                'formatversion' => 2,
            ])
            ->acceptJson()
            ->throw(function ($response, $e) {
                // Catch HTTP errors (4xx, 5xx) and throw our typed exception
                throw WikipediaApiException::fromHttpStatus($response->status());
            });
    }
}
