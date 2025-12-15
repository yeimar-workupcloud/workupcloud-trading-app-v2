<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\MessageData;
use App\Domains\Copilot\Models\Message;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\QueryBuilder;

// Add this use statement

final class ListMessagesAction
{
    public function execute(string $conversation_id): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for(Message::class)
            ->where('copilot_conversation_id', $conversation_id)
            ->defaultSort('created_at')
            ->jsonPaginate();

        return $paginator->through(fn(Message $message) => MessageData::fromModel($message));
    }
}
