<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Data;

use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\Models\Alert;
use Carbon\Carbon;
use Spatie\LaravelData\Data;

final class AlertData extends Data
{
    public function __construct(
        public string $id,
        public string $user_id,
        public ?string $watchlist_id,
        public ?string $ticker_id,
        public mixed $condition, // Using mixed as it comes from a Cast and might be complex structure
        public AlertNotificationType $notification_type,
        public AlertStatus $status,
        public ?Carbon $last_triggered,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
    ) {}

    public static function fromModel(Alert $alert): self
    {
        return new self(
            id: $alert->id,
            user_id: $alert->user_id,
            watchlist_id: $alert->watchlist_id,
            ticker_id: $alert->ticker_id,
            condition: $alert->condition,
            notification_type: $alert->notification_type,
            status: $alert->status,
            last_triggered: $alert->last_triggered,
            created_at: $alert->created_at,
            updated_at: $alert->updated_at,
        );
    }
}
