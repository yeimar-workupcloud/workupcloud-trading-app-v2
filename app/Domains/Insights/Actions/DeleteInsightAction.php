<?php

declare(strict_types=1);

namespace App\Domains\Insights\Actions;

use App\Domains\Insights\Models\Insight;

final class DeleteInsightAction
{
    public function execute(Insight $insight): bool
    {
        return $insight->delete();
    }
}
