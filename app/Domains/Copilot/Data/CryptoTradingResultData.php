<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

final readonly class CryptoTradingResultData
{
    public function __construct(
        public string $status,
        public string $action,
        public string $reason,
    )
    {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: $data['status'],
            action: $data['action'],
            reason: $data['reason'],
        );
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'action' => $this->action,
            'reason' => $this->reason,
        ];
    }
}
