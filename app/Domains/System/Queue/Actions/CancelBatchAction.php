<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\JobBatch;
use Illuminate\Support\Facades\Bus;

final class CancelBatchAction
{
    public function execute(string $batchId): bool
    {
        $batch = JobBatch::findOrFail($batchId);

        $laravelBatch = Bus::findBatch($batchId);

        if (! $laravelBatch) {
            return false;
        }

        $laravelBatch->cancel();

        return true;
    }
}
