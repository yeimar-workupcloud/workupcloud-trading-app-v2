<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Shared\Contracts\UpdateDataContract;
use Illuminate\Http\Request;

final readonly class UpdateAgentData implements UpdateDataContract
{
    public function __construct(
        public ?string    $name = null,
        public ?string    $description = null,
        public ?AgentType $type = null,
        public ?string    $risk_level = null,
        public ?string    $status = null,
        public ?bool      $is_dry_run = null,
        public ?string    $strategy_prompt = null,
        public ?array     $tickers = null,
        public ?float     $initial_capital = null,
    )
    {
    }

    public static function fromRequest(Request $request): self
    {
        $validated = $request->validated();

        return new self(
            name: $validated['name'] ?? null,
            description: $validated['description'] ?? null,
            type: isset($validated['type']) ? AgentType::from($validated['type']) : null,
            risk_level: $validated['risk_level'] ?? null,
            status: $validated['status'] ?? null,
            is_dry_run: $validated['is_dry_run'] ?? null,
            strategy_prompt: $validated['strategy'] ?? null,
            tickers: $validated['tickers'] ?? null,
            initial_capital: isset($validated['initial_capital']) ? (float)$validated['initial_capital'] : null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'name' => $this->name,
            'description' => $this->description,
            'type' => $this->type,
            'risk_level' => $this->risk_level,
            'status' => $this->status,
            'is_dry_run' => $this->is_dry_run,
            'strategy_prompt' => $this->strategy_prompt,
            'tickers' => $this->tickers,
            'initial_capital' => $this->initial_capital,
        ], fn($value) => $value !== null);
    }
}
