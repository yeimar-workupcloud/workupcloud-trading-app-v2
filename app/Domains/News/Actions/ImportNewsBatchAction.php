<?php

declare(strict_types=1);

namespace App\Domains\News\Actions;

use App\Domains\News\Data\IngestNewsData;
use App\Domains\News\Data\NewsImportResultData; // Add this use statement
use App\Domains\News\Models\News;
use App\Domains\System\Queue\Actions\UpdateBatchProgressAction;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

final class ImportNewsBatchAction
{
    // Optional dependency injection for progress updates if available
    public function __construct(
        // private readonly ?UpdateBatchProgressAction $progressAction = null
    ) {}

    /**
     * Import a batch of news efficiently.
     */
    public function execute(IngestNewsData $data): NewsImportResultData
    {
        $stats = ['processed' => 0, 'created' => 0, 'updated' => 0];
        $items = $data->items;
        $totalItems = count($items);

        // 1. Pre-fetch Tickers to avoid N+1 queries inside the loop
        // Extract all unique ticker symbols from the batch
        $allSymbols = [];
        foreach ($items as $item) {
            foreach ($item->tickers as $symbol) {
                $allSymbols[] = Str::upper($symbol);
            }
        }
        $allSymbols = array_unique($allSymbols);

        // Map Symbol => ID
        $tickerMap = Ticker::whereIn('symbol', $allSymbols)
            ->pluck('id', 'symbol')
            ->toArray();

        DB::beginTransaction();

        try {
            foreach ($items as $index => $item) {
                // 2. Update or Create News Article
                $news = News::updateOrCreate(
                    ['url' => $item->url], // Idempotency key
                    [
                        'title' => $item->title,
                        'source_name' => $item->source,
                        'published_at' => $item->published_at,
                        'summary' => $item->summary,
                        'author' => $item->author,
                        'image_url' => $item->image_url,
                        'sentiment_score' => $item->sentiment_score,
                        'fetched_at' => now(),
                    ]
                );

                if ($news->wasRecentlyCreated) {
                    $stats['created']++;
                } else {
                    $stats['updated']++;
                }

                // 3. Sync Tickers
                $tickerIds = [];
                foreach ($item->tickers as $symbol) {
                    $upperSymbol = Str::upper($symbol);
                    if (isset($tickerMap[$upperSymbol])) {
                        $tickerIds[] = $tickerMap[$upperSymbol];
                    }
                }

                if (! empty($tickerIds)) {
                    // Sync without detaching to allow manual tags if any,
                    // or strictly sync based on source truth.
                    // 'syncWithoutDetaching' is safer for concurrent ingesters
                    $news->tickers()->syncWithoutDetaching($tickerIds);
                }

                $stats['processed']++;

                // 4. Optional: Progress Update (every 10 items or last one)
                // if ($data->batch_id && ($index % 10 === 0 || $index === $totalItems - 1)) {
                //     $this->updateProgress($data->batch_id, $index + 1, $totalItems);
                // }
            }

            DB::commit();

            Log::info('News batch ingestion completed', $stats);

            return NewsImportResultData::fromArray($stats);

        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('News batch ingestion failed', [
                'error' => $e->getMessage(),
                'batch_id' => $data->batch_id,
            ]);

            throw $e;
        }
    }

    // private function updateProgress(string $batchId, int $processed, int $total): void
    // {
    //     if ($this->progressAction) {
    //         $this->progressAction->execute($batchId, $processed, $total);
    //     }
    // }
}
