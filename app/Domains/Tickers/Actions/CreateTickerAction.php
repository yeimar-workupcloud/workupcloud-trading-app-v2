<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Tickers\Data\CreateTickerData;
use App\Domains\Tickers\Data\TickerData;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Support\Str;

final readonly class CreateTickerAction
{
    public function __construct(
        private UpdateTickerQuoteAction $updateQuote
    ) {}

    public function execute(CreateTickerData $data): TickerData
    {
        $ticker = Ticker::firstOrCreate(
            ['symbol' => Str::upper($data->symbol)],
            [
                'name' => $data->name ?? $data->symbol,
                'description' => $data->description,
                'sector' => $data->sector,
                'industry' => $data->industry,
                'exchange' => $data->exchange ?? 'UNKNOWN',
            ]
        );

        // The original code updated the quote and returned the updated ticker.
        // If the quote update is still desired, it should happen before returning the TickerData.
        // Assuming the quote update should still occur:
        $this->updateQuote->execute($ticker);

        return TickerData::fromModel($ticker);
    }
}
