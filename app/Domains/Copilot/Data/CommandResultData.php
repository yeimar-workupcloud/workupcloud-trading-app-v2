<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Shared\Contracts\ResultDataContract;
use Carbon\Carbon;

/**
 * Result DTO for copilot command execution.
 */
final readonly class CommandResultData implements ResultDataContract
{
    public function __construct(
        public string  $command,
        public string  $status,
        public array   $result,
        public int     $execution_time_ms,
        public ?string $error = null,
        public ?Carbon $executed_at = null,
    )
    {
    }

    public static function success(
        string $command,
        array  $result,
        int    $executionTimeMs
    ): self
    {
        return new self(
            command: $command,
            status: 'executed',
            result: $result,
            execution_time_ms: $executionTimeMs,
            error: null,
            executed_at: Carbon::now(),
        );
    }

    public static function failed(
        string $command,
        string $error,
        int    $executionTimeMs
    ): self
    {
        return new self(
            command: $command,
            status: 'failed',
            result: [],
            execution_time_ms: $executionTimeMs,
            error: $error,
            executed_at: Carbon::now(),
        );
    }

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'command' => $this->command,
            'result' => $this->result,
            'execution_time_ms' => $this->execution_time_ms,
            'error' => $this->error,
            'executed_at' => $this->executed_at?->toIso8601String(),
        ];
    }
}
