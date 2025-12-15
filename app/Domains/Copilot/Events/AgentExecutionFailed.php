<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Events;

use App\Domains\Copilot\Models\Agent;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AgentExecutionFailed implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Agent $agent,
        public string $error
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel('agents.' . $this->agent->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'status' => 'failed',
            'agent_id' => $this->agent->id,
            'error' => $this->error,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
