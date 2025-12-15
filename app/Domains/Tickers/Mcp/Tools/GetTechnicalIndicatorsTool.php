<?php

namespace App\Domains\Tickers\Mcp\Tools;

use App\Domains\Tickers\Actions\GetTickerHistoryAction;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class GetTechnicalIndicatorsTool extends Tool
{
    protected string $name = 'get-technical-indicators';

    protected string $description = 'Calculate technical indicators (RSI, SMA) for a ticker based on historical data.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'indicators' => $schema->string()->description('Comma separated indicators (e.g. "RSI,SMA_50,SMA_200")')->default('RSI,SMA_50'),
        ];
    }

    public function handle(Request $request, GetTickerHistoryAction $historyAction): Response|ResponseFactory
    {
        $symbol = strtoupper($request->string('symbol'));
        $requested = explode(',', strtoupper($request->string('indicators', 'RSI,SMA_50')));

        $ticker = Ticker::where('symbol', $symbol)->first();
        if (! $ticker) {
            return Response::error("Ticker {$symbol} not found.");
        }

        // Fetch enough history for calculations (e.g. 200 days for SMA 200)
        // We fetch 250 days to be safe
        $history = $historyAction->execute($ticker, 250);
        $prices = $history->pluck('close')->toArray(); // array of floats

        $results = [
            'symbol' => $symbol,
            'reference_price' => end($prices),
        ];

        foreach ($requested as $ind) {
            $ind = trim($ind);
            if ($ind === 'RSI') {
                $results['RSI_14'] = $this->calculateRSI($prices, 14);
            } elseif (str_starts_with($ind, 'SMA_')) {
                $period = (int) substr($ind, 4);
                $results[$ind] = $this->calculateSMA($prices, $period);
            }
        }

        return Response::structured($results);
    }

    private function calculateSMA(array $data, int $period): ?float
    {
        if (count($data) < $period) {
            return null;
        }

        $slice = array_slice($data, -$period);

        return round(array_sum($slice) / count($slice), 2);
    }

    private function calculateRSI(array $data, int $period = 14): ?float
    {
        if (count($data) <= $period) {
            return null;
        }

        $changes = [];
        for ($i = 1; $i < count($data); $i++) {
            $changes[] = $data[$i] - $data[$i - 1];
        }

        // Calculate initial Average Gain/Loss
        $gains = [];
        $losses = [];
        $firstPeriod = array_slice($changes, 0, $period);

        foreach ($firstPeriod as $change) {
            if ($change > 0) {
                $gains[] = $change;
            } else {
                $losses[] = abs($change);
            }
        }

        $avgGain = count($gains) > 0 ? array_sum($gains) / $period : 0;
        $avgLoss = count($losses) > 0 ? array_sum($losses) / $period : 0;

        // Smooth with subsequent values
        for ($i = $period; $i < count($changes); $i++) {
            $change = $changes[$i];
            $currentGain = $change > 0 ? $change : 0;
            $currentLoss = $change < 0 ? abs($change) : 0;

            $avgGain = (($avgGain * ($period - 1)) + $currentGain) / $period;
            $avgLoss = (($avgLoss * ($period - 1)) + $currentLoss) / $period;
        }

        if ($avgLoss == 0) {
            return 100;
        }

        $rs = $avgGain / $avgLoss;

        return round(100 - (100 / (1 + $rs)), 2);
    }
}
