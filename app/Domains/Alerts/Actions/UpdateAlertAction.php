<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Actions;

use App\Domains\Alerts\Data\AlertData;
use App\Domains\Alerts\Data\UpdateAlertData;
use App\Domains\Alerts\Models\Alert;

final class UpdateAlertAction
{
    public function execute(Alert $alert, UpdateAlertData $data): AlertData
    {
        $alert->update($data->toArray());

        return AlertData::fromModel($alert->refresh());
    }
}
