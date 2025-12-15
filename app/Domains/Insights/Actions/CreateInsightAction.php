<?php

declare(strict_types=1);

namespace App\Domains\Insights\Actions;

use App\Domains\Insights\Data\ManualInsightData;
use App\Domains\Insights\Data\ResultInsightData;
use App\Domains\Insights\Models\Insight;

// Added this use statement for the new return type

final class CreateInsightAction
{
    public function execute(ManualInsightData $data): ResultInsightData
    {
        $insight = Insight::create([
            ...$data->toArray(),
            'user_id' => auth()->id(),
        ]);

        // Assuming InsightData can be created from an Insight model,
        // or that the user intended to return the model wrapped in a DTO.
        // This line is added to ensure syntactic correctness given the return type hint.
        return ResultInsightData::from($insight);
    }
}
