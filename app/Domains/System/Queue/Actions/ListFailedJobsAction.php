<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\FailedJob;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

final class ListFailedJobsAction
{
    public function execute(Request $request)
    {
        return QueryBuilder::for(FailedJob::class)
            ->allowedFilters([
                AllowedFilter::exact('queue'),
                AllowedFilter::partial('exception'),
                AllowedFilter::partial('uuid'),
                AllowedFilter::scope('quick_search'),
            ])
            ->allowedSorts([
                AllowedSort::field('failed_at'),
                AllowedSort::field('queue'),
            ])
            ->defaultSort('-failed_at')
            ->jsonPaginate();
    }
}
