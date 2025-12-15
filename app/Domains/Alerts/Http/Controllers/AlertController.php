<?php

declare(strict_types=1);

namespace App\Domains\Alerts\Http\Controllers;

use App\Domains\Alerts\Actions\CreateAlertAction;
use App\Domains\Alerts\Actions\DeleteAlertAction;
use App\Domains\Alerts\Actions\GetAlertAction;
use App\Domains\Alerts\Actions\ListAlertsAction;
use App\Domains\Alerts\Actions\UpdateAlertAction;
use App\Domains\Alerts\Docs\AlertsControllerDoc;
use App\Domains\Alerts\Http\Requests\StoreAlertRequest;
use App\Domains\Alerts\Http\Requests\UpdateAlertRequest;
use App\Domains\Alerts\Http\Resources\AlertResource;
use App\Domains\Alerts\Models\Alert;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class AlertController extends Controller
{
    use AlertsControllerDoc;
    use FormatsApiResponses;

    public function index(Request $request, ListAlertsAction $action): JsonResponse
    {
        $userId = $request->user()?->id;

        $alerts = $action->execute($userId);

        return $this->successResponse(AlertResource::collection($alerts), 'Alerts retrieved successfully');
    }

    public function store(StoreAlertRequest $request, CreateAlertAction $action): JsonResponse
    {
        $alert = $action->execute($request->toData(), $request->user());

        return $this->successResponse(new AlertResource($alert), 'Alert created successfully', 201);
    }

    public function show(Alert $alert, GetAlertAction $action): JsonResponse
    {
        $this->authorize('view', $alert);

        $alert = $action->execute($alert);

        return $this->successResponse(new AlertResource($alert), 'Alert retrieved successfully');
    }

    public function update(Alert $alert, UpdateAlertRequest $request, UpdateAlertAction $action): JsonResponse
    {
        $this->authorize('update', $alert);

        $alert = $action->execute($alert, $request->toData());

        return $this->successResponse(new AlertResource($alert), 'Alert updated successfully');
    }

    public function destroy(Alert $alert, DeleteAlertAction $action): JsonResponse
    {
        $this->authorize('delete', $alert);

        $action->execute($alert);

        return $this->successResponse(null, 'Alert deleted successfully', 204);
    }
}
