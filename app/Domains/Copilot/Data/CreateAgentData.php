<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Shared\Contracts\CreateDataContract;

final readonly class CreateAgentData implements CreateDataContract
{
    public function __construct(
        public string    $name,
        public AgentType $type,
        public ?string   $description = null,
        public string    $risk_level = 'medium',
        public string    $status = 'active',
        public string    $current_status = 'idle',
        public bool      $is_dry_run = true,
        public ?string   $strategy_prompt = null,
        public array     $tickers = [],
        public array     $configs = [],
        public ?float    $initial_capital = null,
    )
    {
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'risk_level' => $this->risk_level,
            'status' => $this->status,
            'current_status' => $this->current_status,
            'is_dry_run' => $this->is_dry_run,
            'strategy_prompt' => $this->strategy_prompt,
            'tickers' => $this->tickers,
            'initial_capital' => $this->initial_capital,
            'current_capital' => $this->initial_capital, // Set current same as initial on creation
        ];
    }
}
