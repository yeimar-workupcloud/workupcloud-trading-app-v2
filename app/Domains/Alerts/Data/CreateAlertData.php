<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Data;

use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Shared\Contracts\CreateDataContract;

final readonly class CreateAlertData implements CreateDataContract
{
    public function __construct(
        public ?string $watchlist_id,
        public string $ticker_id,
        public \App\Domains\Alerts\ValueObjects\AlertCondition $condition,
        public AlertNotificationType $notification_type,
    ) {}

    public function toArray(): array
    {
        return [
            'watchlist_id' => $this->watchlist_id,
            'ticker_id' => $this->ticker_id,
            'condition' => $this->condition, // Eloquent will cast this automatically
            'notification_type' => $this->notification_type,
        ];
    }
}
