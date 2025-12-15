<?php

declare(strict_types=1);

namespace App\Domains\Tickers\Http\Controllers;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Domains\Tickers\Actions\CreateTickerAction;
use App\Domains\Tickers\Actions\DeleteTickerAction;
use App\Domains\Tickers\Actions\ListTickersAction;
use App\Domains\Tickers\Actions\UpdateTickerAction;
use App\Domains\Tickers\Actions\UpdateTickerQuoteAction;
use App\Domains\Tickers\Docs\TickerControllerDoc;
use App\Domains\Tickers\Http\Requests\IndexTickersRequest;
use App\Domains\Tickers\Http\Requests\StoreTickerRequest;
use App\Domains\Tickers\Http\Requests\UpdateTickerRequest;
use App\Domains\Tickers\Http\Resources\TickerResource;
use App\Domains\Tickers\Models\Ticker;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

final class TickerController extends Controller
{
    use FormatsApiResponses;
    use TickerControllerDoc;

    public function index(IndexTickersRequest $request, ListTickersAction $action): JsonResponse
    {
        $tickers = $action->execute();

        return $this->successResponse($tickers);
    }

    public function store(StoreTickerRequest $request, CreateTickerAction $action): JsonResponse
    {
        $ticker = $action->execute($request->toData());

        return $this->successResponse(new TickerResource($ticker), 'Ticker created successfully', 201);
    }

    public function show(Ticker $ticker): JsonResponse
    {
        return $this->successResponse(new TickerResource($ticker), 'Ticker retrieved successfully');
    }

    public function update(Ticker $ticker, UpdateTickerRequest $request, UpdateTickerAction $action): JsonResponse
    {
        $updatedTicker = $action->execute($ticker, $request->toData());

        return $this->successResponse(new TickerResource($updatedTicker), 'Ticker updated successfully');
    }

    public function destroy(Ticker $ticker, DeleteTickerAction $action): JsonResponse
    {
        $action->execute($ticker);

        return $this->successResponse(null, 'Ticker deleted successfully', 200);
    }

    public function quote(Ticker $ticker, UpdateTickerQuoteAction $action): JsonResponse
    {
        /** @var User|null $user */
        $user = Auth::user();

        $updatedTicker = $action->execute($ticker, $user);

        return $this->successResponse(new TickerResource($updatedTicker), 'Ticker quote retrieved successfully');
    }

    public function history(string $symbol, \Illuminate\Http\Request $request): JsonResponse
    {
        return $this->errorResponse(501, 'NOT_IMPLEMENTED', 'Not Implemented', 'History endpoint not implemented yet');
    }
}
