<?php

declare(strict_types=1);

namespace App\Services\Integrations\Finnhub\Resources;

use App\Services\Integrations\Finnhub\Data\FinnhubCandlesData; // Add this use statement
use App\Services\Integrations\Finnhub\Data\FinnhubCompanyProfileData; // Add this use statement
use App\Services\Integrations\Finnhub\Data\FinnhubQuoteData; // Add this use statement

final class FinnhubStockResource
{
    public function __construct(
        private readonly \App\Services\Integrations\Finnhub\Builders\StockBuilder $builder,
        private readonly string $symbol
    ) {}

    /**
     * Get company profile 2
     */
    public function getCompanyProfile(): FinnhubCompanyProfileData
    {
        return $this->builder->getCompanyProfile($this->symbol);
    }

    /**
     * Get quote
     */
    public function getQuote(): FinnhubQuoteData
    {
        return $this->builder->getQuote($this->symbol);
    }

    /**
     * Get historical candles
     *
     * @param  string  $resolution  Interval resolution (e.g., 'D', '1', '5')
     * @param  \Illuminate\Support\Carbon  $from  Start date
     * @param  \Illuminate\Support\Carbon  $to  End date
     */
    public function getCandles(string $resolution, \Illuminate\Support\Carbon $from, \Illuminate\Support\Carbon $to): FinnhubCandlesData
    {
        return $this->builder->getCandles($this->symbol, $resolution, $from, $to);
    }
}
