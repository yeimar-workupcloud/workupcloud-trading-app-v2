<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Insights\Models\Insight;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Insight>
 */
final class AnalysisFactory extends Factory
{
    protected $model = Insight::class;

    public function definition(): array
    {
        return [
            'symbol' => $this->faker->randomElement(['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN']),
            'query_topic' => $this->faker->optional()->sentence(),
            'time_range' => $this->faker->randomElement(['24h', '1w', '1m']),
            'model_used' => $this->faker->randomElement(['sonar-pro', 'sonar', 'llama-3.1-sonar-large-128k-online']),
            'status' => 'completed',
            'executive_summary' => [
                'sentiment' => $this->faker->randomElement(['positive', 'negative', 'neutral']),
                'key_drivers' => [
                    $this->faker->sentence(),
                    $this->faker->sentence(),
                ],
            ],
            'market_analysis' => [
                'sentiment' => $this->faker->randomElement(['bullish', 'bearish', 'neutral']),
                'risks' => [
                    $this->faker->sentence(),
                ],
                'opportunities' => [
                    $this->faker->sentence(),
                ],
            ],
            'news_items' => [],
            'insights_recommendations' => [
                'key_takeaways' => [
                    $this->faker->sentence(),
                ],
            ],
            'citations' => [],
            'search_results' => [],
        ];
    }

    public function withSymbol(string $symbol): static
    {
        return $this->state(fn (array $attributes): array => [
            'symbol' => mb_strtoupper($symbol),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'pending',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'completed',
        ]);
    }
}
