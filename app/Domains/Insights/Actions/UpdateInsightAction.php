<?php

declare(strict_types=1);

namespace App\Domains\Insights\Actions;

use App\Domains\Insights\Data\ResultInsightData;
use App\Domains\Insights\Data\UpdateInsightData;
use App\Domains\Insights\Models\Insight;

final class UpdateInsightAction
{
    public function execute(Insight $insight, UpdateInsightData $data): ResultInsightData
    {
        $insight->update($data->toArray());

        return ResultInsightData::fromModel($insight);
    }
}
