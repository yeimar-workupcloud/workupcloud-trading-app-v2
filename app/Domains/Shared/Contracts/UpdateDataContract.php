<?php

declare(strict_types=1);

namespace App\Domains\Shared\Contracts;

interface UpdateDataContract
{
    public function toArray(): array;
}
