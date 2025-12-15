<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Models\Message;
use DateTimeInterface;

final readonly class MessageData
{
    public function __construct(
        public string            $id,
        public string            $copilot_conversation_id,
        public string            $role,
        public string            $content,
        public ?string           $thinking,
        public ?string           $generated_insight_id,
        public ?int              $input_tokens,
        public ?int              $output_tokens,
        public ?int              $cache_write_tokens,
        public ?int              $cache_read_tokens,
        public ?string           $model_used,
        public ?string           $finish_reason,
        public ?array            $tool_calls,
        public ?array            $tool_results,
        public ?array            $attachments,
        public ?array            $citations,
        public ?array            $response_metadata,
        public DateTimeInterface $created_at,
        public DateTimeInterface $updated_at,
    ) {}

    public static function fromModel(Message $message): self
    {
        return new self(
            id: $message->id,
            copilot_conversation_id: $message->copilot_conversation_id,
            role: $message->role,
            content: $message->content,
            thinking: $message->thinking,
            generated_insight_id: $message->generated_insight_id,
            input_tokens: $message->input_tokens,
            output_tokens: $message->output_tokens,
            cache_write_tokens: $message->cache_write_tokens,
            cache_read_tokens: $message->cache_read_tokens,
            model_used: $message->model_used,
            finish_reason: $message->finish_reason,
            tool_calls: $message->tool_calls,
            tool_results: $message->tool_results,
            attachments: $message->attachments,
            citations: $message->citations,
            response_metadata: $message->response_metadata,
            created_at: $message->created_at,
            updated_at: $message->updated_at,
        );
    }

    /**
     * Get total tokens consumed.
     */
    public function getTotalTokens(): int
    {
        return ($this->input_tokens ?? 0)
            + ($this->output_tokens ?? 0)
            + ($this->cache_write_tokens ?? 0)
            + ($this->cache_read_tokens ?? 0);
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'copilot_conversation_id' => $this->copilot_conversation_id,
            'role' => $this->role,
            'content' => $this->content,
            'thinking' => $this->thinking,
            'generated_insight_id' => $this->generated_insight_id,
            'input_tokens' => $this->input_tokens,
            'output_tokens' => $this->output_tokens,
            'cache_write_tokens' => $this->cache_write_tokens,
            'cache_read_tokens' => $this->cache_read_tokens,
            'model_used' => $this->model_used,
            'finish_reason' => $this->finish_reason,
            'tool_calls' => $this->tool_calls,
            'tool_results' => $this->tool_results,
            'attachments' => $this->attachments,
            'citations' => $this->citations,
            'response_metadata' => $this->response_metadata,
            'created_at' => $this->created_at->format('c'),
            'updated_at' => $this->updated_at->format('c'),
        ];
    }
}
