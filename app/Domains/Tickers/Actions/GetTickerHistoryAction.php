<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Tickers\Data\TickerPriceData; // Add this use statement
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Tickers\Models\TickerPrice;
use Illuminate\Support\Collection; // Add this use statement

class GetTickerHistoryAction
{
    public function execute(Ticker $ticker, int $days = 30): Collection
    {
        $from = now()->subDays($days);

        $tickerPrices = TickerPrice::where('ticker_id', $ticker->id)
            ->where('resolution', 'D')
            ->where('price_date', '>=', $from)
            ->orderBy('price_date', 'asc')
            ->get();

        return $tickerPrices->map(fn (TickerPrice $price) => TickerPriceData::fromModel($price));
    }
}
