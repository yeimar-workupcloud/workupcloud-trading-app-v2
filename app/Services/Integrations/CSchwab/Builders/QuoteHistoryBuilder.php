<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\Builders;

use App\Services\Integrations\CSchwab\DTOs\QuoteResponse;
use App\Services\Integrations\CSchwab\DTOs\SchwabPriceHistoryData; // Add this use statement
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;

/**
 * Builder for Quotes and Price History endpoints.
 */
final readonly class QuoteHistoryBuilder
{
    public function __construct(
        private PendingRequest $request
    ) {}

    /**
     * Retrieves quotes for one or more symbols.
     * Maps to GET /quotes endpoint.
     *
     * @param  string|array  $symbols  Comma separated list of symbols.
     * @param  string  $fields  Comma separated root nodes (e.g., 'quote,fundamental'). Defaults to 'all'.
     * @param  bool  $indicative  Include indicative quotes for ETFs ($ABC.IV).
     *
     * @throws CSchwabApiException
     * @throws ConnectionException
     */
    public function getQuotes(string|array $symbols, string $fields = 'all', bool $indicative = false): QuoteResponse
    {
        if (is_array($symbols)) {
            $symbols = implode(',', $symbols);
        }

        $params = [
            'symbols' => mb_strtoupper($symbols),
            'fields' => $fields,
        ];

        if ($indicative) {
            $params['indicative'] = 'true';
        }

        $requestData = $this->executeRequest('/quotes', $params);

        return QuoteResponse::fromArray($requestData);
    }

    /**
     * Retrieves price history (candles) for a single symbol.
     * Maps to GET /pricehistory endpoint.
     * * NOTE: This API has many parameters (periodType, frequencyType, startDate, endDate).
     * We expose the main endpoint and expect users to pass the required params.
     * *
     * @param  string  $symbol  The stock symbol.
     * @param  array  $params  Query parameters (e.g., periodType, frequencyType, etc.)
     *
     * @throws CSchwabApiException
     * @throws ConnectionException
     */
    public function getPriceHistory(string $symbol, array $params): SchwabPriceHistoryData
    {
        $params['symbol'] = mb_strtoupper($symbol);

        // This endpoint requires a lot of specific parameters not defined here.
        // E.g., 'periodType', 'frequencyType', 'frequency', 'startDate', 'endDate'.
        // We ensure the symbol is set and pass the rest through.
        $responseData = $this->executeRequest('/pricehistory', $params);

        return SchwabPriceHistoryData::fromArray($responseData);
    }

    /**
     * Executes the GET request and handles API errors.
     *
     * @throws CSchwabApiException|ConnectionException
     */
    private function executeRequest(string $endpoint, array $params): array
    {
        $response = $this->request->get($endpoint, $params);
        $data = $response->json();

        // Check for HTTP errors (4xx, 5xx)
        if (! $response->successful()) {
            // Handle structured error responses
            if (isset($data['errors']) && is_array($data['errors']) && isset($data['errors'][0]['detail'])) {
                $errorDetail = $data['errors'][0]['detail'];
            } else {
                $errorDetail = $data['message'] ?? 'Unknown API error.';
            }

            throw CSchwabApiException::fromApiError($errorDetail);
        }

        // Note: The 'errors' key in successful responses (like invalidSymbols) is handled by QuoteResponse DTO
        return $data;
    }
}
