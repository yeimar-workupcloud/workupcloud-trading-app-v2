<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Validation;

use App\Domains\Copilot\Contracts\AgentPayloadRules;

final class StrategyTraderRules implements AgentPayloadRules
{
    public static function rules(): array
    {
        return [
            'symbol' => ['required', 'string', 'max:10'],
            'amount' => ['required', 'numeric', 'min:10'],
            'leverage' => ['nullable', 'integer', 'min:1', 'max:20'],
            'stop_loss' => ['nullable', 'numeric'],
            'take_profit' => ['nullable', 'numeric'],
        ];
    }
}
