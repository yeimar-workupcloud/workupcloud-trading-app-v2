<?php

declare(strict_types=1);

namespace App\Domains\Shared\Contracts;

interface CreateDataContract
{
    public function toArray(): array;
}
