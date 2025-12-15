<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Models;

use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Traits\HasCSchwabOauth2;
use App\Domains\Shared\Support\Query\AppliesFullTextSearch;
use App\Domains\Watchlists\Models\Watchlist;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

final class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use AppliesFullTextSearch,
        HasApiTokens,
        HasCSchwabOauth2,
        HasFactory,
        HasUuids,
        Notifiable,
        TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'schwab_access_token',
        'schwab_refresh_token',
        'schwab_token_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'schwab_access_token',
        'schwab_refresh_token',
    ];

    public function scopeQuickSearch(Builder $query, string $term): Builder
    {
        return $query->fullTextSearch($term, ['name', 'email']);
    }

    /**
     * Get the user's watchlists.
     *
     * @return HasMany<Watchlist, $this>
     */
    public function watchlists(): HasMany
    {
        return $this->hasMany(Watchlist::class);
    }

    public function defaultWatchlist(): ?Watchlist
    {
        return $this->watchlists()->where('is_default', true)->first();
    }

    /**
     * Get the user's alerts.
     *
     * @return HasMany<Alert, $this>
     */
    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    protected static function newFactory(): UserFactory
    {
        return UserFactory::new();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'schwab_token_expires_at' => 'datetime',
        ];
    }
}
