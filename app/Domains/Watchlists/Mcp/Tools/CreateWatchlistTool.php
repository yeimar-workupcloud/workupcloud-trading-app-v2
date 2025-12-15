<?php

namespace App\Domains\Watchlists\Mcp\Tools;

use App\Domains\Watchlists\Actions\CreateWatchlistAction;
use App\Domains\Watchlists\Data\CreateWatchlistData;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class CreateWatchlistTool extends Tool
{
    protected string $name = 'create-watchlist';

    protected string $description = 'Create a new watchlist for the authenticated user.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('The name of the watchlist.')->required(),
            'description' => $schema->string()->description('Optional description.'),
        ];
    }

    public function handle(Request $request, CreateWatchlistAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $name = $request->string('name');

        // Check uniqueness if desired, though DB might enforce it per user?
        if (Watchlist::where('user_id', $user->id)->where('name', $name)->exists()) {
            return Response::error("Watchlist '{$name}' already exists.");
        }

        $data = new CreateWatchlistData(
            name: $name,
            description: $request->string('description')
        );

        $watchlist = $action->execute($data, $user);

        return Response::structured([
            'status' => 'success',
            'id' => $watchlist->id,
            'name' => $watchlist->name,
            'description' => $watchlist->description,
        ]);
    }
}
