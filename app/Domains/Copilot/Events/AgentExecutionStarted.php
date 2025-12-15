<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Events;

use App\Domains\Copilot\Models\Agent;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AgentExecutionStarted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Agent $agent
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
            'status' => 'running',
            'agent_id' => $this->agent->id,
            'message' => 'Agent execution started',
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
