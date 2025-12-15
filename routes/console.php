<?php

declare(strict_types=1);
//
// use App\Jobs\Alerts\CheckPriceAlertsJob;
// use App\Jobs\News\SyncNewsFromAllSourcesJob;
// use Illuminate\Foundation\Inspiring;
// use Illuminate\Support\Facades\Artisan;
// use Illuminate\Support\Facades\Schedule;
//
// Artisan::command('inspire', function (): void {
//    $this->comment(Inspiring::quote());
// })->purpose('Display an inspiring quote');

// Schedule alert checking job to run every minute
// This job checks all active alerts and dispatches notification jobs when conditions are met
// Schedule::call(function (): void {
//    CheckPriceAlertsJob::dispatch();
// })->everyMinute()
//    ->name('check-alerts')
//    ->description('Check all active price alerts and trigger notifications')
//    ->withoutOverlapping()
//    ->onOneServer()
//    ->appendOutputTo(storage_path('logs/scheduler.log'))
//    ->emailOutputOnFailure(env('SCHEDULER_FAILURE_EMAIL'));

// // Schedule news synchronization from all sources
// // Runs every 2 hours to keep news fresh
// Schedule::job(new SyncNewsFromAllSourcesJob(
//    tickerSymbols: [], // Empty array means sync all active tickers
//    includeGeneralNews: true,
//    days: 7
// ))
//    ->everyTwoHours()
//    ->name('sync-news-all-sources')
//    ->description('Synchronize news from all enabled sources (Finnhub, etc.)')
//    ->withoutOverlapping(120) // Prevent overlap, max 2 hours
//    ->onOneServer()
//    ->appendOutputTo(storage_path('logs/news-sync.log'))
//    ->emailOutputOnFailure(env('SCHEDULER_FAILURE_EMAIL'));
//
// // Schedule frequent news sync for general market news (every 30 minutes)
// Schedule::job(new SyncNewsFromAllSourcesJob(
//    tickerSymbols: [], // Empty for general news
//    includeGeneralNews: true,
//    days: 1 // Only last 24 hours for frequent syncs
// ))
//    ->everyThirtyMinutes()
//    ->name('sync-general-news')
//    ->description('Synchronize general market news frequently')
//    ->withoutOverlapping(30)
//    ->onOneServer()
//    ->appendOutputTo(storage_path('logs/news-sync.log'));
//
// // Schedule news sync for all watchlist tickers (every 3 hours)
// Schedule::command('news:sync-watchlists --days=7')
//    ->everyThreeHours()
//    ->name('sync-watchlist-news')
//    ->description('Synchronize news for all tickers in user watchlists')
//    ->withoutOverlapping(180) // Prevent overlap, max 3 hours
//    ->onOneServer()
//    ->appendOutputTo(storage_path('logs/watchlist-news-sync.log'))
//    ->emailOutputOnFailure(env('SCHEDULER_FAILURE_EMAIL'));
