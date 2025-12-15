<?php

declare(strict_types=1);

namespace App\Domains\Insights\Http\Controllers;

use App\Domains\Copilot\Data\OutputAgentResultData;
use App\Domains\Insights\Actions\DeleteInsightAction;
use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Actions\ListInsightsAction;
use App\Domains\Insights\Actions\UpdateInsightAction;
use App\Domains\Insights\Docs\InsightsControllerDoc;
use App\Domains\Insights\Http\Requests\IndexInsightsRequest;
use App\Domains\Insights\Http\Requests\StoreInsightRequest;
use App\Domains\Insights\Http\Requests\UpdateInsightRequest;
use App\Domains\Insights\Http\Resources\InsightResource;
use App\Domains\Insights\Models\Insight;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Domains\Tickers\Actions\GenerateTickerSummaryAction;
use App\Domains\Tickers\Http\Requests\GenerateSummaryRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

final class InsightController extends Controller
{
    use FormatsApiResponses;
    use InsightsControllerDoc;

    public function index(IndexInsightsRequest $request, ListInsightsAction $action): JsonResponse
    {
        $insights = $action->execute();

        return $this->successResponse($insights);
    }

    public function store(StoreInsightRequest $request, GenerateInsightAction $action): JsonResponse
    {
        $result = $action->execute($request->toData());
        $message = 'Insight generated successfully.';
        $statusCode = $result->status === 'completed' ? 200 : 202;

        return $this->successResponse($result, $message, $statusCode);
    }

    public function show(Insight $insight): JsonResponse
    {
        return $this->successResponse(new InsightResource($insight), 'Insight retrieved successfully');
    }

    public function update(UpdateInsightRequest $request, Insight $insight, UpdateInsightAction $action): JsonResponse
    {
        $updatedInsight = $action->execute($insight, $request->toData());

        return $this->successResponse(new InsightResource($updatedInsight), 'Insight updated successfully');
    }

    public function destroy(Insight $insight, DeleteInsightAction $action): JsonResponse
    {
        $action->execute($insight);

        return $this->successResponse(null, 'Insight deleted successfully', 204);
    }

    public function summary(string $symbol, GenerateSummaryRequest $request, GenerateTickerSummaryAction $action): JsonResponse
    {
        $summary = $action->execute(
            symbol: $symbol,
            timeRange: $request->validated('time_range', '24h'),
            model: $request->validated('model', 'sonar-pro'),
            includeNews: $request->validated('include_news', true),
            maxLength: $request->validated('max_length', 200)
        );

        return $this->successResponse($summary, 'Ticker summary generated successfully');
    }

    public function ticker(string $ticker, IndexInsightsRequest $request, ListInsightsAction $action): JsonResponse
    {
        $insights = $action->execute($ticker);

        return $this->successResponse($insights);
    }
}
