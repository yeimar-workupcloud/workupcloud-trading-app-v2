<?php

declare(strict_types=1);

namespace App\Domains\Shared\Contracts;

interface ModelDataContract
{
    public function toArray(): array;
}
