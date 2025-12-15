<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage;

use App\Services\Integrations\AlphaVantage\Builders\StockBuilder;
use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

final readonly class AlphaVantageClient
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
     * Initiates the Builder for all Stock/Equity related queries.
     * This provides the elegant, fluent syntax, like AVSdk::stock('AAPL')->quote().
     *
     * @throws AlphaVantageApiException
     */
    public function stock(string $symbol): StockBuilder
    {
        if (empty($symbol)) {
            throw new AlphaVantageApiException('The stock symbol cannot be empty.');
        }

        return new StockBuilder($this->baseRequest, ($symbol));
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
        if (empty($this->apiKey) || $this->apiKey === 'YOUR_API_KEY') {
            throw new AlphaVantageApiException('The AlphaVantage API key is not configured or is invalid. Please set ALPHA_VANTAGE_API_KEY in your .env file.');
        }

        return Http::baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            ->withQueryParameters(['apikey' => $this->apiKey])
            ->acceptJson()
            ->throw(function ($response, $e) {
                throw AlphaVantageApiException::fromHttpStatus($response->status());
            });
    }
}
