<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Models\Watchlist;
use App\Domains\Watchlists\Models\WatchlistTicker;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WatchlistTicker>
 */
final class WatchlistTickerFactory extends Factory
{
    protected $model = WatchlistTicker::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ticker = Ticker::factory()->create();

        return [
            'watchlist_id' => Watchlist::factory(),
            'ticker_id' => $ticker->id,
            'symbol' => $ticker->symbol,
            'target_price' => $this->faker->optional(0.7)->randomFloat(2, 10, 500),
            'notes' => $this->faker->optional(0.5)->sentence(),
        ];
    }

    /**
     * Configure the factory after making the model.
     */
    public function configure(): void
    {
        $this->afterMaking(function (WatchlistTicker $watchlistTicker) {
            // If ticker_id is set, ensure symbol matches the ticker's symbol
            if ($watchlistTicker->ticker_id) {
                $ticker = Ticker::find($watchlistTicker->ticker_id);
                if ($ticker && $watchlistTicker->symbol !== $ticker->symbol) {
                    $watchlistTicker->symbol = $ticker->symbol;
                }
            }
        });
    }

    /**
     * Create a watchlist ticker for a specific watchlist
     */
    public function forWatchlist(Watchlist $watchlist): static
    {
        return $this->state(fn (array $attributes): array => [
            'watchlist_id' => $watchlist->id,
        ]);
    }

    /**
     * Create a watchlist ticker for a specific ticker
     */
    public function forTicker(Ticker $ticker): static
    {
        return $this->state(fn (array $attributes): array => [
            'ticker_id' => $ticker->id,
            'symbol' => $ticker->symbol,
        ]);
    }

    /**
     * Create a watchlist ticker with a target price
     */
    public function withTargetPrice(float $targetPrice): static
    {
        return $this->state(fn (array $attributes): array => [
            'target_price' => $targetPrice,
        ]);
    }
}
