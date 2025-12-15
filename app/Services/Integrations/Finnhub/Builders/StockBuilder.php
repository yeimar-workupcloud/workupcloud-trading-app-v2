<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Builders;

use App\Domains\News\Data\NewsData; // Add this use statement
use App\Services\Integrations\Finnhub\Data\FinnhubCandlesData;
use App\Services\Integrations\Finnhub\Data\FinnhubCompanyProfileData;
use App\Services\Integrations\Finnhub\Data\FinnhubQuoteData;
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection; // Add this use statement

/**
 * Builder for specific Stock queries.
 * Handles quotes, historical data (candles), and news.
 */
final class StockBuilder
{
    public const RESOLUTION_1_MINUTE = '1';

    public const RESOLUTION_5_MINUTES = '5';

    public const RESOLUTION_30_MINUTES = '30';

    public const RESOLUTION_DAILY = 'D';

    public const RESOLUTION_WEEKLY = 'W';

    public const RESOLUTION_MONTHLY = 'M';

    public function __construct(
        private readonly PendingRequest $request
    ) {}

    /**
     * Retrieves the real-time (or latest close) quote for a symbol.
     */
    public function getQuote(string $symbol): FinnhubQuoteData
    {
        $data = $this->executeRequest('/quote', ['symbol' => mb_strtoupper($symbol)]);

        // Enforce expected structure or return empty if essential key missing
        if (! isset($data['c'])) {
            throw new FinnhubApiException('Quote data is incomplete or missing.');
        }

        return FinnhubQuoteData::fromArray($data);
    }

    /**
     * Retrieves historical candlestick data.
     *
     * @param  string  $symbol  Stock symbol.
     * @param  string  $resolution  Interval resolution (e.g., 'D', '1', '5').
     * @param  Carbon  $from  Start date.
     * @param  Carbon  $to  End date.
     */
    public function getCandles(
        string $symbol,
        string $resolution,
        Carbon $from,
        Carbon $to
    ): FinnhubCandlesData {
        $params = [
            'symbol' => mb_strtoupper($symbol),
            'resolution' => $resolution,
            // Convert dates to UNIX timestamps
            'from' => $from->getTimestamp(),
            'to' => $to->getTimestamp(),
        ];

        $data = $this->executeRequest('/stock/candle', $params);

        // The API returns 'ok' or 'no_data'. If 'no_data', return an empty DTO.
        if (($data['s'] ?? '') === 'no_data') {
            return new FinnhubCandlesData(status: 'no_data', candles: new Collection);
        }

        return FinnhubCandlesData::fromArray($data);
    }

    /**
     * Retrieves company news between two dates.
     *
     * @param  string  $symbol  Company symbol.
     * @param  Carbon  $from  Start date (YYYY-MM-DD).
     * @param  Carbon  $to  End date (YYYY-MM-DD).
     *
     * @throws FinnhubApiException
     */
    public function getCompanyNews(string $symbol, Carbon $from, Carbon $to): Collection
    {
        $params = [
            'symbol' => mb_strtoupper($symbol),
            // Format dates to YYYY-MM-DD
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ];

        $newsArray = $this->executeRequest('/company-news', $params);

        return (new Collection($newsArray))->map(fn (array $newsItem) => NewsData::fromArray($newsItem));
    }

    /**
     * Retrieves general market news by category.
     *
     * @param  string  $category  News category (e.g., 'general', 'forex', 'crypto', 'merger').
     *
     * @throws FinnhubApiException
     */
    public function getGeneralNews(string $category = 'general'): Collection
    {
        $params = [
            'category' => $category,
        ];

        $newsArray = $this->executeRequest('/news', $params);

        return (new Collection($newsArray))->map(fn (array $newsItem) => NewsData::fromArray($newsItem));
    }

    /**
     * Retrieves company profile information.
     *
     * @param  string  $symbol  Stock symbol.
     *
     * @throws FinnhubApiException
     */
    public function getCompanyProfile(string $symbol): FinnhubCompanyProfileData
    {
        $params = [
            'symbol' => mb_strtoupper($symbol),
        ];

        $data = $this->executeRequest('/stock/profile2', $params);

        if (empty($data)) {
            throw new FinnhubApiException('Company profile data is empty.');
        }

        return FinnhubCompanyProfileData::fromArray($data);
    }

    /**
     * Executes the GET request and handles general errors.
     */
    private function executeRequest(string $endpoint, array $params): array
    {
        $response = $this->request->get($endpoint, $params);

        $data = $response->json();

        // Handle API errors, including rate limits
        if (isset($data['error'])) {
            throw FinnhubApiException::fromApiError($data['error']);
        }

        return $data;
    }
}
