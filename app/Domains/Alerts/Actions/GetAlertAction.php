<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Actions;

use App\Domains\Alerts\Data\AlertData;
use App\Domains\Alerts\Models\Alert;

final class GetAlertAction
{
    public function execute(Alert $alert): AlertData
    {
        return AlertData::fromModel($alert);
    }
}
