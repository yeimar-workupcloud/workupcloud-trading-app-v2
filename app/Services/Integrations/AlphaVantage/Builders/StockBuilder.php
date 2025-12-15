<?php

declare(strict_types=1);

namespace App\Services\Integrations\AlphaVantage\Builders;

use App\Services\Integrations\AlphaVantage\Exceptions\AlphaVantageApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;

final readonly class StockBuilder
{
    public function __construct(
        private PendingRequest $request,
        private string $symbol
    ) {}

    /**
     * Retrieves the latest global quote (Global Quote).
     *
     * @throws AlphaVantageApiException
     * @throws ConnectionException
     */
    public function quote(): array
    {
        $response = $this->executeRequest([
            'function' => 'GLOBAL_QUOTE',
            'symbol' => $this->symbol,
        ]);

        $data = $response->json();

        // AlphaVantage API returns the result under the 'Global Quote' key
        return $data['Global Quote'] ?? [];
    }

    /**
     * Retrieves historical intraday data (defaults to 5 minutes).
     *
     * @param  string  $interval  1min, 5min, 15min, 30min, 60min
     *
     * @throws AlphaVantageApiException|ConnectionException
     */
    public function intraday(string $interval = '5min'): array
    {
        $response = $this->executeRequest([
            'function' => 'TIME_SERIES_INTRADAY',
            'symbol' => $this->symbol,
            'interval' => $interval,
        ]);

        return $response->json();
    }

    /**
     * Retrieves historical daily data.
     *
     * @param  string  $outputSize  full or compact
     *
     * @throws AlphaVantageApiException|ConnectionException
     */
    public function daily(string $outputSize = 'compact'): array
    {
        $response = $this->executeRequest([
            'function' => 'TIME_SERIES_DAILY',
            'symbol' => $this->symbol,
            'outputsize' => $outputSize,
        ]);

        return $response->json();
    }

    /**
     * Retrieves company overview information (description, sector, industry, etc.).
     *
     * @throws AlphaVantageApiException
     * @throws ConnectionException
     */
    public function overview(): array
    {
        $response = $this->executeRequest([
            'function' => 'OVERVIEW',
            'symbol' => $this->symbol,
        ]);

        $data = $response->json();

        // AlphaVantage API returns the result directly, not under a key
        return $data;
    }

    /**
     * @throws AlphaVantageApiException
     * @throws ConnectionException
     */
    private function executeRequest(array $params): Response
    {
        $response = $this->request->get('', $params);

        $data = $response->json();

        // Handle specific API errors (e.g., rate limits, invalid symbol)
        if (isset($data['Error Message'])) {
            throw AlphaVantageApiException::fromApiError($data['Error Message']);
        }

        // Handle rate limit messages
        if (isset($data['Note']) && str_contains($data['Note'], 'rate limit')) {
            throw AlphaVantageApiException::fromApiError('Rate limit exceeded. Please wait one minute before your next API call.');
        }

        return $response;
    }
}
