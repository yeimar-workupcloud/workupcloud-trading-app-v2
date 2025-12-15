<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

final readonly class RiskGuardianResultData
{
    public function __construct(
        public string $status,
        public string $exposure,
        public string $recommendation,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: $data['status'],
            exposure: $data['exposure'],
            recommendation: $data['recommendation'],
        );
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'exposure' => $this->exposure,
            'recommendation' => $this->recommendation,
        ];
    }
}
