<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Data\CreateConversationData;
use App\Domains\Copilot\Models\Conversation;

class CreateConversationAction
{
    public function execute(CreateConversationData $data): ConversationData
    {
        $conversation = Conversation::create([
            'user_id' => $data->user_id,
            'title' => $data->title,
            'context_ticker' => $data->context_ticker,
            'metadata' => $data->metadata,
            'last_activity_at' => now(),
        ]);

        return ConversationData::fromModel($conversation);
    }
}
