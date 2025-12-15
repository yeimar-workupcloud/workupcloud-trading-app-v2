<?php

namespace App\Domains\Watchlists\Mcp\Tools;

use App\Domains\Watchlists\Actions\DeleteWatchlistAction;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class DeleteWatchlistTool extends Tool
{
    protected string $name = 'delete-watchlist';

    protected string $description = 'Delete a specific watchlist by name.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'name' => $schema->string()->description('The name of the watchlist to delete.')->required(),
            'confirm' => $schema->boolean()->description('Must be true to confirm deletion.')->required(),
        ];
    }

    public function handle(Request $request, DeleteWatchlistAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        if (! $request->boolean('confirm')) {
            return Response::error('You must confirm deletion.');
        }

        $name = $request->string('name');
        $watchlist = Watchlist::where('user_id', $user->id)
            ->where('name', $name)
            ->first();

        if (! $watchlist) {
            return Response::error("Watchlist '{$name}' not found.");
        }

        $action->execute($watchlist);

        return Response::text("Watchlist '{$name}' deleted successfully.");
    }
}
