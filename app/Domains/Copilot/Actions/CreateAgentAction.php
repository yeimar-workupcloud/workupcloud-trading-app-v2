<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\CreateAgentData;
use App\Domains\Copilot\Data\CreateAgentResultData;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Identity\User\Models\User;

final class CreateAgentAction
{
    public function execute(User $user, CreateAgentData $data): CreateAgentResultData
    {
        $agent = Agent::create([
            'user_id' => $user->id,
            ...$data->toArray(),
        ]);

        if (!empty($data->configs)) {
            foreach ($data->configs as $key => $value) {
                $agent->setConfig($key, $value);
            }
        }

        return CreateAgentResultData::from($agent);
    }
}
