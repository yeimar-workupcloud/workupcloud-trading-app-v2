<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Actions;

use App\Domains\Copilot\Data\CommandResultData;
use App\Domains\Copilot\Data\DeepAnalysisResultData;
use App\Domains\Copilot\Data\MarketScanResultData;
use App\Domains\Copilot\Data\PortfolioSummaryData;
use App\Domains\Identity\User\Models\User;
use App\Domains\Insights\Actions\GenerateInsightAction;
use App\Domains\Insights\Data\StoreInsightData;
use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Actions\ListWatchlistsAction;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;
use Throwable;

final class ExecuteCommandAction
{
    public function __construct(
        private readonly ListWatchlistsAction  $listWatchlistsAction,
        private readonly GenerateInsightAction $generateInsightAction,
    ) {}

    /**
     * Execute a copilot command.
     *
     * @param User $user The authenticated user
     * @param string $command The command to execute
     * @param string|null $ticker Optional ticker symbol
     * @param array $parameters Additional parameters
     */
    public function execute(
        User    $user,
        string  $command,
        ?string $ticker = null,
        array   $parameters = []
    ): CommandResultData {
        Log::info("Executing copilot command: {$command}", [
            'user_id' => $user->id,
            'ticker' => $ticker,
            'parameters' => $parameters,
        ]);

        $startTime = microtime(true);

        try {
            $result = match ($command) {
                'deep_analysis' => $this->executeDeepAnalysis($ticker, $parameters)->toArray(),
                'summarize_portfolio' => $this->executeSummarizePortfolio($user)->toArray(),
                'market_scan' => $this->executeMarketScan($parameters)->toArray(),
                default => throw new InvalidArgumentException("Unknown command: {$command}"),
            };

            $executionTimeMs = (int)((microtime(true) - $startTime) * 1000);

            return CommandResultData::success(
                command: $command,
                result: $result,
                executionTimeMs: $executionTimeMs
            );
        } catch (Throwable $e) {
            $executionTimeMs = (int)((microtime(true) - $startTime) * 1000);

            Log::error("Command execution failed: {$command}", [
                'error' => $e->getMessage(),
            ]);

            return CommandResultData::failed(
                command: $command,
                error: $e->getMessage(),
                executionTimeMs: $executionTimeMs
            );
        }
    }

    /**
     * Execute deep analysis for a ticker.
     */
    private function executeDeepAnalysis(?string $ticker, array $parameters): DeepAnalysisResultData
    {
        if (!$ticker) {
            throw new InvalidArgumentException('Ticker is required for deep analysis.');
        }

        $data = new StoreInsightData(
            symbol: $ticker,
            context: array_merge($parameters['context'] ?? [], [
                'topic' => $parameters['focus'] ?? null,
                'time_range' => $parameters['time_range'] ?? '24h',
                'model' => $parameters['model'] ?? 'sonar-pro',
            ])
        );

        $insight = $this->generateInsightAction->execute($data);

        return DeepAnalysisResultData::fromArray([
            'insight_id' => $insight?->id,
            'symbol' => $ticker,
            'summary' => $insight?->executive_summary['overview'] ?? 'Analysis generated successfully.',
            'recommendation' => $insight?->executive_summary['recommendation'] ?? null,
        ]);
    }

    /**
     * Summarize user's portfolio/watchlists.
     */
    private function executeSummarizePortfolio(User $user): PortfolioSummaryData
    {
        $watchlists = $this->listWatchlistsAction->execute($user);

        $summary = [];
        $totalTickers = 0;

        foreach ($watchlists as $watchlist) {
            $tickerCount = $watchlist->tickers->count();
            $totalTickers += $tickerCount;
            $summary[] = [
                'name' => $watchlist->name,
                'ticker_count' => $tickerCount,
                'tickers' => $watchlist->tickers->pluck('symbol')->take(5)->toArray(),
            ];
        }

        return PortfolioSummaryData::fromArray([
            'watchlists_count' => count($summary),
            'total_tickers' => $totalTickers,
            'watchlists' => $summary,
            'generated_at' => now()->toIso8601String(),
        ]);
    }

    /**
     * Scan market for opportunities.
     */
    private function executeMarketScan(array $parameters): MarketScanResultData
    {
        $sector = $parameters['sector'] ?? null;
        $limit = $parameters['limit'] ?? 10;

        $query = Ticker::query()
            ->whereNotNull('current_price')
            ->orderByDesc('market_cap');

        if ($sector) {
            $query->where('sector', $sector);
        }

        $tickers = $query->take($limit)->get();

        return MarketScanResultData::fromArray([
            'scan_type' => 'market_overview',
            'sector' => $sector ?? 'all',
            'results_count' => $tickers->count(),
            'top_tickers' => $tickers->map(fn($t) => [
                'symbol' => $t->symbol,
                'name' => $t->company_name,
                'price' => $t->current_price,
                'change_percent' => $t->change_percent ?? 0,
            ])->toArray(),
            'scanned_at' => now()->toIso8601String(),
        ]);
    }
}
