<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Copilot\Models\Agent;
use App\Domains\Identity\User\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agent>
 */
final class CopilotAgentFactory extends Factory
{
    protected $model = Agent::class;

    public function definition(): array
    {
        $initialCapital = $this->faker->randomFloat(2, 1000, 100000);
        $currentCapital = $initialCapital + $this->faker->randomFloat(2, -5000, 5000);

        return [
            'user_id' => User::factory(),
            'name' => $this->faker->words(3, true).' Agent',
            'description' => $this->faker->optional()->sentence(),
            'type' => $this->faker->randomElement(['scalper', 'swing', 'trend', 'mean_reversion', 'momentum', 'arbitrage', 'custom']),
            'risk_level' => $this->faker->randomElement(['low', 'medium', 'high']),
            'status' => $this->faker->randomElement(['active', 'paused', 'stopped', 'training']),
            'is_dry_run' => true,
            'strategy_prompt' => $this->faker->optional()->paragraph(),
            'tickers' => $this->faker->randomElements(['AAPL', 'GOOGL', 'MSFT', 'TSLA', 'AMZN'], 2),
            'initial_capital' => $initialCapital,
            'current_capital' => $currentCapital,
            'total_profit' => $currentCapital - $initialCapital,
            'high_water_mark' => max($initialCapital, $currentCapital),
            'trades_count' => $this->faker->numberBetween(0, 100),
            'win_rate' => $this->faker->randomFloat(2, 0, 100),
            'sharpe_ratio' => $this->faker->optional()->randomFloat(4, -2, 3),
            'max_drawdown' => $this->faker->randomFloat(2, 0, 50),
            'last_trade_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
            'last_analysis_at' => $this->faker->optional()->dateTimeBetween('-1 week', 'now'),
        ];
    }

    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes): array => [
            'user_id' => $user->id,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'active',
        ]);
    }

    public function paused(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'paused',
        ]);
    }
}
