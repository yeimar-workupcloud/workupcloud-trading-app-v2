<?php

declare(strict_types=1);

namespace App\Services\Integrations\CSchwab\DTOs;

final readonly class SchwabTokenData
{
    public function __construct(
        public string $access_token,
        public string $refresh_token,
        public int $expires_in,
        public string $token_type,
        public ?string $scope = null,
    ) {}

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
