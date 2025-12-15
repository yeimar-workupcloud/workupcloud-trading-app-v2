<?php

namespace App\Domains\Copilot\Mcp\Resources;

use App\Domains\Copilot\Models\Conversation;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class ConversationsResource extends Resource
{
    protected string $uri = 'copilot://conversations';

    protected string $name = 'my-conversations';

    protected string $description = 'List of recent AI conversations.';

    public function handle(Request $request): Response|ResponseFactory
    {
        $user = $request->user();
        if (!$user) {
            return Response::error('User not authenticated.');
        }

        $conversations = Conversation::where('user_id', $user->id)
            ->latest()
            ->limit(10)
            ->get();

        return Response::structured($conversations->map(fn($c) => [
            'id' => $c->id,
            'title' => $c->title,
            'updated_at' => $c->updated_at->toIso8601String(),
        ])->toArray());
    }
}
