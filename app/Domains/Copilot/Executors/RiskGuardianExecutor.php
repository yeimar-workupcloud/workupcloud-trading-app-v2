<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Executors;

use App\Domains\Copilot\Contracts\AgentExecutorInterface;
use App\Domains\Copilot\Data\OutputAgentResultData;
use App\Domains\Copilot\Models\Agent;
use Illuminate\Support\Facades\Log;

// Add this use statement

final class RiskGuardianExecutor implements AgentExecutorInterface
{
    public function run(Agent $agent, array $payload): OutputAgentResultData
    {
        Log::info("Running Risk Guardian Analysis: {$agent->name}", ['agent_id' => $agent->id]);

        $resultArray = [
            'status' => 'safe',
            'exposure' => 'low',
            'recommendation' => 'No action needed.',
        ];

        return OutputAgentResultData::success($agent, $resultArray);
    }
}
