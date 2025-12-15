<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Actions;

use App\Domains\System\Queue\Models\JobProgress;

final class GetJobProgressAction
{
    public function execute(string $id): JobProgress
    {
        return JobProgress::findOrFail($id);
    }
}
