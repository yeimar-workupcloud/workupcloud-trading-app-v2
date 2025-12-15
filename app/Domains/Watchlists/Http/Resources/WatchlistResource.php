<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class WatchlistResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'is_default' => $this->is_default,
            'tickers_count' => $this->resource instanceof \Illuminate\Database\Eloquent\Model
                ? $this->whenCounted('tickers')
                : $this->when($this->tickers_count !== null, $this->tickers_count),
            'user_id' => $this->user_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            '_links' => [
                'self' => ['href' => route('api.v1.watchlists.show', $this->id), 'method' => 'GET'],
                'update' => ['href' => route('api.v1.watchlists.update', $this->id), 'method' => 'PUT'],
                'delete' => ['href' => route('api.v1.watchlists.destroy', $this->id), 'method' => 'DELETE'],
            ],
        ];
    }
}
