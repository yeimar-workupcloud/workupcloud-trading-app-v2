<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use Illuminate\Http\Request;

final readonly class CreateMessageData
{
    public function __construct(
        public string  $content,
        public ?string $copilot_conversation_id = null,
        public string  $role = 'user',
        public ?string $ticker = null,
        public ?string $model = 'gpt-4o',
    )
    {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            content: $request->input('message') ?? $request->input('content'),
            copilot_conversation_id: $request->input('conversation_id'),
            role: $request->input('role', 'user'),
            ticker: $request->input('ticker'),
            model: $request->input('model', 'gpt-4o'),
        );
    }
}
