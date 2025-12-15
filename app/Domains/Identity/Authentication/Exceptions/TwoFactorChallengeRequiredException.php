<?php

namespace App\Domains\Identity\Authentication\Exceptions;

use Symfony\Component\HttpKernel\Exception\HttpException;

class TwoFactorChallengeRequiredException extends HttpException
{
    public function __construct(string $message = 'Two-factor authentication is required for this session.')
    {
        parent::__construct(401, $message);
    }
}
