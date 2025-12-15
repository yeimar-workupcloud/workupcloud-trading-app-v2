<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Tickers\Data\TickerData;
use App\Domains\Tickers\Data\UpdateTickerData;
use App\Domains\Tickers\Models\Ticker;

final class UpdateTickerAction
{
    public function execute(Ticker $ticker, UpdateTickerData $data): TickerData
    {
        $ticker->update($data->toArray());

        return TickerData::fromModel($ticker);
    }
}
