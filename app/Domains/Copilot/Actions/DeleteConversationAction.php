<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Models\Conversation;

final class DeleteConversationAction
{
    public function execute(Conversation $conversation): bool
    {
        // Delete messages first
        $conversation->messages()->delete();

        // Delete conversation
        return $conversation->delete();
    }
}
