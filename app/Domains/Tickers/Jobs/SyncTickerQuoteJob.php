<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Jobs;

use App\Domains\Identity\User\Models\User;
use App\Domains\Tickers\Actions\UpdateTickerQuoteAction;
use App\Domains\Tickers\Models\Ticker;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

final class SyncTickerQuoteJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Ticker $ticker,
        public ?User $user = null,
    ) {}

    public function handle(UpdateTickerQuoteAction $action): void
    {
        $action->execute($this->ticker, $this->user);
    }
}
