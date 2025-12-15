<?php

declare(strict_types=1);

namespace App\Domains\Shared\Contracts;

interface ListQueryDataContract
{
    public function toArray(): array;
}
