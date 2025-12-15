<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Tickers\Models\Ticker;

final class DeleteTickerAction
{
    public function execute(Ticker $ticker): bool
    {
        return $ticker->delete();
    }
}
