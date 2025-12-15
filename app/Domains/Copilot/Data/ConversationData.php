<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use App\Domains\Copilot\Models\Conversation;
use DateTimeInterface;

final readonly class ConversationData
{
    public function __construct(
        public string             $id,
        public string             $user_id,
        public ?string            $title,
        public ?string            $context_ticker,
        public ?array             $metadata,
        public ?DateTimeInterface $last_activity_at,
        public DateTimeInterface  $created_at,
        public DateTimeInterface  $updated_at,
    )
    {
    }

    public static function fromModel(Conversation $conversation): self
    {
        return new self(
            id: $conversation->id,
            user_id: $conversation->user_id,
            title: $conversation->title,
            context_ticker: $conversation->context_ticker,
            metadata: $conversation->metadata,
            last_activity_at: $conversation->last_activity_at,
            created_at: $conversation->created_at,
            updated_at: $conversation->updated_at,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'title' => $this->title,
            'context_ticker' => $this->context_ticker,
            'metadata' => $this->metadata,
            'last_activity_at' => $this->last_activity_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
