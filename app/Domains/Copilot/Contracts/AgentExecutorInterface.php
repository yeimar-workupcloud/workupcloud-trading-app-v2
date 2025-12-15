<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Contracts;

use App\Domains\Copilot\Data\OutputAgentResultData;
use App\Domains\Copilot\Models\Agent;

interface AgentExecutorInterface
{
    /**
     * Execute the agent's strategy.
     *
     * @param Agent $agent The agent instance executing the task
     * @param array $payload The input data for the execution
     * @return OutputAgentResultData|null The result of the execution
     */
    public function run(Agent $agent, array $payload): ?OutputAgentResultData;
}
