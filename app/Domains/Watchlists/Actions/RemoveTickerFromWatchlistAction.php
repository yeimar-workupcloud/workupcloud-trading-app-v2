<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Actions;

use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Data\RemoveTickerFromWatchlistData;
use App\Domains\Watchlists\Data\RemoveTickerFromWatchlistResultData;

final class RemoveTickerFromWatchlistAction
{
    public function execute(RemoveTickerFromWatchlistData $data): RemoveTickerFromWatchlistResultData
    {
        $ticker = Ticker::findOrFail($data->ticker_id);

        $data->watchlist->watchTickers()->where('symbol', $ticker->symbol)->delete();

        return new RemoveTickerFromWatchlistResultData(
            success: true,
            removed_ticker_id: $data->ticker_id,
            watchlist_id: $data->watchlist->id
        );
    }
}
