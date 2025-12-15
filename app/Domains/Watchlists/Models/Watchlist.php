<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Models;

use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Traits\AppliesFullTextSearch;
use App\Domains\Tickers\Models\Ticker;
use Database\Factories\WatchlistFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Watchlist extends Model
{
    use AppliesFullTextSearch, HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'is_default',
        'symbol',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function watchTickers(): HasMany
    {
        return $this->hasMany(WatchlistTicker::class);
    }

    public function tickers(): BelongsToMany
    {
        return $this->belongsToMany(Ticker::class, 'watchlist_tickers', 'watchlist_id', 'symbol', 'id', 'symbol')
            ->withTimestamps();
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function addWatchTicker(Ticker $ticker): void
    {
        $this->watchTickers()->syncWithoutDetaching([
            $ticker->id => [],
        ]);
    }

    public function removeTicker(Ticker $ticker): void
    {
        $this->watchTickers()->detach($ticker->id);
    }

    public function hasTicker(string $symbol): bool
    {
        return $this->watchTickers()->where('symbol', $symbol)->exists();
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('name', 'ILIKE', "%{$search}%")
            ->orWhere('description', 'ILIKE', "%{$search}%");
    }

    protected static function newFactory(): WatchlistFactory
    {
        return WatchlistFactory::new();
    }

    #[Scope]
    protected function byUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    #[Scope]
    protected function createdAfter($query, $date)
    {
        return $query->where('created_at', '>=', $date);
    }

    #[Scope]
    protected function createdBefore($query, $date)
    {
        return $query->where('created_at', '<=', $date);
    }
}
