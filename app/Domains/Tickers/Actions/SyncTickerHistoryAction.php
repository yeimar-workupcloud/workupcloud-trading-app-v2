<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Actions;

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Tickers\Models\TickerPrice;
use App\Services\Integrations\CSchwab\Exceptions\CSchwabApiException;
use App\Services\Integrations\CSchwab\Facades\CSchwab;
use App\Services\Integrations\Finnhub\Builders\StockBuilder;
use App\Services\Integrations\Finnhub\Exceptions\FinnhubApiException;
use App\Services\Integrations\Finnhub\Facades\Finnhub;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

final class SyncTickerHistoryAction
{
    public function execute(Ticker $ticker, ?User $user = null): void
    {
        try {
            $this->fetchAndSaveHistoricalData($ticker, $user);
            $this->generateSparklineData($ticker);
        } catch (Throwable $e) {
            Log::error('Failed to sync ticker history', [
                'symbol' => $ticker->symbol,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function fetchAndSaveHistoricalData(Ticker $ticker, ?User $user): void
    {
        $from = Carbon::now()->subDays(30);
        $to = Carbon::now();

        $candlesData = null;
        $candles = null;

        // Try Schwab
        if ($user && $user->hasSchwabConnection()) {
            try {
                $quotesBuilder = CSchwab::quotes($user);
                $history = $quotesBuilder->getPriceHistory($ticker->symbol, [
                    'periodType' => 'month',
                    'frequencyType' => 'daily',
                    'frequency' => 1,
                    'startDate' => $from->getTimestamp() * 1000,
                    'endDate' => $to->getTimestamp() * 1000,
                ]);

                if (! empty($history['candles'])) {
                    $candlesData = $history['candles'];
                }
            } catch (CSchwabApiException|ConnectionException $e) {
                Log::warning('Schwab history failed, fallback to Finnhub', ['symbol' => $ticker->symbol]);
            }
        }

        // Try Finnhub if no data yet
        if ($candlesData === null) {
            try {
                $candles = Finnhub::stock($ticker->symbol)->getCandles(
                    StockBuilder::RESOLUTION_DAILY,
                    $from,
                    $to
                );
            } catch (FinnhubApiException|ConnectionException $e) {
                Log::warning('Finnhub history failed', ['symbol' => $ticker->symbol, 'error' => $e->getMessage()]);

                return;
            }
        }

        $pricesToInsert = [];

        if ($candlesData !== null) {
            $pricesToInsert = $this->processSchwabCandles($ticker, $candlesData);
        } elseif (! empty($candles) && ! empty($candles['c'])) {
            $pricesToInsert = $this->processFinnhubCandles($ticker, $candles, $from, $to);
        }

        if (empty($pricesToInsert)) {
            return;
        }

        // Deduplicate against DB
        $existingDates = TickerPrice::where('ticker_id', $ticker->id)
            ->where('resolution', 'D')
            ->whereBetween('price_date', [$from, $to])
            ->pluck('price_date')
            ->map(fn ($date) => $date->format('Y-m-d'))
            ->toArray();

        $pricesToInsert = array_filter($pricesToInsert, function ($price) use ($existingDates) {
            return ! in_array($price['price_date']->format('Y-m-d'), $existingDates, true);
        });

        if (! empty($pricesToInsert)) {
            TickerPrice::insert($pricesToInsert);
        }
    }

    private function processSchwabCandles(Ticker $ticker, array $candles): array
    {
        $prices = [];
        foreach ($candles as $candle) {
            if (! isset($candle['datetime'], $candle['close'])) {
                continue;
            }

            $prices[] = [
                'id' => (string) Str::uuid(),
                'ticker_id' => $ticker->id,
                'symbol' => $ticker->symbol,
                'price_date' => Carbon::createFromTimestamp((int) ($candle['datetime'] / 1000))->startOfDay(),
                'open' => $candle['open'] ?? $candle['close'],
                'high' => $candle['high'] ?? $candle['close'],
                'low' => $candle['low'] ?? $candle['close'],
                'close' => $candle['close'],
                'volume' => $candle['volume'] ?? null,
                'resolution' => 'D',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $prices;
    }

    private function processFinnhubCandles(Ticker $ticker, array $candles, Carbon $from, Carbon $to): array
    {
        $prices = [];
        $timestamps = $candles['t'] ?? [];
        $closes = $candles['c'] ?? [];
        $opens = $candles['o'] ?? [];
        $highs = $candles['h'] ?? [];
        $lows = $candles['l'] ?? [];
        $volumes = $candles['v'] ?? [];

        foreach ($timestamps as $i => $ts) {
            if (! isset($closes[$i])) {
                continue;
            }

            $prices[] = [
                'id' => (string) Str::uuid(),
                'ticker_id' => $ticker->id,
                'symbol' => $ticker->symbol,
                'price_date' => Carbon::createFromTimestamp($ts)->startOfDay(),
                'open' => $opens[$i] ?? $closes[$i],
                'high' => $highs[$i] ?? $closes[$i],
                'low' => $lows[$i] ?? $closes[$i],
                'close' => $closes[$i],
                'volume' => $volumes[$i] ?? null,
                'resolution' => 'D',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $prices;
    }

    private function generateSparklineData(Ticker $ticker): void
    {
        $prices = TickerPrice::where('ticker_id', $ticker->id)
            ->where('resolution', 'D')
            ->orderBy('price_date', 'asc')
            ->limit(30)
            ->pluck('close')
            ->filter(fn ($p) => $p !== null && $p > 0)
            ->values()
            ->toArray();

        if (count($prices) >= 2) {
            $ticker->sparkline_data = array_map('floatval', $prices);
            $ticker->save();
        }
    }
}
