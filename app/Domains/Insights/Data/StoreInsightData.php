<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Copilot\Enums\AgentType; // Add this use statement
use App\Domains\Shared\Contracts\CreateDataContract;

final readonly class StoreInsightData implements CreateDataContract
{
    public function __construct(
        public string $symbol,
        public string $status = 'processing',
        public ?array $context = null,
        public ?AgentType $agent_type = null, // New property
    ) {}

    public function toArray(): array
    {
        return [
            'symbol' => $this->symbol,
            'status' => $this->status,
            'title' => "AI Analysis for {$this->symbol}",
            'body' => 'Generating analysis...',
            'type' => 'market_analysis',
            'agent_type' => $this->agent_type?->value, // Include in array for persistence if needed
        ];
    }
}
