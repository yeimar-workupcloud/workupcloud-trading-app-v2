<?php

declare(strict_types=1);

namespace App\Domains\News\Actions;

use App\Domains\News\Data\NewsData; // Add this use statement
use App\Domains\News\Models\News;
use Illuminate\Support\Collection; // Add this use statement

final class GetNewsForTickersAction
{
    public function execute(array $symbols, int $days = 7, int $limit = 100): Collection
    {
        $newsCollection = News::with('tickers')
            ->whereHas('tickers', function ($query) use ($symbols) {
                $query->whereIn('symbol', $symbols);
            })
            ->recent($days)
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();

        return $newsCollection->map(fn (News $news) => NewsData::fromModel($news));
    }
}
