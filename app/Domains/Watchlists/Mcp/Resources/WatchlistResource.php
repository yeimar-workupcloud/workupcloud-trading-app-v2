<?php

namespace App\Domains\Watchlists\Mcp\Resources;

use App\Domains\Watchlists\Models\Watchlist;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Resource;

class WatchlistResource extends Resource
{
    protected string $uri = 'trading://watchlists';

    protected string $name = 'my-watchlists';

    protected string $description = 'The current user\'s watchlists.';

    /**
     * Handle the resource request.
     */
    public function handle(Request $request): Response
    {
        $user = $request->user();

        if (! $user) {
            return Response::error('User not authenticated.');
        }

        $watchlists = Watchlist::where('user_id', $user->id)
            ->with('tickers') // Eager load tickers if needed, or just list metadata
            ->get();

        return Response::structured($watchlists->toArray());
    }
}
