<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Actions;

use App\Domains\Alerts\Models\Alert;

final class DeleteAlertAction
{
    public function execute(Alert $alert): void
    {
        $alert->delete();
    }
}
