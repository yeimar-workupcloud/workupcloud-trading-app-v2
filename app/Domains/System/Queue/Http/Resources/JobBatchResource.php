<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class JobBatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'object' => 'job_batch',
            'name' => $this->name,
            'total_jobs' => $this->total_jobs,
            'pending_jobs' => $this->pending_jobs,
            'failed_jobs' => $this->failed_jobs,
            'progress' => $this->progress_percentage,
            'status' => $this->status,
            'options' => $this->options,
            'created_at' => $this->created_at,
            'finished_at' => $this->finished_at,
            'cancelled_at' => $this->cancelled_at,
            '_links' => [
                'self' => route('api.v1.system.queue.batches.show', $this->id),
                'retry' => $this->failed_jobs > 0 ? route('api.v1.system.queue.batches.retry', $this->id) : null,
                'cancel' => ! $this->finished() ? route('api.v1.system.queue.batches.cancel', $this->id) : null,
                'progress_stream' => route('api.v1.system.queue.batches.stream', $this->id),
                'failed_jobs' => $this->failed_jobs > 0 ? route('api.v1.system.queue.failed-jobs.index', ['filter[batch_id]' => $this->id]) : null,
            ],
        ];
    }
}
