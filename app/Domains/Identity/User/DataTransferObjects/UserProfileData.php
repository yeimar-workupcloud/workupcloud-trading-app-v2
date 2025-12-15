<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\DataTransferObjects;

use App\Domains\Shared\Contracts\UpdateDataContract;

final readonly class UserProfileData implements UpdateDataContract
{
    public function __construct(
        public ?string $name = null,
        public ?string $email = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'email' => $this->email,
        ], fn ($value) => $value !== null);
    }
}
