<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Http\Controllers\Api\v1;

use App\Domains\Identity\Authentication\Actions\RegisterUserAction;
use App\Domains\Identity\Authentication\DataTransferObjects\RegisterUserData;
use App\Domains\Identity\Authentication\Docs\SignUpDoc;
use App\Domains\Identity\Authentication\Http\Requests\SignUpRequest;
use App\Domains\Identity\Authentication\Http\Resources\AuthenticationResultResource;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;

final class SignUpController extends Controller
{
    use FormatsApiResponses, SignUpDoc;

    /**
     * Handle the incoming request.
     */
    public function __invoke(SignUpRequest $request, RegisterUserAction $action): \Illuminate\Http\JsonResponse
    {
        $data = RegisterUserData::fromRequest($request);

        $result = $action->execute($data);

        return $this->successResponse(
            new AuthenticationResultResource($result),
            'User registered successfully',
            201
        );
    }
}
