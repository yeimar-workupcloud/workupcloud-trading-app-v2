<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Insights\Models\Insight;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Insight>
 */
final class InsightFactory extends Factory
{
    protected $model = Insight::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'title' => $this->faker->sentence(),
            'body' => $this->faker->paragraphs(3, true),

            'sentiment' => $this->faker->randomElement(['positive', 'negative', 'neutral']),
            'is_pinned' => false,
            'published_at' => null,
            'symbol' => mb_strtoupper($this->faker->lexify('????')),

            'executive_summary' => [
                'overview' => $this->faker->paragraph(),
                'sentiment' => $this->faker->randomElement(['positive', 'negative', 'neutral']),
                'key_drivers' => $this->faker->words(3),
            ],
            'market_analysis' => [
                'sentiment' => $this->faker->randomElement(['bullish', 'bearish', 'neutral']),
                'trends' => $this->faker->sentences(2),
                'risks' => $this->faker->sentences(2),
                'opportunities' => $this->faker->sentences(2),
            ],
            'news_items' => [
                [
                    'headline' => $this->faker->sentence(),
                    'source' => $this->faker->company(),
                    'category' => 'news',
                    'impact_level' => $this->faker->randomElement(['Low', 'Medium', 'High']),
                    'summary' => $this->faker->sentence(),
                ],
            ],
            'insights_recommendations' => [
                'key_takeaways' => $this->faker->sentences(2),
                'tickers_to_watch' => [$this->faker->lexify('????')],
                'market_reactions' => $this->faker->sentences(2),
            ],
            'citations' => [
                $this->faker->url(),
                $this->faker->url(),
            ],
            'search_results' => [
                [
                    'title' => $this->faker->sentence(),
                    'url' => $this->faker->url(),
                    'snippet' => $this->faker->sentence(),
                    'date' => $this->faker->iso8601(),
                    'source' => 'web',
                ],
            ],
            'status' => 'completed',
        ];
    }

    public function completed(): static
    {
        return $this->state(fn(array $attributes): array => [
            'status' => 'completed',
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn(array $attributes): array => [
            'status' => 'pending',
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn(array $attributes): array => [
            'status' => 'failed',
        ]);
    }

    public function withSymbol(string $symbol): static
    {
        return $this->state(fn(array $attributes): array => [
            'symbol' => mb_strtoupper($symbol),
        ]);
    }
}
