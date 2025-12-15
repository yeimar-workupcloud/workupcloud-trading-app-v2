<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Alerts\Enums\AlertNotificationType;
use App\Domains\Alerts\Enums\AlertStatus;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alert>
 */
final class AlertFactory extends Factory
{
    protected $model = Alert::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'watchlist_id' => null,
            'ticker_id' => Ticker::factory(),
            'condition' => [
                'metric' => 'PRICE',
                'operator' => $this->faker->randomElement(['GT', 'LT']),
                'value' => $this->faker->randomFloat(2, 10, 500),
            ],
            'notification_type' => $this->faker->randomElement([
                AlertNotificationType::EMAIL,
                AlertNotificationType::PUSH,
                AlertNotificationType::SMS,
            ]),
            'status' => $this->faker->randomElement([
                AlertStatus::ACTIVE,
                AlertStatus::INACTIVE,
                AlertStatus::TRIGGERED,
            ]),
            'last_triggered' => $this->faker->optional(0.3)->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Create an alert for a specific user
     */
    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes): array => [
            'user_id' => $user->id,
        ]);
    }

    /**
     * Create an alert for a specific ticker
     */
    public function forTicker(Ticker $ticker): static
    {
        return $this->state(fn (array $attributes): array => [
            'ticker_id' => $ticker->id,
        ]);
    }

    /**
     * Create an alert for a specific ticker (alias for forTicker)
     */
    public function forStock(Ticker $ticker): static
    {
        return $this->forTicker($ticker);
    }

    /**
     * Create an active alert
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => AlertStatus::ACTIVE,
        ]);
    }

    /**
     * Create a triggered alert
     */
    public function triggered(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => AlertStatus::TRIGGERED,
            'last_triggered' => $this->faker->dateTimeBetween('-1 week', 'now'),
        ]);
    }

    /**
     * Create an email alert
     */
    public function email(): static
    {
        return $this->state(fn (array $attributes): array => [
            'notification_type' => AlertNotificationType::EMAIL,
        ]);
    }
}
