<?php

declare(strict_types=1);

namespace App\Domains\News\Actions;

use App\Domains\News\Data\NewsData;
use App\Domains\News\Models\News;

final class GetNewsAction
{
    public function execute(string $id): NewsData
    {
        $news = News::findOrFail($id);

        return NewsData::fromModel($news);
    }
}
