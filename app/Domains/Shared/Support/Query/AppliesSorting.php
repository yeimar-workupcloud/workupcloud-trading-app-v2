<?php

declare(strict_types=1);

namespace App\Domains\Shared\Support\Query;

use Illuminate\Database\Eloquent\Builder;

trait AppliesSorting
{
    public function scopeSort(Builder $query, ?string $sortBy = null, string $sortDirection = 'asc'): Builder
    {
        if (empty($sortBy)) {
            return $query;
        }

        $direction = in_array(mb_strtolower($sortDirection), ['asc', 'desc']) ? $sortDirection : 'asc';

        return $query->orderBy($sortBy, $direction);
    }
}
