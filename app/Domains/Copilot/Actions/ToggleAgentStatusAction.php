<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\AgentData;
use App\Domains\Copilot\Models\Agent;

final class ToggleAgentStatusAction
{
    public function execute(Agent $agent): AgentData
    {
        $agent->update([
            'status' => $agent->status === 'active' ? 'paused' : 'active',
        ]);

        return AgentData::fromModel($agent);
    }
}
