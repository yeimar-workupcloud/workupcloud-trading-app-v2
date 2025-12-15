<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\FailedJob;
use Illuminate\Support\Facades\Artisan;

final class RetryFailedJobAction
{
    public function execute(string $uuid): bool
    {
        $failedJob = FailedJob::where('uuid', $uuid)->firstOrFail();

        $exitCode = Artisan::call('queue:retry', ['id' => $uuid]);

        return $exitCode === 0;
    }
}
