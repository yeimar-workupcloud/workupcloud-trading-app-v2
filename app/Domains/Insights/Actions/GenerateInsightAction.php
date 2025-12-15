<?php

declare(strict_types=1);

namespace App\Domains\Insights\Actions;

use App\Domains\Copilot\Actions\ExecuteAgentAction;
use App\Domains\Copilot\Enums\AgentType;
use App\Domains\Copilot\Models\Agent;
use App\Domains\Insights\Data\ResultInsightData;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Insights\Models\Insight;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GenerateInsightAction
{
    public function __construct(
        private readonly ExecuteAgentAction $executeAgentAction,
    ) {}

    public function execute(StoreInsightData $data, bool $async = false): ResultInsightData
    {
        /** @var Agent|null $agent */
        $agent = Agent::where('type', AgentType::MARKET_RESEARCHER)
            ->where('user_id', Auth::id())
            ->first();

        abort_if(! $agent, 404, 'Market Researcher agent not found or not active for this user.');

        $payload = array_merge($data->context ?? [], [
            'symbol' => $data->symbol,
        ]);

        // Delegate to ExecuteAgentAction
        $agentResult = $this->executeAgentAction->execute(
            agent: $agent,
            payload: $payload,
            async: $async
        );

        $insight = Insight::create([
            'symbol' => Str::upper($data->symbol),
            'title' => $agentResult->data['title'] ?? "{$data->symbol} Market Analysis",
            'body' => $agentResult->data['body'] ?? "Analysis for {$data->symbol}",
            'executive_summary' => $agentResult->data['summary'] ?? null,
            'market_analysis' => $agentResult->data['analysis'] ?? null,
            'news_items' => $agentResult->data['news']['items'] ?? [],
            'insights_recommendations' => $agentResult->data['recommendations'] ?? [],
            'citations' => $agentResult->data['sources']['citations'] ?? [],
            'search_results' => $agentResult->data['sources']['search_results'] ?? [],
            'sentiment' => $agentResult->data['analysis']['sentiment']['value'] ?? $agentResult->data['summary']['sentiment']['value'] ?? null,
            'status' => 'completed',
            'user_id' => Auth::id(),
        ]);

        return ResultInsightData::fromModel($insight);
    }
}
