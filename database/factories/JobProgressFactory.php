<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\System\Queue\Models\JobProgress;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobProgress>
 */
final class JobProgressFactory extends Factory
{
    protected $model = JobProgress::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['update_prices', 'fetch_news', 'check_alerts'];
        $statuses = ['pending', 'processing', 'completed', 'failed'];

        return [
            'type' => $this->faker->randomElement($types),
            'progress' => $this->faker->numberBetween(0, 100),
            'status' => $this->faker->randomElement($statuses),
            'metadata' => [
                'symbols' => $this->faker->randomElements(['AAPL', 'GOOGL', 'MSFT', 'TSLA'], 2),
                'processed' => $this->faker->numberBetween(0, 10),
                'total' => $this->faker->numberBetween(5, 20),
            ],
            'error_message' => $this->faker->optional(0.2)->sentence(),
            'started_at' => $this->faker->optional(0.8)->dateTimeBetween('-1 hour', 'now'),
            'completed_at' => $this->faker->optional(0.6)->dateTimeBetween('-30 minutes', 'now'),
        ];
    }

    /**
     * Create a pending job
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'pending',
            'progress' => 0,
            'started_at' => null,
            'completed_at' => null,
        ]);
    }

    /**
     * Create a processing job
     */
    public function processing(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'processing',
            'progress' => $this->faker->numberBetween(1, 99),
            'started_at' => $this->faker->dateTimeBetween('-1 hour', 'now'),
            'completed_at' => null,
        ]);
    }

    /**
     * Create a completed job
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'completed',
            'progress' => 100,
            'started_at' => $this->faker->dateTimeBetween('-1 hour', '-30 minutes'),
            'completed_at' => $this->faker->dateTimeBetween('-30 minutes', 'now'),
        ]);
    }

    /**
     * Create a failed job
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'failed',
            'progress' => $this->faker->numberBetween(0, 99),
            'error_message' => $this->faker->sentence(),
            'started_at' => $this->faker->dateTimeBetween('-1 hour', '-30 minutes'),
            'completed_at' => $this->faker->dateTimeBetween('-30 minutes', 'now'),
        ]);
    }

    /**
     * Create an update prices job
     */
    public function updatePrices(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'update_prices',
            'metadata' => [
                'symbols' => ['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN'],
                'processed' => $this->faker->numberBetween(0, 5),
                'total' => 5,
            ],
        ]);
    }

    /**
     * Create a fetch news job
     */
    public function fetchNews(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'fetch_news',
            'metadata' => [
                'symbol' => $this->faker->randomElement(['AAPL', 'GOOGL', 'MSFT']),
                'articles_processed' => $this->faker->numberBetween(0, 10),
                'total_articles' => $this->faker->numberBetween(5, 15),
            ],
        ]);
    }

    /**
     * Create a check alerts job
     */
    public function checkAlerts(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => 'check_alerts',
            'metadata' => [
                'alerts_checked' => $this->faker->numberBetween(0, 20),
                'total_alerts' => $this->faker->numberBetween(10, 30),
                'triggered_count' => $this->faker->numberBetween(0, 5),
            ],
        ]);
    }
}
