<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\JobProgress;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\QueryBuilder;

final class ListJobProgressAction
{
    public function execute(): LengthAwarePaginator
    {
        return QueryBuilder::for(JobProgress::class)
            ->allowedFilters(['type', 'status'])
            ->allowedSorts(['created_at', 'updated_at', 'started_at', 'completed_at'])
            ->defaultSort('-created_at')
            ->jsonPaginate();
    }
}
