<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Tickers\Models\Ticker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticker>
 */
final class TickerFactory extends Factory
{
    protected $model = Ticker::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $symbols = ['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN', 'META', 'NVDA', 'NFLX', 'AMD', 'INTC'];
        $exchanges = ['NASDAQ', 'NYSE', 'AMEX'];

        // Generate a truly unique symbol by appending a random string
        $baseSymbol = $this->faker->randomElement($symbols);
        $uniqueSuffix = $this->faker->unique()->bothify('?##');
        $symbol = $baseSymbol.$uniqueSuffix;

        return [
            'symbol' => $symbol,
            'name' => $this->faker->company(),
            'exchange' => $this->faker->randomElement($exchanges),
            'current_price' => $this->faker->randomFloat(2, 10, 500),
            'change_percent' => $this->faker->randomFloat(2, -10, 10),
            'last_updated' => $this->faker->dateTimeBetween('-1 hour', 'now'),
        ];
    }

    /**
     * Create a ticker with a specific symbol
     */
    public function withSymbol(string $symbol): static
    {
        return $this->state(fn (array $attributes): array => [
            'symbol' => mb_strtoupper($symbol),
        ]);
    }

    /**
     * Create a ticker with positive change
     */
    public function positiveChange(): static
    {
        return $this->state(fn (array $attributes): array => [
            'change_percent' => $this->faker->randomFloat(2, 0.1, 10),
        ]);
    }

    /**
     * Create a ticker with negative change
     */
    public function negativeChange(): static
    {
        return $this->state(fn (array $attributes): array => [
            'change_percent' => $this->faker->randomFloat(2, -10, -0.1),
        ]);
    }
}
