<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Models\Agent;
use App\Domains\Shared\Contracts\ResultDataContract;
use Carbon\Carbon;

/**
 * Result DTO for agent execution operations.
 */
final readonly class ExecuteAgentResultData implements ResultDataContract
{
    public function __construct(
        public string  $agent_id,
        public string  $agent_name,
        public string  $status,
        public array   $result,
        public int     $execution_time_ms,
        public ?string $log_id = null,
        public ?string $error = null,
        public ?Carbon $executed_at = null,
    )
    {
    }

    public static function success(
        Agent   $agent,
        array   $result,
        int     $executionTimeMs,
        ?string $logId = null
    ): self
    {
        return new self(
            agent_id: $agent->id,
            agent_name: $agent->name,
            status: 'success',
            result: $result,
            execution_time_ms: $executionTimeMs,
            log_id: $logId,
            error: null,
            executed_at: Carbon::now(),
        );
    }

    public static function failed(
        Agent  $agent,
        string $error,
        int    $executionTimeMs
    ): self
    {
        return new self(
            agent_id: $agent->id,
            agent_name: $agent->name,
            status: 'failed',
            result: [],
            execution_time_ms: $executionTimeMs,
            log_id: null,
            error: $error,
            executed_at: Carbon::now(),
        );
    }

    public function toArray(): array
    {
        return [
            'agent_id' => $this->agent_id,
            'agent_name' => $this->agent_name,
            'status' => $this->status,
            'result' => $this->result,
            'execution_time_ms' => $this->execution_time_ms,
            'log_id' => $this->log_id,
            'error' => $this->error,
            'executed_at' => $this->executed_at?->toIso8601String(),
        ];
    }
}
