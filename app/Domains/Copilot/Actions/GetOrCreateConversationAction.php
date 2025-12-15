<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Identity\User\Models\User;

final class GetOrCreateConversationAction
{
    public function execute(
        User    $user,
        ?string $conversationId = null,
        ?string $message = null,
        ?string $ticker = null,
        string  $contextMode = 'general'
    ): ConversationData
    {
        // If conversation ID provided, return existing
        if ($conversationId) {
            $conversation = Conversation::where('id', $conversationId)
                ->where('user_id', $user->id)
                ->firstOrFail();

            return ConversationData::fromModel($conversation);
        }

        // Create new conversation
        $title = $this->generateTitle($message, $ticker);

        $conversation = Conversation::create([
            'user_id' => $user->id,
            'title' => $title,
            'context_ticker' => $ticker,
            'metadata' => [
                'context_mode' => $contextMode,
                'initial_message' => $message ? mb_substr($message, 0, 100) : null,
            ],
            'last_activity_at' => now(),
        ]);

        return ConversationData::fromModel($conversation);
    }

    private function generateTitle(?string $message, ?string $ticker): string
    {
        if ($ticker) {
            return "Analysis for {$ticker}";
        }

        if ($message) {
            return mb_substr($message, 0, 50) . (mb_strlen($message) > 50 ? '...' : '');
        }

        return 'New Conversation';
    }
}
