<?php

declare(strict_types=1);

namespace App\Domains\Shared\Traits;

trait AppliesFullTextSearch
{
    public function scopeFullTextSearch($query, string $term): void
    {
        $query->whereRaw("to_tsvector('english', title) @@ plainto_tsquery('english', ?)", [$term]);
    }
}
