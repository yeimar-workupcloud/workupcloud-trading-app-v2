<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub;

use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/**
 * Central Client for interacting with the Finnhub API.
 * Handles API Key injection.
 */
final readonly class FinnhubClient
{
    private PendingRequest $baseRequest;

    public function __construct(
        private string $apiKey,
        private string $baseUrl,
        private int $timeout
    ) {
        $this->baseRequest = $this->buildRequest();
    }

    /**
     * Initiates the Builder for Stock-related queries.
     * Provides the fluent syntax: Finnhub::stock()->getQuote('AAPL').
     */
    public function stock(): StockBuilder
    {
        return new StockBuilder($this->baseRequest);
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

    /**
     * Builds the base HTTP request, adding the API Key as the 'token' parameter.
     */
    private function buildRequest(): PendingRequest
    {
        if (empty($this->apiKey) || $this->apiKey === 'YOUR_API_KEY') {
            throw new FinnhubApiException('The Finnhub API key is not configured or is invalid.');
        }

        return Http::baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            // Finnhub uses 'token' as the query parameter for authentication
            ->withQueryParameters(['token' => $this->apiKey])
            ->acceptJson()
            ->throw(function ($response, $e) {
                // Catch HTTP errors (4xx, 5xx) and throw our typed exception
                throw FinnhubApiException::fromHttpStatus($response->status());
            });
    }
}
