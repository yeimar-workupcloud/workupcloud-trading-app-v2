<?php

namespace App\Domains\Identity\Mcp\Resources;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Resource;

class UserProfileResource extends Resource
{
    protected string $uri = 'identity://profile';

    protected string $name = 'user-profile';

    protected string $description = 'The authenticated user\'s profile and settings.';

    public function handle(Request $request): Response|ResponseFactory
    {
        $user = $request->user();

        if (! $user) {
            return Response::error('User not authenticated.');
        }

        return Response::structured([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'settings' => $user->settings ?? [], // Assuming settings json column or similar
            'created_at' => $user->created_at->toIso8601String(),
        ]);
    }
}
