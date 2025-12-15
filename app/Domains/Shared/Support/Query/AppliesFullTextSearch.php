<?php

declare(strict_types=1);

namespace App\Domains\Shared\Support\Query;

use Illuminate\Database\Eloquent\Builder;

trait AppliesFullTextSearch
{
    public function scopeFullTextSearch(Builder $query, string $term, array $columns): Builder
    {
        return $query->whereRaw(
            "to_tsvector('english', ".implode(" || ' ' || ", $columns).") @@ plainto_tsquery('english', ?)",
            [$term]
        );
    }
}
