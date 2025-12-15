<?php

namespace App\Domains\Identity\Authentication\DataTransferObjects;

use App\Domains\Identity\User\DataTransferObjects\TokenData;
use App\Domains\Identity\User\DataTransferObjects\UserData;

readonly class AuthenticationResultData
{
    public function __construct(
        public UserData $user,
        public TokenData $token,
    ) {}
}
