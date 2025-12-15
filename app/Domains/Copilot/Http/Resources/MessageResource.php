<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Http\Resources;

use App\Domains\Copilot\Data\MessageData;
use DateTimeInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $resource = $this->resource;
        $isDto = $resource instanceof MessageData;

        $id = $resource->id;
        $conversationId = $isDto ? $resource->copilot_conversation_id : $resource->copilot_conversation_id;

        $inputTokens = $resource->input_tokens ?? 0;
        $outputTokens = $resource->output_tokens ?? 0;
        $cacheWriteTokens = $resource->cache_write_tokens ?? 0;
        $cacheReadTokens = $resource->cache_read_tokens ?? 0;

        return [
            // Core identification
            'id' => $id,
            'object' => 'copilot.message',
            'conversation_id' => $conversationId,

            // Message content
            'role' => $resource->role,
            'content' => $resource->content,
            'thinking' => $resource->thinking,
            'finish_reason' => $resource->finish_reason,

            // Token usage breakdown
            'usage' => [
                'prompt_tokens' => $inputTokens,
                'completion_tokens' => $outputTokens,
                'cache_write_tokens' => $cacheWriteTokens,
                'cache_read_tokens' => $cacheReadTokens,
                'total_tokens' => $inputTokens + $outputTokens + $cacheWriteTokens + $cacheReadTokens,
            ],

            // Model information
            'model' => $resource->model_used,

            // Tool interactions
            'tool_calls' => $resource->tool_calls,
            'tool_results' => $resource->tool_results,

            // Attachments and references
            'attachments' => $resource->attachments,
            'citations' => $resource->citations,
            'generated_insight_id' => $resource->generated_insight_id,

            // Additional AI response metadata
            'metadata' => $resource->response_metadata,

            // Timestamps
            'created_at' => $this->formatDate($isDto ? $resource->created_at : $resource->created_at),
            'updated_at' => $this->formatDate($isDto ? $resource->updated_at : $resource->updated_at),

            // HATEOAS links
            '_links' => [
                'self' => [
                    'href' => route('api.v1.copilot.conversations.show', $conversationId),
                    'method' => 'GET',
                ],
                'conversation' => [
                    'href' => route('api.v1.copilot.conversations.show', $conversationId),
                    'method' => 'GET',
                ],
                'reply' => [
                    'href' => route('api.v1.copilot.messages.store'),
                    'method' => 'POST',
                ],
                $this->mergeWhen($resource->generated_insight_id !== null, [
                    'insight' => [
                        'href' => route('api.v1.insights.show', ['insight' => $resource->generated_insight_id ?? '']),
                        'method' => 'GET',
                    ],
                ]),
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
