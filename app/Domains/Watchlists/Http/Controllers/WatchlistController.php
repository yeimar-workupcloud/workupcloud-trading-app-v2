<?php

declare(strict_types=1);

namespace App\Domains\Watchlists\Http\Controllers;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Domains\Watchlists\Actions\CreateWatchlistAction;
use App\Domains\Watchlists\Actions\DeleteWatchlistAction;
use App\Domains\Watchlists\Actions\ListWatchlistsAction;
use App\Domains\Watchlists\Actions\UpdateWatchlistAction;
use App\Domains\Watchlists\Docs\WatchlistsControllerDoc;
use App\Domains\Watchlists\Http\Requests\StoreWatchlistRequest;
use App\Domains\Watchlists\Http\Requests\UpdateWatchlistRequest;
use App\Domains\Watchlists\Http\Resources\WatchlistResource;
use App\Domains\Watchlists\Models\Watchlist;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class WatchlistController extends Controller
{
    use FormatsApiResponses;
    use WatchlistsControllerDoc;

    public function index(Request $request, ListWatchlistsAction $action): JsonResponse
    {
        $watchlists = $action->execute($request->user()->id);

        return $this->successResponse($watchlists, 'Watchlist retrieved successfully');
    }

    public function store(StoreWatchlistRequest $request, CreateWatchlistAction $action): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $watchlist = $action->execute($request->toData(), $user);

        return $this->successResponse(new WatchlistResource($watchlist), 'Watchlist created successfully', 201);
    }

    public function show(Watchlist $watchlist): JsonResponse
    {
        return $this->successResponse(new WatchlistResource($watchlist), 'Watchlist retrieved successfully');
    }

    public function update(UpdateWatchlistRequest $request, Watchlist $watchlist, UpdateWatchlistAction $action): JsonResponse
    {
        $watchlist = $action->execute($watchlist, $request->toData());

        return $this->successResponse(new WatchlistResource($watchlist), 'Watchlist updated successfully');
    }

    public function destroy(Watchlist $watchlist, DeleteWatchlistAction $action): JsonResponse
    {
        $action->execute($watchlist);

        return $this->successResponse(null, 'Watchlist deleted successfully', 204);
    }
}
