<?php

declare(strict_types=1);

namespace App\Domains\News\Contracts;

/**
 * Interface for news sources
 * Each news source (Alpha Vantage, etc.) should implement this interface
 */
interface NewsSourceInterface
{
    /**
     * Get the name of the news source
     */
    public function getName(): string;

    /**
     * Check if this source is enabled
     */
    public function isEnabled(): bool;

    /**
     * Fetch general market news
     *
     * @param  int  $limit  Maximum number of articles to fetch
     * @return array<int, array<string, mixed>> Array of news articles
     */
    public function fetchGeneralNews(int $limit = 50): array;

    /**
     * Fetch news for a specific ticker
     *
     * @param  string  $symbol  Stock symbol
     * @param  int  $days  Number of days to look back
     * @return array<int, array<string, mixed>> Array of news articles
     */
    public function fetchTickerNews(string $symbol, int $days = 7): array;

    /**
     * Fetch news for multiple tickers
     *
     * @param  array<string>  $symbols  Array of stock symbols
     * @param  int  $days  Number of days to look back
     * @return array<int, array<string, mixed>> Array of news articles
     */
    public function fetchMultipleTickersNews(array $symbols, int $days = 7): array;
}
