<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Identity\User\Models\User;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Watchlist>
 */
final class WatchlistFactory extends Factory
{
    protected $model = Watchlist::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $watchlistNames = [
            'Tech Stocks',
            'Blue Chip Stocks',
            'Growth Stocks',
            'Dividend Stocks',
            'Energy Sector',
            'Healthcare Stocks',
            'Financial Stocks',
            'Consumer Goods',
            'My Favorites',
            'Watch List',
        ];

        return [
            'user_id' => User::factory(),
            'name' => $this->faker->randomElement($watchlistNames),
            'description' => $this->faker->optional(0.7)->sentence(),
        ];
    }

    /**
     * Create a watchlist for a specific user
     */
    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes): array => [
            'user_id' => $user->id,
        ]);
    }

    /**
     * Create a watchlist with a specific name
     */
    public function withName(string $name): static
    {
        return $this->state(fn (array $attributes): array => [
            'name' => $name,
        ]);
    }
}
