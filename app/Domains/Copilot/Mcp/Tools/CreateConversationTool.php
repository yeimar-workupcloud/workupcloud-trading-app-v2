<?php

namespace App\Domains\Copilot\Mcp\Tools;

use App\Domains\Copilot\Actions\CreateConversationAction;
use App\Domains\Copilot\Data\CreateConversationData;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class CreateConversationTool extends Tool
{
    protected string $name = 'create-conversation';

    protected string $description = 'Start a new chat session with an AI agent.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->description('Title of the conversation.')->required(),
        ];
    }

    public function handle(Request $request, CreateConversationAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (!$user) {
            return Response::error('User not authenticated.');
        }

        $data = new CreateConversationData(
            title: $request->string('title'),
            user_id: $user->id,
        );

        $conversation = $action->execute($data);

        return Response::structured([
            'status' => 'success',
            'conversation_id' => $conversation->id,
            'title' => $conversation->title,
        ]);
    }
}
