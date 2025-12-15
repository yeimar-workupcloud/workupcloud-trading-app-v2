<?php

declare(strict_types=1);

namespace App\Domains\Shared\Support;

use Closure;
use Illuminate\Database\Eloquent\Builder;

final class CustomQueryBuilder
{
    /**
     * Create a new JsonApiQueryBuilder instance.
     * Through this method we can add the jsonPaginate method to the QueryBuilder class
     */
    public function jsonPaginate(): Closure
    {
        return function () {
            /** @var Builder $this */
            // Support both JSON:API format (page[number], page[size]) and Laravel format (page, per_page)
            $perPage = request('page.size', request('per_page', 15));
            $page = request('page.number', request('page', 1));

            return $this->paginate(
                $perPage,
                $columns = ['*'],
                $pageName = 'page',
                $page
            );
        };
    }
}
