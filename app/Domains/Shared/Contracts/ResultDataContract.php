<?php

declare(strict_types=1);

namespace App\Domains\Shared\Contracts;

interface ResultDataContract
{
    public function toArray(): array;
}
