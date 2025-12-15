<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Shared\Contracts\ModelDataContract;
use Carbon\Carbon;

final readonly class AgentData implements ModelDataContract
{
    public function __construct(
        public string           $id,
        public string           $user_id,
        public string           $name,
        public ?string          $description,
        public AgentType|string $type,
        public string           $risk_level,
        public string           $status,
        public bool             $is_dry_run,
        public ?string          $strategy_prompt,
        public ?array           $tickers,
        public ?array           $configuration,
        public float            $initial_capital,
        public float            $current_capital,
        public float            $total_profit,
        public float            $high_water_mark,
        public int              $trades_count,
        public float            $win_rate,
        public float            $sharpe_ratio,
        public float            $max_drawdown,
        public ?Carbon          $last_trade_at,
        public ?Carbon          $last_analysis_at,
        public ?Carbon          $created_at,
        public ?Carbon          $updated_at,
    )
    {
    }

    public static function fromModel(Agent $agent): self
    {
        return new self(
            id: $agent->id,
            user_id: $agent->user_id,
            name: $agent->name,
            description: $agent->description,
            type: $agent->type,
            risk_level: $agent->risk_level,
            status: $agent->status,
            is_dry_run: (bool)$agent->is_dry_run,
            strategy_prompt: $agent->strategy_prompt,
            tickers: $agent->tickers,
            configuration: $agent->relationLoaded('configurations')
                ? $agent->configurations->pluck('value', 'key')->toArray()
                : [],
            initial_capital: (float)($agent->initial_capital ?? 0),
            current_capital: (float)($agent->current_capital ?? 0),
            total_profit: (float)($agent->total_profit ?? 0),
            high_water_mark: (float)($agent->high_water_mark ?? 0),
            trades_count: (int)($agent->trades_count ?? 0),
            win_rate: (float)($agent->win_rate ?? 0),
            sharpe_ratio: (float)($agent->sharpe_ratio ?? 0),
            max_drawdown: (float)($agent->max_drawdown ?? 0),
            last_trade_at: $agent->last_trade_at,
            last_analysis_at: $agent->last_analysis_at,
            created_at: $agent->created_at,
            updated_at: $agent->updated_at,
        );
    }

    public function toArray(): array
    {
        $typeValue = $this->type instanceof AgentType ? $this->type->value : $this->type;

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'name' => $this->name,
            'description' => $this->description,
            'type' => $typeValue,
            'risk_level' => $this->risk_level,
            'status' => $this->status,
            'is_dry_run' => $this->is_dry_run,
            'strategy_prompt' => $this->strategy_prompt,
            'tickers' => $this->tickers,
            'configuration' => $this->configuration,
            'initial_capital' => $this->initial_capital,
            'current_capital' => $this->current_capital,
            'total_profit' => $this->total_profit,
            'high_water_mark' => $this->high_water_mark,
            'trades_count' => $this->trades_count,
            'win_rate' => $this->win_rate,
            'sharpe_ratio' => $this->sharpe_ratio,
            'max_drawdown' => $this->max_drawdown,
            'last_trade_at' => $this->last_trade_at?->toIso8601String(),
            'last_analysis_at' => $this->last_analysis_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
