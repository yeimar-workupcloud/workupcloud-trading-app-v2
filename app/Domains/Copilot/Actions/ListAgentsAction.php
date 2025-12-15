<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\AgentData;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Identity\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ListAgentsAction
{
    public function execute(User $user): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for(Agent::class)
            ->with('configurations')
            ->where('user_id', $user->id)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::partial('description'),
                AllowedFilter::exact('type'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('is_dry_run'),
            ])
            ->allowedSorts([
                'name',
                'created_at',
                'updated_at',
                'current_capital',
                'total_profit',
            ])
            ->defaultSort('-created_at')
            ->jsonPaginate();

        return $paginator->through(fn(Agent $agent) => AgentData::fromModel($agent));
    }
}
