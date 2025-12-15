<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Http\Controllers\Api\v1;

use App\Domains\Identity\Authentication\Docs\MeDoc;
use App\Domains\Identity\User\Http\Resources\UserResource;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class MeController extends Controller
{
    use FormatsApiResponses, MeDoc;

    public function __invoke(Request $request): JsonResponse
    {
        return $this->successResponse(
            new UserResource($request->user()),
            'Authenticated user retrieved successfully.'
        );
    }
}
