<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Actions;

use App\Domains\Identity\User\DataTransferObjects\SchwabTokenData;
use App\Domains\Identity\User\Models\User;
use App\Services\Integrations\CSchwab\Facades\CSchwab;

final class ConnectSchwabAction
{
    public function execute(User $user, string $code, string $codeVerifier): SchwabTokenData
    {
        $tokenData = CSchwab::exchangeCodeForToken($code, $codeVerifier);

        CSchwab::storeTokens($user, $tokenData);

        return SchwabTokenData::fromArray($tokenData);
    }
}
