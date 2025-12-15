<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Requests;

use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Copilot\Validation\MarketResearchRules;
use App\Domains\Copilot\Validation\StrategyTraderRules;
use Illuminate\Foundation\Http\FormRequest;

final class ExecuteAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $agentId = $this->route('id');

        /** @var Agent|null $agent */
        $agent = Agent::find($agentId);

        if (!$agent) {
            return [];
        }

        $rules = match ($agent->type) {
            AgentType::MARKET_RESEARCHER => MarketResearchRules::rules(),
            AgentType::STRATEGY_TRADER => StrategyTraderRules::rules(),
            default => [],
        };

        return array_merge($rules, [
            'async' => 'nullable|boolean'
        ]);
    }
}
