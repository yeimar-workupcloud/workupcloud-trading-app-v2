<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class FailedJobResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'object' => 'failed_job',
            'uuid' => $this->uuid,
            'connection' => $this->connection,
            'queue' => $this->queue,
            'payload' => $this->payload,
            'exception' => $this->exception,
            'failed_at' => $this->failed_at,
            '_links' => [
                'self' => route('api.v1.system.queue.failed-jobs.show', $this->id),
                'retry' => route('api.v1.system.queue.failed-jobs.retry', $this->uuid),
                'delete' => route('api.v1.system.queue.failed-jobs.destroy', $this->id),
            ],
        ];
    }
}
