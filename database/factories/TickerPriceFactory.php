<?php

namespace Database\Factories;

use App\Domains\Tickers\Models\Ticker;
use App\Domains\Tickers\Models\TickerPrice;
use Illuminate\Database\Eloquent\Factories\Factory;

class TickerPriceFactory extends Factory
{
    protected $model = TickerPrice::class;

    public function definition(): array
    {
        return [
            'ticker_id' => Ticker::factory(),
            'symbol' => fn (array $attributes) => Ticker::find($attributes['ticker_id'])->symbol ?? 'TEST',
            'price_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'open' => $this->faker->randomFloat(4, 10, 1000),
            'high' => $this->faker->randomFloat(4, 10, 1000),
            'low' => $this->faker->randomFloat(4, 10, 1000),
            'close' => $this->faker->randomFloat(4, 10, 1000),
            'volume' => $this->faker->numberBetween(1000, 1000000),
            'resolution' => 'D',
        ];
    }
}
