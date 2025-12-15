<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Models\Agent;
use App\Domains\Shared\Contracts\ResultDataContract;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Result DTO for agent execution output.
 */
final readonly class OutputAgentResultData implements ResultDataContract, Arrayable
{
    public function __construct(
        public ?string $agent_id,
        public ?string $agent_name,
        public string $status, // 'success', 'failed', 'partial'
        public array $data,
        public array $meta = [],
        public ?string $error = null,
        public ?int $execution_time_ms = null,
        public ?Carbon $timestamp = null,
    ) {}

    public static function success(
        ?Agent $agent,
        array $data,
        array $meta = [],
        ?int $executionTimeMs = null
    ): self {
        return new self(
            agent_id: $agent?->id,
            agent_name: $agent?->name,
            status: 'success',
            data: $data,
            meta: $meta,
            error: null,
            execution_time_ms: $executionTimeMs,
            timestamp: Carbon::now(),
        );
    }

    public static function failed(
        ?Agent $agent,
        string $error,
        ?int $executionTimeMs = null,
        array $meta = []
    ): self {
        return new self(
            agent_id: $agent?->id,
            agent_name: $agent?->name,
            status: 'failed',
            data: [],
            meta: $meta,
            error: $error,
            execution_time_ms: $executionTimeMs,
            timestamp: Carbon::now(),
        );
    }

    public function toArray(): array
    {
        return [
            'agent_id' => $this->agent_id,
            'agent_name' => $this->agent_name,
            'status' => $this->status,
            'data' => $this->data,
            'meta' => $this->meta,
            'error' => $this->error,
            'execution_time_ms' => $this->execution_time_ms,
            'timestamp' => $this->timestamp?->toIso8601String(),
        ];
    }
}
