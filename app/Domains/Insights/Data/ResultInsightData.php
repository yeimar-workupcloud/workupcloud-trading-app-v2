<?php

declare(strict_types=1);

namespace App\Domains\Insights\Data;

use App\Domains\Insights\Models\Insight;
use App\Domains\Shared\Contracts\ModelDataContract;

final readonly class ResultInsightData implements ModelDataContract
{
    public function __construct(
        public string $id,
        public string $title,
        public string $body,
        public ?string $sentiment,
        public bool $is_pinned,
        public ?string $published_at,
        public string $user_id,
        public ?string $symbol = null,
        public string $status = 'pending',
        public ?InsightSummaryData $summary = null,
        public ?InsightAnalysisData $analysis = null,
        public ?InsightRecommendationsData $recommendations = null,
        public ?InsightNewsData $news = null,
        public ?InsightSourcesData $sources = null,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {}

    public static function from(Insight $insight): self
    {
        return self::fromModel($insight);
    }

    public static function fromModel(Insight $insight): self
    {
        $summary = $insight->executive_summary ?? [];
        $analysis = $insight->market_analysis ?? [];
        $recommendations = $insight->insights_recommendations ?? [];
        $newsItems = $insight->news_items ?? [];
        $citations = $insight->citations ?? [];
        $searchResults = $insight->search_results ?? [];

        return new self(
            id: $insight->id,
            title: $insight->title ?? '',
            body: $insight->body ?? '',
            sentiment: $insight->sentiment,
            is_pinned: $insight->is_pinned ?? false,
            published_at: $insight->published_at?->toISOString(),
            user_id: $insight->user_id ?? '',
            symbol: $insight->symbol,
            status: $insight->status ?? 'pending',
            summary: !empty($summary) ? InsightSummaryData::fromArray([
                'overview' => $summary['overview'] ?? null,
                'sentiment' => [
                    'value' => is_array($summary['sentiment'] ?? null) ? ($summary['sentiment']['value'] ?? 'neutral') : ($summary['sentiment'] ?? 'neutral'),
                    'confidence' => is_array($summary['sentiment'] ?? null) ? ($summary['sentiment']['confidence'] ?? 'medium') : self::calculateSentimentConfidence($summary),
                ],
                'key_drivers' => $summary['key_drivers'] ?? [],
            ]) : null,
            analysis: !empty($analysis) ? InsightAnalysisData::fromArray([
                'sentiment' => [
                    'value' => is_array($analysis['sentiment'] ?? null) ? ($analysis['sentiment']['value'] ?? 'neutral') : ($analysis['sentiment'] ?? 'neutral'),
                    'trend' => self::determineTrend($analysis),
                ],
                'trends' => $analysis['trends'] ?? [],
            ]) : null,
            recommendations: !empty($recommendations) ? InsightRecommendationsData::fromArray([
                'details' => $recommendations['details'] ?? [],
                'key_takeaways' => $recommendations['key_takeaways'] ?? [],
            ]) : null,
            news: !empty($newsItems) ? InsightNewsData::fromArray([
                'items' => self::mapNewsItems($newsItems),
                'count' => count($newsItems),
                'high_impact_count' => count(array_filter(
                    $newsItems,
                    fn($item) => ($item['impact']['is_high'] ?? false) ||
                        strtoupper($item['impact']['level'] ?? '') === 'HIGH' ||
                        strtoupper($item['impact_level'] ?? '') === 'HIGH' // Fallback
                )),
            ]) : null,
            sources: (!empty($citations) || !empty($searchResults)) ? InsightSourcesData::fromArray([
                'citations' => array_map(fn($url) => is_array($url) ? $url : ['url' => $url, 'type' => 'citation'], $citations), // Handle if already structured
                'search_results' => array_map(fn($res) => [
                    'title' => $res['title'] ?? null,
                    'url' => $res['url'] ?? null,
                    'snippet' => $res['snippet'] ?? null,
                    'date' => $res['date'] ?? null,
                    'source' => $res['source'] ?? 'web',
                ], $searchResults),
            ]) : null,
            created_at: $insight->created_at?->toISOString(),
            updated_at: $insight->updated_at?->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'object' => 'insight',
            'title' => $this->title,
            'body' => $this->body,
            'sentiment' => $this->sentiment,
            'is_pinned' => $this->is_pinned,
            'published_at' => $this->published_at,
            'user_id' => $this->user_id,
            'symbol' => $this->symbol,
            'status' => $this->status,
            'summary' => $this->summary?->toArray(),
            'analysis' => $this->analysis?->toArray(),
            'recommendations' => $this->recommendations?->toArray(),
            'news' => $this->news?->toArray(),
            'sources' => $this->sources?->toArray(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    private static function calculateSentimentConfidence(array $summary): string
    {
        $hasOverview = ! empty($summary['overview']);
        $hasDrivers = ! empty($summary['key_drivers']);
        $hasSentiment = ! empty($summary['sentiment']);

        $score = ($hasOverview ? 1 : 0) + ($hasDrivers ? 1 : 0) + ($hasSentiment ? 1 : 0);

        return match ($score) {
            3 => 'high',
            2 => 'medium',
            default => 'low',
        };
    }

    private static function determineTrend(array $analysis): string
    {
        $sentimentData = $analysis['sentiment'] ?? 'neutral';

        // If explicitly provided in the data, use it
        if (is_array($sentimentData) && !empty($sentimentData['trend'])) {
            return $sentimentData['trend'];
        }

        // Otherwise try to determine from value
        $sentimentValue = is_array($sentimentData) ? ($sentimentData['value'] ?? 'neutral') : $sentimentData;
        $sentiment = is_string($sentimentValue) ? mb_strtolower($sentimentValue) : 'neutral';

        return match ($sentiment) {
            'bullish' => 'upward',
            'bearish' => 'downward',
            default => 'neutral',
        };
    }

    private static function mapNewsItems(array $items): array
    {
        return array_map(static fn($item) => [
            'headline' => $item['headline'] ?? null,
            'source' => [
                'name' => $item['source']['name'] ?? $item['source'] ?? 'Unknown',
                'category' => $item['source']['category'] ?? $item['category'] ?? null,
            ],
            'impact' => [
                'level' => $item['impact']['level'] ?? $item['impact_level'] ?? 'Medium',
                'is_high' => $item['impact']['is_high'] ?? ($item['impact']['level'] ?? '') === 'High' || ($item['impact_level'] ?? '') === 'High',
            ],
            'summary' => $item['summary'] ?? null,
        ], $items);
    }
}
