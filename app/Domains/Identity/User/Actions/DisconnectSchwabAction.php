<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Actions;

use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Facades\CSchwab;

final class DisconnectSchwabAction
{
    public function execute(User $user): void
    {
        CSchwab::clearTokens($user);
    }
}
