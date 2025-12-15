<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class TickerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'object' => 'ticker',
            'symbol' => $this->symbol,
            'name' => $this->name,
            'exchange' => $this->exchange,
            'current_price' => $this->current_price,
            'change_percent' => $this->change_percent,
            'description' => $this->description,
            'sector' => $this->sector,
            'industry' => $this->industry,
            'ceo' => $this->ceo,
            'website' => $this->website,
            'headquarters' => $this->headquarters,
            'employees' => $this->employees,
            'founded' => $this->founded,
            'logo' => $this->logo,
            'market' => $this->market,
            'currency' => $this->currency,
            'is_active' => $this->is_active,
            'close_price' => $this->close_price,
            'open_price' => $this->open_price,
            'net_change' => $this->net_change,
            'mark_price' => $this->mark_price,
            'bid_price' => $this->bid_price,
            'ask_price' => $this->ask_price,
            'volume' => $this->volume,
            'day_low' => $this->day_low,
            'day_high' => $this->day_high,
            'week52_high' => $this->week52_high,
            'week52_low' => $this->week52_low,
            'post_market_change' => $this->post_market_change,
            'post_market_change_percent' => $this->post_market_change_percent,
            'cusip' => $this->cusip,
            'is_hard_to_borrow' => $this->is_hard_to_borrow,
            'is_shortable' => $this->is_shortable,
            'is_tradable' => $this->is_tradable,
            'market_cap' => $this->market_cap,
            'pe_ratio' => $this->pe_ratio,
            'dividend_yield' => $this->dividend_yield,
            'beta' => $this->beta,
            'sparkline_data' => $this->sparkline_data,
            'security_status' => $this->security_status,
            'last_updated' => $this->last_updated,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            '_links' => [
                ['rel' => 'self', 'href' => route('api.v1.tickers.show', $this->id), 'method' => 'GET'],
                ['rel' => 'update', 'href' => route('api.v1.tickers.update', $this->id), 'method' => 'PUT'],
                ['rel' => 'delete', 'href' => route('api.v1.tickers.destroy', $this->id), 'method' => 'DELETE'],
                ['rel' => 'list', 'href' => route('api.v1.tickers.index'), 'method' => 'GET'],
            ],
        ];
    }
}
