<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Data\CreateMessageData;
use App\Domains\Copilot\Data\MessageData;
use App\Domains\Copilot\Models\Conversation;

// Add this use statement

final class SendMessageAction
{
    public function __construct(
        private readonly GetOrCreateConversationAction $getOrCreateConversationAction,
        private readonly ProcessMessageAction          $processMessageAction,
    )
    {
    }

    public function execute(CreateMessageData $data): MessageData
    {
        // Get or create conversation if needed
        if (!$data->copilot_conversation_id) {
            $conversation = $this->getOrCreateConversationAction->execute(
                auth()->user(),
                null,
                $data->content,
                $data->ticker
            );
        } else {
            $conversation = Conversation::findOrFail($data->copilot_conversation_id);
        }

        // Process message using Action
        $assistantMessage = $this->processMessageAction->execute(
            ConversationData::fromModel($conversation),
            $data->content,
            $data->ticker,
            $data->model
        );

        // Update conversation last activity
        $conversation->update(['last_activity_at' => now()]);

        return $assistantMessage;
    }
}
