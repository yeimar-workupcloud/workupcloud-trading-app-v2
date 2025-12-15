<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Models;

use App\Domains\Alerts\Models\Alert;
use App\Domains\News\Models\News;
use App\Domains\Shared\Traits\AppliesFullTextSearch;
use App\Domains\Watchlists\Models\Watchlist;
use Database\Factories\TickerFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Number;
use Illuminate\Support\Str;

final class Ticker extends Model
{
    use AppliesFullTextSearch, HasFactory, HasUuids;

    protected $table = 'tickers';

    protected $fillable = [
        'symbol',
        'name',
        'description',
        'sector',
        'industry',
        'ceo',
        'website',
        'headquarters',
        'employees',
        'founded',
        'logo',
        'exchange',
        'current_price',
        'close_price',
        'open_price',
        'change_percent',
        'net_change',
        'mark_price',
        'bid_price',
        'ask_price',
        'last_updated',
        'volume',
        'day_low',
        'day_high',
        'week52_high',
        'week52_low',
        'security_status',
        'post_market_change',
        'post_market_change_percent',
        'cusip',
        'is_hard_to_borrow',
        'is_shortable',
        'is_tradable',
        'market_cap',
        'pe_ratio',
        'dividend_yield',
        'beta',
        'sparkline_data',
        'is_active',
    ];

    protected $casts = [
        'current_price' => 'decimal:2',
        'close_price' => 'decimal:4',
        'open_price' => 'decimal:4',
        'change_percent' => 'decimal:2',
        'net_change' => 'decimal:4',
        'mark_price' => 'decimal:4',
        'bid_price' => 'decimal:4',
        'ask_price' => 'decimal:4',
        'last_updated' => 'datetime',
        'day_low' => 'decimal:4',
        'day_high' => 'decimal:4',
        'week52_high' => 'decimal:4',
        'week52_low' => 'decimal:4',
        'post_market_change' => 'decimal:4',
        'post_market_change_percent' => 'decimal:4',
        'is_hard_to_borrow' => 'boolean',
        'is_shortable' => 'boolean',
        'is_tradable' => 'boolean',
        'is_active' => 'boolean',
        'employees' => 'integer',
        'founded' => 'integer',
        'market_cap' => 'decimal:2',
        'pe_ratio' => 'decimal:4',
        'dividend_yield' => 'decimal:4',
        'beta' => 'decimal:4',
        'sparkline_data' => 'array',
    ];

    public function watchlists(): BelongsToMany
    {
        return $this->belongsToMany(Watchlist::class, 'watchlist_tickers')
            ->withPivot(['target_price', 'notes'])
            ->withTimestamps();
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function news(): BelongsToMany
    {
        return $this->belongsToMany(News::class, 'news_ticker');
    }

    public function prices(): HasMany
    {
        return $this->hasMany(TickerPrice::class);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        if ($field) {
            return $this->where($field, $value)->first();
        }

        if (preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', (string) $value)) {
            $ticker = $this->where('id', $value)->first();
            if ($ticker) {
                return $ticker;
            }
        }

        return $this->where('symbol', Str::upper((string) $value))->first();
    }

    public function scopeQuickSearch($query, string $search): void
    {
        // Use LIKE for compatibility, or ILIKE if Postgres specific is needed.
        // For broad compatibility in this project context:
        $operator = \Illuminate\Support\Facades\DB::getDriverName() === 'pgsql' ? 'ILIKE' : 'LIKE';
        $query->where('symbol', $operator, "%{$search}%")
            ->orWhere('name', $operator, "%{$search}%");
    }

    protected static function newFactory(): TickerFactory
    {
        return TickerFactory::new();
    }

    #[Scope]
    protected function bySymbol($query, string $symbol)
    {
        return $query->where('symbol', Str::upper($symbol));
    }

    #[Scope]
    protected function byExchange($query, string $exchange)
    {
        return $query->where('exchange', $exchange);
    }

    #[Scope]
    protected function recentlyUpdated($query, int $minutes = 5)
    {
        return $query->where('last_updated', '>=', now()->subMinutes($minutes));
    }

    protected function getFormattedChangeAttribute(): string
    {
        if ($this->change_percent === null) {
            return 'N/A';
        }

        $sign = $this->change_percent >= 0 ? '+' : '';

        return $sign.Number::format((float) $this->change_percent, 2).'%';
    }

    protected function getFormattedPriceAttribute(): string
    {
        return $this->current_price ? Number::currency((float) $this->current_price, 'USD') : 'N/A';
    }
}
