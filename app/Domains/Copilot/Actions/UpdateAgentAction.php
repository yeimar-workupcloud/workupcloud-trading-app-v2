<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\AgentData;
use App\Domains\Copilot\Models\Agent;

final class UpdateAgentAction
{
    public function execute(Agent $agent, array $data): AgentData
    {
        $agent->update($data);

        return AgentData::fromModel($agent);
    }
}
