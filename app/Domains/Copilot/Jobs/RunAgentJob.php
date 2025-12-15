<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Jobs;

use App\Domains\Copilot\Events\AgentExecutionCompleted;
use App\Domains\Copilot\Events\AgentExecutionFailed;
use App\Domains\Copilot\Events\AgentExecutionStarted;
use App\Domains\Copilot\Executors\AgentExecutorFactory;
use App\Domains\Copilot\Models\Agent;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

final class RunAgentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Agent $agent,
        public array $payload
    )
    {
    }

    public function handle(): void
    {
        Log::info("Starting execution for agent: {$this->agent->name}", ['agent_id' => $this->agent->id]);
        AgentExecutionStarted::dispatch($this->agent); // Dispatch started event

        $this->agent->update(['current_status' => 'running']);
        $startTime = microtime(true);

        try {
            $executor = AgentExecutorFactory::make($this->agent->type);
            $result = $executor->run($this->agent, $this->payload);

            $executionTimeMs = (int)((microtime(true) - $startTime) * 1000);

            $this->agent->logs()->create([
                'payload' => $this->payload,
                'result' => $result->toArray(), // Store DTO as array
                'execution_time_ms' => $executionTimeMs,
            ]);

            $this->agent->update(['current_status' => 'idle']);
            Log::info("Agent execution completed successfully: {$this->agent->name}");

            AgentExecutionCompleted::dispatch($this->agent, $result); // Dispatch completed event

        } catch (Throwable $e) {
            $executionTimeMs = (int)((microtime(true) - $startTime) * 1000);

            $this->agent->logs()->create([
                'payload' => $this->payload,
                'error' => $e->getMessage(),
                'execution_time_ms' => $executionTimeMs,
            ]);

            $this->agent->update(['current_status' => 'error']);
            Log::error("Agent execution failed: {$this->agent->name}", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            AgentExecutionFailed::dispatch($this->agent, $e->getMessage()); // Dispatch failed event

            throw $e; // Retry mechanism handled by queue worker if configured
        }
    }
}
