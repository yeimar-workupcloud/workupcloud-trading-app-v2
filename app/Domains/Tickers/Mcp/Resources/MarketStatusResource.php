<?php

namespace App\Domains\Tickers\Mcp\Resources;

use Carbon\Carbon;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class MarketStatusResource extends Resource
{
    protected string $uri = 'trading://market/status';

    protected string $name = 'market-status';

    protected string $description = 'Current status of major stock markets (Open/Closed).';

    public function handle(Request $request): Response|ResponseFactory
    {
        // Simple logic for US Market (9:30 AM - 4:00 PM ET, Mon-Fri)
        // In a real app, this would use a dedicated service with holiday calendar.

        $now = Carbon::now('America/New_York');
        $isOpen = false;
        $status = 'Closed';

        if ($now->isWeekday()) {
            $openTime = $now->copy()->setTime(9, 30);
            $closeTime = $now->copy()->setTime(16, 0);

            if ($now->between($openTime, $closeTime)) {
                $isOpen = true;
                $status = 'Open';
            } elseif ($now->lt($openTime)) {
                $status = 'Pre-Market';
            } else {
                $status = 'After-Hours';
            }
        } else {
            $status = 'Weekend Closed';
        }

        return Response::structured([
            'market' => 'US (NYSE/NASDAQ)',
            'status' => $status,
            'is_open' => $isOpen,
            'local_time' => $now->toIso8601String(),
            'timezone' => 'America/New_York',
        ]);
    }
}
