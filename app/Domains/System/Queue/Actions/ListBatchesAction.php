<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\JobBatch;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

final class ListBatchesAction
{
    public function execute(Request $request)
    {
        return QueryBuilder::for(JobBatch::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::partial('id'),
                AllowedFilter::callback('pending_jobs', fn ($query, $value) => $query->where('pending_jobs', '>', 0)
                ),
                AllowedFilter::callback('failed_jobs', fn ($query, $value) => $query->where('failed_jobs', '>', 0)
                ),
                AllowedFilter::scope('quick_search'),
            ])
            ->allowedSorts([
                AllowedSort::field('created_at'),
                AllowedSort::field('finished_at'),
                AllowedSort::field('name'),
            ])
            ->defaultSort('-created_at')
            ->with(['failedJobs', 'progress'])
            ->jsonPaginate();
    }
}
