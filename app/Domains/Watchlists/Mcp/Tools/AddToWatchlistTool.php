<?php

namespace App\Domains\Watchlists\Mcp\Tools;

use App\Domains\Watchlists\Actions\AddTickerToWatchlistAction;
use App\Domains\Watchlists\Data\AddTickerToWatchlistData;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class AddToWatchlistTool extends Tool
{
    protected string $name = 'add-to-watchlist';

    protected string $description = 'Add a stock ticker to a specific watchlist.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'watchlist_name' => $schema->string()->description('The exact name of the watchlist to add to.')->required(),
        ];
    }

    public function handle(Request $request, AddTickerToWatchlistAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $symbol = $request->string('symbol');
        $watchlistName = $request->string('watchlist_name');

        $watchlist = Watchlist::where('user_id', $user->id)
            ->where('name', $watchlistName)
            ->first();

        if (! $watchlist) {
            return Response::error("Watchlist '{$watchlistName}' not found for this user.");
        }

        $data = new AddTickerToWatchlistData(
            watchlist: $watchlist,
            symbol: $symbol,
            user: $user
        );

        try {
            $result = $action->execute($data);

            return Response::text("Successfully added {$symbol} to watchlist '{$watchlistName}'.");
        } catch (\Exception $e) {
            return Response::error('Failed to add ticker: '.$e->getMessage());
        }
    }
}
