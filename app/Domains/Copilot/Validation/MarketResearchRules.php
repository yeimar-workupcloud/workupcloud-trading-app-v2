<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Validation;

use App\Domains\Copilot\Contracts\AgentPayloadRules;

final class MarketResearchRules implements AgentPayloadRules
{
    public static function rules(): array
    {
        return [
            'symbol' => ['required', 'string', 'max:10'],
            'time_range' => ['nullable', 'string', 'in:24h,7d,30d'],
            'topic' => ['nullable', 'string', 'max:255'],
        ];
    }
}
