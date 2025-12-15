<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Tickers\Models\Ticker;
use App\Models\News\News;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\News\News>
 */
final class NewsFactory extends Factory
{
    protected $model = News::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $sources = [
            'Reuters',
            'Bloomberg',
            'MarketWatch',
            'CNBC',
            'Yahoo Finance',
            'Financial Times',
            'Wall Street Journal',
            'Seeking Alpha',
        ];

        $titles = [
            'Company reports strong quarterly earnings',
            'New product launch drives investor interest',
            'Market volatility affects stock performance',
            'Analyst upgrades stock rating',
            'Company announces strategic partnership',
            'Regulatory changes impact industry',
            'CEO comments on future growth plans',
            'Competition heats up in the market',
        ];

        return [
            'ticker_id' => Ticker::factory(),
            'title' => $this->faker->randomElement($titles),
            'summary' => $this->faker->paragraph(3),
            'source' => $this->faker->randomElement($sources),
            'url' => $this->faker->url(),
            'sentiment_score' => $this->faker->randomFloat(2, -1, 1),
            'published_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
        ];
    }

    /**
     * Create news for a specific ticker
     */
    public function forTicker(Ticker $ticker): static
    {
        return $this->state(fn (array $attributes): array => [
            'ticker_id' => $ticker->id,
        ]);
    }

    /**
     * Create news for a specific ticker (alias for forTicker)
     */
    public function forStock(Ticker $ticker): static
    {
        return $this->forTicker($ticker);
    }

    /**
     * Create positive sentiment news
     */
    public function positiveSentiment(): static
    {
        return $this->state(fn (array $attributes): array => [
            'sentiment_score' => $this->faker->randomFloat(2, 0.1, 1),
        ]);
    }

    /**
     * Create negative sentiment news
     */
    public function negativeSentiment(): static
    {
        return $this->state(fn (array $attributes): array => [
            'sentiment_score' => $this->faker->randomFloat(2, -1, -0.1),
        ]);
    }

    /**
     * Create neutral sentiment news
     */
    public function neutralSentiment(): static
    {
        return $this->state(fn (array $attributes): array => [
            'sentiment_score' => $this->faker->randomFloat(2, -0.1, 0.1),
        ]);
    }

    /**
     * Create recent news
     */
    public function recent(): static
    {
        return $this->state(fn (array $attributes): array => [
            'published_at' => $this->faker->dateTimeBetween('-3 days', 'now'),
        ]);
    }
}
