<?php

declare(strict_types=1);

namespace App\Domains\System\Queue\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class JobProgressResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'object' => 'job_progress',
            'batch_id' => $this->batch_id,
            'type' => $this->type,
            'progress' => $this->progress,
            'status' => $this->status,
            'metadata' => $this->metadata,
            'error_message' => $this->error_message,
            'started_at' => $this->started_at,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
