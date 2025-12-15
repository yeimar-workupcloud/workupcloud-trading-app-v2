<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Controllers;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Domains\Watchlists\Actions\AddTickerToWatchlistAction;
use App\Domains\Watchlists\Actions\ListWatchlistTickersAction;
use App\Domains\Watchlists\Actions\RemoveTickerFromWatchlistAction;
use App\Domains\Watchlists\Data\AddTickerToWatchlistData;
use App\Domains\Watchlists\Data\RemoveTickerFromWatchlistData;
use App\Domains\Watchlists\Docs\WatchlistTickerControllerDoc;
use App\Domains\Watchlists\Http\Requests\AddTickerToWatchlistRequest;
use App\Domains\Watchlists\Http\Resources\WatchlistTickerResource;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class WatchlistTickerController extends Controller
{
    use FormatsApiResponses;
    use WatchlistTickerControllerDoc;

    /**
     * List tickers in a watchlist
     */
    public function index(string $watchlistId, ListWatchlistTickersAction $action): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Ensure user owns watchlist
        $watchlist = $user->watchlists()->findOrFail($watchlistId);

        $watchlistTickers = $action->execute($watchlist);

        return $this->successResponse($watchlistTickers);
    }

    /**
     * Show a specific ticker in watchlist
     */
    public function show(string $watchlistId, string $ticker): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $watchlist = $user->watchlists()->findOrFail($watchlistId);

        $watchlistTicker = $watchlist->watchTickers()
            ->with('ticker')
            ->where('symbol', mb_strtoupper($ticker))
            ->firstOrFail();

        return $this->successResponse(new WatchlistTickerResource($watchlistTicker));
    }

    /**
     * Add ticker to watchlist
     */
    public function store(AddTickerToWatchlistRequest $request, string $watchlistId, AddTickerToWatchlistAction $action): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $watchlist = $user->watchlists()->findOrFail($watchlistId);

        $validated = $request->validated();

        $data = new AddTickerToWatchlistData(
            watchlist: $watchlist,
            symbol: $validated['ticker'],
            user: $user,
        );

        $result = $action->execute($data);

        $watchlistTicker = $watchlist->watchTickers()->findOrFail($result->id);

        return $this->successResponse(new WatchlistTickerResource($watchlistTicker), 'Ticker added to watchlist successfully', 201);
    }

    /**
     * Remove ticker from watchlist
     */
    public function destroy(string $watchlistId, string $ticker, RemoveTickerFromWatchlistAction $action): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $watchlist = $user->watchlists()->findOrFail($watchlistId);

        $tickerModel = $watchlist->tickers()->where('symbol', mb_strtoupper($ticker))->firstOrFail();

        $action->execute(new RemoveTickerFromWatchlistData(
            watchlist: $watchlist,
            ticker_id: $tickerModel->id
        ));

        return $this->successResponse(null, 'Ticker removed from watchlist successfully', 204);
    }
}
