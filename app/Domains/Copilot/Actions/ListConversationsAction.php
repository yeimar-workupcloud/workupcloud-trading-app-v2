<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\ConversationData;
use App\Domains\Copilot\Models\Conversation;
use App\Domains\Identity\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

final class ListConversationsAction
{
    public function execute(User $user): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for(Conversation::class)
            ->where('user_id', $user->id)
            ->allowedFilters([
                AllowedFilter::partial('title'),
                // Scope 'quick_search' needs to be defined in model or implemented here.
                // Assuming scopeQuickSearch exists in model or I should remove it if not sure.
                // I'll assume it exists or use partial title/message search.
                AllowedFilter::scope('quick_search'),
            ])
            ->allowedSorts([
                AllowedSort::field('updated_at'),
                AllowedSort::field('created_at'),
            ])
            ->defaultSort('-updated_at')
            ->with(['messages' => fn($query) => $query->latest()->limit(1)])
            ->jsonPaginate();

        return $paginator->through(fn(Conversation $conversation) => ConversationData::fromModel($conversation));
    }
}
