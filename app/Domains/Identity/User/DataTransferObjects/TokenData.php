<?php

namespace App\Domains\Identity\User\DataTransferObjects;

use App\Domains\Shared\Contracts\ModelDataContract;
use DateTime;

class TokenData implements ModelDataContract
{
    public function __construct(
        public string $id,
        public string $plainTextToken,
        public string $token_type,
        public array $abilities,
        public ?string $expires_at,

    ) {}

    public static function fromModel($model, string $tokenType, ?DateTime $expireAt): static
    {
        return new static(
            id: $model->accessToken->id,
            plainTextToken: $model->plainTextToken,
            token_type: $tokenType,
            abilities: $model->accessToken->abilities,
            expires_at: $expireAt?->toDateTimeString(),
        );
    }

    public function toArray(): array
    {
        // TODO: Implement toArray() method.
    }
}
