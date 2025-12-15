<?php

declare(strict_types=1);

namespace App\Domains\News\Actions;

use App\Domains\System\Queue\Models\JobProgress;
use App\Jobs\News\SyncNewsFromAllSourcesJob;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

final class TriggerNewsSyncAction
{
    /**
     * Start news synchronization for one or multiple tickers
     *
     * @param  string|array<string>  $symbols  Stock symbol(s)
     * @param  int  $days  Number of days to look back
     * @param  bool  $includeGeneral  Whether to include general news
     * @return string Job ID (UUID)
     */
    public function execute(string|array $symbols, int $days = 7, bool $includeGeneral = false): string
    {
        $isMultiple = is_array($symbols);
        $symbolsArray = $isMultiple ? array_map('mb_strtoupper', $symbols) : [Str::upper($symbols)];
        $days = max(1, min(30, $days));

        // Create job progress record
        $jobProgress = JobProgress::create([
            'type' => 'sync_news',
            'progress' => 0,
            'status' => 'pending',
            'metadata' => [
                'symbols' => $symbolsArray,
                'symbols_count' => count($symbolsArray),
                'days' => $days,
                'include_general' => $includeGeneral,
                'sources_count' => 0,
                'articles_processed' => 0,
                'articles_created' => 0,
                'articles_skipped' => 0,
                'status_message' => 'Iniciando sincronización...',
            ],
            'started_at' => now(),
        ]);

        Log::info('Starting news sync', [
            'job_id' => $jobProgress->id,
            'symbols_count' => count($symbolsArray),
            'days' => $days,
            'include_general' => $includeGeneral,
        ]);

        // Dispatch the sync job
        SyncNewsFromAllSourcesJob::dispatch(
            tickerSymbols: $symbolsArray,
            includeGeneralNews: $includeGeneral,
            days: $days,
            jobProgressId: $jobProgress->id
        )->onQueue('news-sync');

        return $jobProgress->id;
    }
}
