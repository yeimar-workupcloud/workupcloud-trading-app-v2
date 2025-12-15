<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Executors;

use App\Domains\Copilot\Contracts\AgentExecutorInterface;
use App\Domains\Copilot\Data\CryptoTradingResultData;
use App\Domains\Copilot\Data\OutputAgentResultData;
use App\Domains\Copilot\Models\Agent;
use Illuminate\Support\Facades\Log;

// Add this use statement

final class CryptoTradingExecutor implements AgentExecutorInterface
{
    public function run(Agent $agent, array $payload): ?OutputAgentResultData
    {
        Log::info("Executing Crypto Trading Strategy: {$agent->name}", ['agent_id' => $agent->id]);

        $resultArray = [
            'status' => 'executed',
            'action' => 'hold', // Placeholder logic
            'reason' => 'Market conditions not met for entry.',
        ];

        return OutputAgentResultData::success($agent, $resultArray);
    }
}
