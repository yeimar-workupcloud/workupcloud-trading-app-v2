<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Models;

use App\Domains\Tickers\Models\Ticker;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

final class WatchlistTicker extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'watchlist_tickers';

    protected $fillable = [
        'watchlist_id',
        'ticker_id',
        'symbol',
    ];

    protected $casts = [
        'watchlist_id' => 'string',
        'ticker_id' => 'string',
    ];

    public function watchlist(): BelongsTo
    {
        return $this->belongsTo(Watchlist::class);
    }

    public function ticker(): BelongsTo
    {
        return $this->belongsTo(Ticker::class, 'ticker_id', 'id');
    }
}
