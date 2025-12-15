<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\AgentData;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Identity\User\Models\User;

final class GetAgentAction
{
    public function execute(User $user, string $agentId): AgentData
    {
        /** @var Agent $agent */
        $agent = Agent::where('user_id', $user->id)
            ->where('id', $agentId)
            ->firstOrFail();

        return AgentData::fromModel($agent);
    }
}
