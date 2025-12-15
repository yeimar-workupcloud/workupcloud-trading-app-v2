<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ExecuteAgentResultData;
use App\Domains\Copilot\Data\OutputAgentResultData;
use App\Domains\Copilot\Events\AgentExecutionCompleted;
use App\Domains\Copilot\Events\AgentExecutionDispatched;
use App\Domains\Copilot\Events\AgentExecutionFailed;
use App\Domains\Copilot\Events\AgentExecutionStarted;
use App\Domains\Copilot\Executors\AgentExecutorFactory;
use App\Domains\Copilot\Jobs\RunAgentJob;
use App\Domains\Copilot\Models\Agent;
use Illuminate\Support\Facades\Log;
use Throwable;

final class ExecuteAgentAction
{
    /**
     * Execute an agent synchronously or dispatch it to queue.
     *
     * @param Agent $agent The agent to execute
     * @param array $payload The execution payload
     * @param bool $async Whether to run asynchronously via queue
     * @return OutputAgentResultData|null Returns null if async (job dispatched)
     */
    public function execute(Agent $agent, array $payload, bool $async = false): ?OutputAgentResultData
    {
        // Validate agent is in a runnable state
        if ($agent->status !== 'active') {
            return OutputAgentResultData::failed(
                agent: $agent,
                error: "Agent is not active. Current status: {$agent->status}",
                executionTimeMs: 0
            );
        }

        // Prevent concurrent execution for trading agents
        if ($agent->type->isTrading() && $agent->current_status === 'running') {
            return OutputAgentResultData::failed(
                agent: $agent,
                error: 'Agent is already running. Please wait for the current execution to complete.',
                executionTimeMs: 0
            );
        }

        // Dispatch to queue for async execution
        if ($async) {
            $queue = $agent->getConfig('queue_priority', 'default');
            RunAgentJob::dispatch($agent, $payload)->onQueue($queue);

            AgentExecutionDispatched::dispatch($agent, $payload); // Dispatch event
            Log::info("Agent execution dispatched to queue: {$agent->name}", [
                'agent_id' => $agent->id,
                'queue' => $queue
            ]);

            return null;
        }

        // Synchronous execution
        return $this->runSynchronously($agent, $payload);
    }

    /**
     * Run the agent synchronously and return the result.
     */
    private function runSynchronously(Agent $agent, array $payload): OutputAgentResultData
    {
        Log::info("Starting synchronous execution for agent: {$agent->name}", ['agent_id' => $agent->id]);
        AgentExecutionStarted::dispatch($agent); // Dispatch started event

        $agent->update(['current_status' => 'running']);
        $startTime = microtime(
            true
        );

        try {
            $executor = AgentExecutorFactory::make($agent->type);
            $result = $executor->run($agent, $payload);

            $executionTimeMs = (int)((microtime(true) - $startTime) * 1000);

            // Log the execution
            $log = $agent->logs()->create([
                'payload' => $payload,
                'result' => $result->toArray(),
                'execution_time_ms' => $executionTimeMs,
            ]);

            $agent->update([
                'current_status' => 'idle',
                'last_analysis_at' => now(),
            ]);

            Log::info("Agent execution completed successfully: {$agent->name}", [
                'agent_id' => $agent->id,
                'execution_time_ms' => $executionTimeMs,
            ]);

            AgentExecutionCompleted::dispatch($agent, $result); // Dispatch completed event

            return $result;
        } catch (Throwable $e) {
            $executionTimeMs = (int)((microtime(true) - $startTime) * 1000);

            $agent->logs()->create([
                'payload' => $payload,
                'error' => $e->getMessage(),
                'execution_time_ms' => $executionTimeMs,
            ]);

            $agent->update(['current_status' => 'error']);

            Log::error("Agent execution failed: {$agent->name}", [
                'agent_id' => $agent->id,
                'error' => $e->getMessage(),
            ]);

            AgentExecutionFailed::dispatch($agent, $e->getMessage()); // Dispatch failed event

            return OutputAgentResultData::failed(
                agent: $agent,
                error: $e->getMessage(),
                executionTimeMs: $executionTimeMs
            );
        }
    }
}
