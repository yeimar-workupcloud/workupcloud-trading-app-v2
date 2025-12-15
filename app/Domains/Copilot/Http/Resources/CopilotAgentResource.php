<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Resources;

use App\Domains\Copilot\Data\AgentData;
use App\Domains\Copilot\Data\CreateAgentResultData;
use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Models\Agent;
use BackedEnum;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Resource for Copilot Agent API responses.
 *
 * Transforms Agent models, AgentData, or CreateAgentResultData DTOs into API response format.
 */
final class CopilotAgentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $resource = $this->resource;

        // Handle different resource types
        if ($resource instanceof Agent) {
            return $this->transformModel($resource);
        }

        if ($resource instanceof AgentData || $resource instanceof CreateAgentResultData) {
            return $this->transformDto($resource);
        }

        // Fallback for arrays or other types
        return $this->transformArray((array)$resource);
    }

    /**
     * Transform an Agent model.
     */
    private function transformModel(Agent $agent): array
    {
        return [
            'id' => $agent->id,
            'name' => $agent->name,
            'description' => $agent->description,
            'type' => $agent->type?->value ?? $agent->type,
            'status' => $agent->status,
            'risk_level' => $this->when($this->shouldShowRisk($agent->type), $agent->risk_level),
            'is_dry_run' => $this->when($this->shouldShowTrading($agent->type), (bool)$agent->is_dry_run),
            'tickers' => $this->when($this->shouldShowTrading($agent->type), $agent->tickers ?? []),
            'initial_capital' => $this->when($this->shouldShowTrading($agent->type), $agent->initial_capital),
            'current_capital' => $this->when($this->shouldShowTrading($agent->type), $agent->current_capital),
            'total_profit' => $this->when($this->shouldShowTrading($agent->type), $agent->total_profit ?? 0),
            'performance' => $this->when($this->shouldShowTrading($agent->type), [
                'trades_count' => $agent->trades_count ?? 0,
                'win_rate' => $agent->win_rate ?? 0,
                'sharpe_ratio' => $agent->sharpe_ratio ?? null,
                'max_drawdown' => $agent->max_drawdown ?? 0,
            ]),
            'last_trade_at' => $this->when($this->shouldShowTrading($agent->type), $agent->last_trade_at?->toIso8601String()),
            'last_analysis_at' => $agent->last_analysis_at?->toIso8601String(),
            'created_at' => $agent->created_at?->toIso8601String(),
            'updated_at' => $agent->updated_at?->toIso8601String(),
            'configs' => $agent->configurations->pluck('value', 'key')->toArray(),
            '_links' => [
                'self' => [
                    'href' => url("/api/v1/copilot/agents/{$agent->id}"),
                    'method' => 'GET',
                ],
                'toggle' => [
                    'href' => url("/api/v1/copilot/agents/{$agent->id}/toggle"),
                    'method' => 'POST',
                ],
                'delete' => [
                    'href' => url("/api/v1/copilot/agents/{$agent->id}"),
                    'method' => 'DELETE',
                ],
            ],
        ];
    }

    /**
     * Transform a DTO (AgentData or CreateAgentResultData).
     */
    private function transformDto(AgentData|CreateAgentResultData $dto): array
    {
        $type = $dto->type;
        if ($type instanceof BackedEnum) {
            $typeValue = $type->value;
        } elseif (is_object($type) && property_exists($type, 'value')) {
            $typeValue = $type->value;
        } else {
            $typeValue = (string)$type;
        }

        return [
            'id' => $dto->id,
            'name' => $dto->name,
            'description' => $dto->description,
            'type' => $typeValue,
            'status' => $dto->status,
            'risk_level' => $this->when($this->shouldShowRisk($dto->type), $dto->risk_level),
            'is_dry_run' => $this->when($this->shouldShowTrading($dto->type), $dto->is_dry_run),
            'tickers' => $this->when($this->shouldShowTrading($dto->type), $dto->tickers ?? []),
            'initial_capital' => $this->when($this->shouldShowTrading($dto->type), $dto->initial_capital),
            'current_capital' => $this->when($this->shouldShowTrading($dto->type), $dto->current_capital),
            'total_profit' => $this->when($this->shouldShowTrading($dto->type), $dto->total_profit ?? 0),
            'performance' => $this->when($this->shouldShowTrading($dto->type), [
                'trades_count' => $dto->trades_count ?? 0,
                'win_rate' => $dto->win_rate ?? 0,
                'sharpe_ratio' => $dto->sharpe_ratio ?? null,
                'max_drawdown' => $dto->max_drawdown ?? 0,
            ]),
            'last_trade_at' => $this->when($this->shouldShowTrading($dto->type), $dto->last_trade_at?->toIso8601String()),
            'last_analysis_at' => $dto->last_analysis_at?->toIso8601String(),
            'created_at' => $dto->created_at?->toIso8601String(),
            'updated_at' => $dto->updated_at?->toIso8601String(),
            'configs' => $dto->configuration ?? [],
            '_links' => [
                'self' => [
                    'href' => url("/api/v1/copilot/agents/{$dto->id}"),
                    'method' => 'GET',
                ],
                'toggle' => [
                    'href' => url("/api/v1/copilot/agents/{$dto->id}/toggle"),
                    'method' => 'POST',
                ],
                'delete' => [
                    'href' => url("/api/v1/copilot/agents/{$dto->id}"),
                    'method' => 'DELETE',
                ],
            ],
        ];
    }

    /**
     * Transform an array (fallback).
     */
    private function transformArray(array $data): array
    {
        $agentId = $data['id'] ?? null;

        return [
            'id' => $data['id'] ?? null,
            'name' => $data['name'] ?? null,
            'description' => $data['description'] ?? null,
            'type' => $data['type'] ?? null,
            'status' => $data['status'] ?? null,
            'risk_level' => $this->when($this->shouldShowRisk($data['type'] ?? null), $data['risk_level'] ?? null),
            'is_dry_run' => $this->when($this->shouldShowTrading($data['type'] ?? null), $data['is_dry_run'] ?? false),
            'tickers' => $this->when($this->shouldShowTrading($data['type'] ?? null), $data['tickers'] ?? []),
            'initial_capital' => $this->when($this->shouldShowTrading($data['type'] ?? null), $data['initial_capital'] ?? null),
            'current_capital' => $this->when($this->shouldShowTrading($data['type'] ?? null), $data['current_capital'] ?? null),
            'total_profit' => $this->when($this->shouldShowTrading($data['type'] ?? null), $data['total_profit'] ?? 0),
            'performance' => $this->when($this->shouldShowTrading($data['type'] ?? null), [
                'trades_count' => $data['trades_count'] ?? 0,
                'win_rate' => $data['win_rate'] ?? 0,
                'sharpe_ratio' => $data['sharpe_ratio'] ?? null,
                'max_drawdown' => $data['max_drawdown'] ?? 0,
            ]),
            'last_trade_at' => $this->when($this->shouldShowTrading($data['type'] ?? null), $data['last_trade_at'] ?? null),
            'last_analysis_at' => $data['last_analysis_at'] ?? null,
            'created_at' => $data['created_at'] ?? null,
            'updated_at' => $data['updated_at'] ?? null,
            'configs' => $data['configs'] ?? $data['configuration'] ?? [],
            '_links' => $agentId ? [
                'self' => [
                    'href' => url("/api/v1/copilot/agents/{$agentId}"),
                    'method' => 'GET',
                ],
                'toggle' => [
                    'href' => url("/api/v1/copilot/agents/{$agentId}/toggle"),
                    'method' => 'POST',
                ],
                'delete' => [
                    'href' => url("/api/v1/copilot/agents/{$agentId}"),
                    'method' => 'DELETE',
                ],
            ] : null,
        ];
    }

    /**
     * Determine if trading-related fields should be shown.
     */
    private function shouldShowTrading(AgentType|string|null $type): bool
    {
        if ($type instanceof AgentType) {
            return $type === AgentType::STRATEGY_TRADER || $type->isStrategy();
        }

        if (is_string($type)) {
            $enum = AgentType::tryFrom($type);
            return $enum && ($enum === AgentType::STRATEGY_TRADER || $enum->isStrategy());
        }

        return false;
    }

    /**
     * Determine if risk-related fields should be shown.
     */
    private function shouldShowRisk(AgentType|string|null $type): bool
    {
        // Show risk for traders AND risk guardians
        return $this->shouldShowTrading($type) ||
            ($type === AgentType::RISK_GUARDIAN) ||
            (is_string($type) && $type === AgentType::RISK_GUARDIAN->value);
    }
}
