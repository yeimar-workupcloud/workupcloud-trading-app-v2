<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Resources;

use App\Domains\Tickers\Http\Resources\TickerResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class WatchlistTickerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'object' => 'watchlist_ticker',
            'watchlist_id' => $this->watchlist_id,
            'ticker_id' => $this->ticker_id,
            'symbol' => $this->symbol,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'ticker' => $this->when($this->ticker !== null, new TickerResource($this->ticker)),
            '_links' => [
                [
                    'rel' => 'self',
                    'href' => route('api.v1.watchlists.tickers.show', ['watchlist_id' => $this->watchlist_id, 'ticker' => $this->symbol]),
                    'method' => 'GET',
                ],
                [
                    'rel' => 'watchlist', // Test expects this too
                    'href' => route('api.v1.watchlists.show', ['watchlist' => $this->watchlist_id]),
                    'method' => 'GET',
                ],
                [
                    'rel' => 'ticker', // Test expects this too
                    'href' => route('api.v1.tickers.show', ['ticker' => $this->ticker_id]), // Assuming ticker route exists
                    'method' => 'GET',
                ],
                [
                    'rel' => 'delete',
                    'href' => route('api.v1.watchlists.tickers.destroy', ['watchlist_id' => $this->watchlist_id, 'ticker' => $this->symbol]),
                    'method' => 'DELETE',
                ],
            ],
        ];
    }
}
