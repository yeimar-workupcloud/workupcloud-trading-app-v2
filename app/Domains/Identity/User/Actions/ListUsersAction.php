<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Actions;

use App\Domains\Identity\User\DataTransferObjects\UserData;
use App\Domains\Identity\User\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

final class ListUsersAction
{
    public function execute(): LengthAwarePaginator
    {
        $paginator = QueryBuilder::for(User::class)
            ->allowedFilters([
                AllowedFilter::partial('name'),
                AllowedFilter::exact('email'),
                AllowedFilter::scope('quickSearch'),
            ])
            ->jsonPaginate();

        $paginator->through(fn (User $user) => UserData::fromModel($user));

        return $paginator;
    }
}
