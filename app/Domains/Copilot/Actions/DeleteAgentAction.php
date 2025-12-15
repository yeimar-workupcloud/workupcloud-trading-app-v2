<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Models\Agent;

final class DeleteAgentAction
{
    public function execute(Agent $agent): void
    {
        $agent->delete();
    }
}
