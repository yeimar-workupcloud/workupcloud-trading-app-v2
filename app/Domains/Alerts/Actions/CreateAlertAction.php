<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Actions;

use App\Domains\Alerts\Data\AlertData;
use App\Domains\Alerts\Data\CreateAlertData;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Models\User;

final class CreateAlertAction
{
    public function execute(CreateAlertData $data, User $user): AlertData
    {
        // Default status to ACTIVE
        $alert = Alert::create([
            'user_id' => $user->id,
            ...$data->toArray(),
            'status' => AlertStatus::ACTIVE,
            'last_triggered' => null, // Should not be set on creation
        ]);

        return AlertData::fromModel($alert);
    }
}
