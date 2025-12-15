<?php

declare(strict_types=1);

namespace App\Domains\Copilot\Data;

use Illuminate\Http\Request;

final readonly class CreateConversationData
{
    public function __construct(
        public string  $user_id,
        public ?string $title = null,
        public ?string $context_ticker = null,
        public ?array  $metadata = null,
    )
    {
    }

    public static function fromRequest(Request $request): self
    {
        return new self(
            user_id: $request->user()->id,
            title: $request->input('title'),
            context_ticker: $request->input('ticker'),
            metadata: $request->input('metadata'),
        );
    }
}
