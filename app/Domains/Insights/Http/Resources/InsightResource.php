<?php

declare(strict_types=1);

namespace App\Domains\Insights\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class InsightResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     * Professional structure inspired by Stripe, GitHub, and other enterprise APIs.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            // Core identification
            'id' => $this->id,
            'object' => 'insight',
            'type' => 'analysis',

            // Ticker information
            'ticker' => [
                'symbol' => $this->symbol,
            ],

            // Status and lifecycle
            'status' => [
                'current' => $this->status,
                'is_completed' => $this->status === 'completed',
                'is_failed' => $this->status === 'failed',
            ],

            // Executive summary (high-level overview)
            'summary' => $this->buildSummary(),

            // Market analysis (detailed market insights)
            'analysis' => $this->buildAnalysis(),

            // Actionable insights and recommendations
            'recommendations' => $this->buildRecommendations(),

            // News and media coverage
            'news' => $this->buildNews(),

            // Sources and citations
            'sources' => $this->buildSources(),

            // Metadata
            'metadata' => $this->buildMetadata(),

            // HATEOAS links
            '_links' => $this->buildLinks(),
        ];
    }
    private function buildSummary(): ?array
    {
        return $this->executive_summary;
    }

    private function buildAnalysis(): ?array
    {
        return $this->market_analysis;
    }

    private function buildRecommendations(): ?array
    {
        return $this->insights_recommendations;
    }

    private function buildNews(): ?array
    {
        return [
            'items' => $this->news_items ?? [],
            'count' => count($this->news_items ?? []),
        ];
    }

    private function buildSources(): ?array
    {
        return [
            'citations' => $this->citations ?? [],
            'search_results' => $this->search_results ?? [],
        ];
    }

    private function buildMetadata(): array
    {
        return [
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'published_at' => $this->published_at?->toISOString(),
            'is_pinned' => (bool) $this->is_pinned,
            'sentiment' => $this->sentiment,
        ];
    }

    private function buildLinks(): array
    {
        return [
            'self' => route('api.v1.insights.show', ['insight' => $this->id]),
        ];
    }
}
