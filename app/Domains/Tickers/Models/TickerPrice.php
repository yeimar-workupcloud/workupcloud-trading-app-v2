<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Models;

use Database\Factories\TickerPriceFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class TickerPrice extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'ticker_prices';

    protected $fillable = [
        'ticker_id',
        'symbol',
        'price_date',
        'open',
        'high',
        'low',
        'close',
        'volume',
        'resolution',
    ];

    protected $casts = [
        'price_date' => 'datetime',
        'open' => 'decimal:4',
        'high' => 'decimal:4',
        'low' => 'decimal:4',
        'close' => 'decimal:4',
        'volume' => 'integer',
    ];

    public function ticker(): BelongsTo
    {
        return $this->belongsTo(Ticker::class);
    }

    protected static function newFactory(): TickerPriceFactory
    {
        return TickerPriceFactory::new();
    }
}
