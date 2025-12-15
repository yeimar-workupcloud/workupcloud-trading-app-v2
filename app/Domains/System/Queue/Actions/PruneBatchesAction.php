<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\JobBatch;
use Illuminate\Support\Facades\Artisan;

final class PruneBatchesAction
{
    public function execute(int $hours = 168): int // 7 days default
    {
        $cutoff = now()->subHours($hours);

        $count = JobBatch::where('finished_at', '<', $cutoff)
            ->orWhere('cancelled_at', '<', $cutoff)
            ->count();

        Artisan::call('queue:prune-batches', ['--hours' => $hours]);

        return $count;
    }
}
