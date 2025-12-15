<?php

declare(strict_types=1);

namespace App\Domains\News\Actions;

use App\Domains\News\Data\NewsData; // Add this use statement
use App\Domains\News\Models\News;
use Illuminate\Support\Collection; // Add this use statement

final class GetGeneralNewsAction
{
    public function execute(int $limit = 20): Collection
    {
        $newsCollection = News::with('tickers')
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();

        return $newsCollection->map(fn (News $news) => NewsData::fromModel($news));
    }
}
