<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Resources;

use App\Domains\Copilot\Data\ConversationData;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Handle both Eloquent models and DTOs
        $resource = $this->resource;
        $isDto = $resource instanceof ConversationData;

        return [
            'id' => $resource->id,
            'title' => $resource->title,
            'context_ticker' => $resource->context_ticker,
            'metadata' => $resource->metadata,
            'last_activity_at' => $this->formatDate($resource->last_activity_at),
            'user_id' => $resource->user_id,
            'created_at' => $this->formatDate($resource->created_at),
            'updated_at' => $this->formatDate($resource->updated_at),

            '_links' => [
                'self' => ['href' => route('api.v1.copilot.conversations.show', $resource->id), 'method' => 'GET'],
                'send_message' => ['href' => route('api.v1.copilot.messages.store'), 'method' => 'POST'],
                'delete' => ['href' => route('api.v1.copilot.conversations.destroy', $resource->id), 'method' => 'DELETE'],
            ],
        ];
    }

    private function formatDate(mixed $date): ?string
    {
        if ($date === null) {
            return null;
        }

        if ($date instanceof DateTimeInterface) {
            return $date->format('c'); // ISO 8601 format
        }

        return (string) $date;
    }
}
