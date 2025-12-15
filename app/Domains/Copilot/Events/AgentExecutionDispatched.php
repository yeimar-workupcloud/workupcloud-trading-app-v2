<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Events;

use App\Domains\Copilot\Models\Agent;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AgentExecutionDispatched implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Agent $agent,
        public array $payload
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('agents.' . $this->agent->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'status' => 'queued',
            'agent_id' => $this->agent->id,
            'agent_name' => $this->agent->name,
            'message' => 'Agent execution dispatched to queue',
            '_links' => [
                'agent' => url("/api/v1/copilot/agents/{$this->agent->id}"),
                'logs' => url("/api/v1/copilot/agents/{$this->agent->id}/logs"),
            ],
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
