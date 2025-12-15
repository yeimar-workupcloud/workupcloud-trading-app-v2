<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\DataTransferObjects;

use App\Domains\Shared\Contracts\ModelDataContract; // Assuming ModelDataContract can be used, or create a more generic DataContract

final readonly class SchwabTokenData // Does not implement ModelDataContract since it's not from a model
{
    public function __construct(
        public string $access_token,
        public string $refresh_token,
        public int $expires_in,
        public string $token_type,
        public ?string $scope = null, // Scope might be optional
    ) {}

    /**
     * Create DTO from an array (e.g., from API response).
     */
    public static function fromArray(array $data): self
    {
        return new self(
            access_token: $data['access_token'],
            refresh_token: $data['refresh_token'],
            expires_in: $data['expires_in'],
            token_type: $data['token_type'],
            scope: $data['scope'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'access_token' => $this->access_token,
            'refresh_token' => $this->refresh_token,
            'expires_in' => $this->expires_in,
            'token_type' => $this->token_type,
            'scope' => $this->scope,
        ];
    }
}
