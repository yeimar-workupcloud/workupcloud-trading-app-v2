<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Tickers\Actions\CreateTickerAction;
use App\Domains\Tickers\Actions\UpdateTickerQuoteAction;
use App\Domains\Tickers\Data\CreateTickerData;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Data\AddTickerToWatchlistData;
use App\Domains\Watchlists\Data\AddTickerToWatchlistResultData;
use App\Domains\Watchlists\Models\WatchlistTicker;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

final class AddTickerToWatchlistAction
{
    public function __construct(
        private readonly CreateTickerAction $createTicker,
        private readonly UpdateTickerQuoteAction $updateQuote
    ) {}

    public function execute(AddTickerToWatchlistData $data): AddTickerToWatchlistResultData
    {
        $symbol = Str::upper($data->symbol);

        if ($data->watchlist->hasTicker($symbol)) {
            throw new UnprocessableEntityHttpException('Ticker is already in this watchlist');
        }

        // Check if ticker exists
        $ticker = Ticker::where('symbol', $symbol)->first();

        if (! $ticker) {
            // Create new ticker (CreateTickerAction triggers UpdateQuote)
            $ticker = $this->createTicker->execute(new CreateTickerData(
                symbol: $symbol,
                name: $data->name ?? $symbol,
                exchange: 'UNKNOWN'
            ));
        } else {
            // Ticker exists, sync if needed
            $needsSync = $ticker->sparkline_data === null
                || $ticker->last_updated === null
                || $ticker->last_updated->lt(now()->subHours(1));

            if ($needsSync) {
                // Async update (via Jobs inside Action)
                $this->updateQuote->execute($ticker, $data->user);
            }

            // Update name if provided
            if ($data->name && $ticker->name !== $data->name && ($ticker->name === $ticker->symbol || empty($ticker->name))) {
                $ticker->update(['name' => $data->name]);
            }
        }

        $watchlistTicker = WatchlistTicker::create([
            'watchlist_id' => $data->watchlist->id,
            'ticker_id' => $ticker->id,
            'symbol' => $symbol,
        ]);

        return AddTickerToWatchlistResultData::from($watchlistTicker);
    }
}
