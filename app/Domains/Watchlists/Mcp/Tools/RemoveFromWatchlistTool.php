<?php

namespace App\Domains\Watchlists\Mcp\Tools;

use App\Domains\Tickers\Models\Ticker;
use App\Domains\Watchlists\Actions\RemoveTickerFromWatchlistAction;
use App\Domains\Watchlists\Data\RemoveTickerFromWatchlistData;
use App\Domains\Watchlists\Models\Watchlist;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\ResponseFactory;
use Laravel\Mcp\Server\Tool;

class RemoveFromWatchlistTool extends Tool
{
    protected string $name = 'remove-from-watchlist';

    protected string $description = 'Remove a stock ticker from a specific watchlist.';

    public function schema(JsonSchema $schema): array
    {
        return [
            'symbol' => $schema->string()->description('The stock ticker symbol.')->required(),
            'watchlist_name' => $schema->string()->description('The exact name of the watchlist to remove from.')->required(),
        ];
    }

    public function handle(Request $request, RemoveTickerFromWatchlistAction $action): Response|ResponseFactory
    {
        $user = $request->user();
        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $symbol = strtoupper($request->string('symbol'));
        $watchlistName = $request->string('watchlist_name');

        $watchlist = Watchlist::where('user_id', $user->id)
            ->where('name', $watchlistName)
            ->first();

        if (! $watchlist) {
            return Response::error("Watchlist '{$watchlistName}' not found.");
        }

        $ticker = Ticker::where('symbol', $symbol)->first();
        if (! $ticker) {
            // If ticker doesn't exist in system, maybe it's not on the list anyway, but we can't find its ID.
            return Response::error("Ticker '{$symbol}' not found in system.");
        }

        // Action expects RemoveTickerFromWatchlistData
        $data = new RemoveTickerFromWatchlistData(
            watchlist: $watchlist,
            ticker_id: $ticker->id
        );

        $action->execute($data);

        return Response::text("Removed {$symbol} from watchlist '{$watchlistName}'.");
    }
}
