<?php

namespace App\Domains\Identity\Mcp\Tools;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class UpdateUserProfileTool extends Tool
{
    protected string $name = 'update-user-profile';

    protected string $description = 'Update the authenticated user\'s profile information.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('The new name for the user.'),
            'email' => $schema->string()->description('The new email address.'),
        ];
    }

    public function handle(Request $request): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,'.$user->id,
        ]);

        $user->update($validated);

        return Response::structured([
            'status' => 'success',
            'message' => 'Profile updated.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
