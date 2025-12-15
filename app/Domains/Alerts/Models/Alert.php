<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Models;

use App\Domains\Alerts\Casts\AlertConditionCast;
use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\Support\AlertConditionEvaluator;
use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Traits\AppliesFullTextSearch;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Models\Watchlist;
use Database\Factories\AlertFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class Alert extends Model
{
    use AppliesFullTextSearch, HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'watchlist_id',
        'ticker_id',
        'condition',
        'notification_type',
        'status',
        'last_triggered',
    ];

    protected $casts = [
        'last_triggered' => 'datetime',
        'notification_type' => AlertNotificationType::class,
        'status' => AlertStatus::class,
        'condition' => AlertConditionCast::class,
    ];

    public static function getNotificationTypes(): array
    {
        return collect(AlertNotificationType::cases())
            ->pluck('label', 'value')
            ->toArray();
    }

    public static function getStatuses(): array
    {
        return collect(AlertStatus::cases())
            ->pluck('label', 'value')
            ->toArray();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function watchlist(): BelongsTo
    {
        return $this->belongsTo(Watchlist::class);
    }

    public function ticker(): BelongsTo
    {
        return $this->belongsTo(Ticker::class, 'ticker_id');
    }

    public function isConditionMet(): bool
    {
        return app(AlertConditionEvaluator::class)->check($this);
    }

    public function markAsTriggered(): void
    {
        $this->update([
            'status' => AlertStatus::TRIGGERED,
            'last_triggered' => now(),
        ]);
    }

    public function scopeQuickSearch($query, string $search): void
    {
        $query->where('condition', 'ILIKE', "%{$search}%");
    }

    #[Scope]
    public function scopeActive($query)
    {
        return $query->where('status', AlertStatus::ACTIVE);
    }

    #[Scope]
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    #[Scope]
    public function scopeByTicker($query, $tickerId)
    {
        return $query->where('ticker_id', $tickerId);
    }

    #[Scope]
    public function scopeTriggered($query)
    {
        return $query->where('status', AlertStatus::TRIGGERED);
    }

    protected static function newFactory(): AlertFactory
    {
        return AlertFactory::new();
    }
}
