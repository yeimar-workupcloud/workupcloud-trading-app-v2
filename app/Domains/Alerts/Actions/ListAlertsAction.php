<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Actions;

use App\Domains\Alerts\Data\AlertData;
use App\Domains\Alerts\Models\Alert;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ListAlertsAction
{
    public function execute(?string $userId = null): LengthAwarePaginator
    {
        $query = Alert::query();

        if ($userId) {
            $query->where('user_id', $userId);
        }

        $paginator = QueryBuilder::for($query)
            ->allowedFilters([
                AllowedFilter::exact('watchlist_id'),
                AllowedFilter::exact('ticker_id'),
                AllowedFilter::exact('status'),
                AllowedFilter::exact('notification_type'),
                AllowedFilter::partial('condition'),
            ])
            ->allowedSorts([
                'created_at',
                'updated_at',
                'status',
            ])
            ->allowedIncludes([
                'ticker',
                'watchlist',
            ])
            ->defaultSort('-created_at')
            ->jsonPaginate();

        return $paginator->through(fn (Alert $alert) => AlertData::fromModel($alert));
    }
}
