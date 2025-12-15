<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Data;

use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\ValueObjects\AlertCondition;
use App\Domains\Shared\Contracts\UpdateDataContract;

final readonly class UpdateAlertData implements UpdateDataContract
{
    public function __construct(
        public ?string $watchlist_id = null,
        public ?string $ticker_id = null,
        public ?AlertCondition $condition = null,
        public ?AlertNotificationType $notification_type = null,
        public ?AlertStatus $status = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'watchlist_id' => $this->watchlist_id,
            'ticker_id' => $this->ticker_id,
            'condition' => $this->condition,
            'notification_type' => $this->notification_type,
            'status' => $this->status,
        ], fn ($value) => $value !== null);
    }
}
