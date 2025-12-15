<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Http\Controllers;

use App\Domains\Identity\User\Actions\ListUsersAction;
use App\Domains\Identity\User\Docs\IdentityControllerDoc;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserController extends Controller
{
    use FormatsApiResponses;
    use IdentityControllerDoc;

    public function index(ListUsersAction $action): JsonResponse
    {
        $users = $action->execute();

        return $this->successResponse($users);
    }

    public function show(User $user): JsonResponse
    {
        return $this->successResponse(new UserResource($user));
    }

    public function update(Request $request, User $user, UpdateUserProfileAction $action): JsonResponse
    {
        $data = new UserProfileData(
            name: $request->string('name')->toString() ?: null,
            password: $request->string('password')->toString() ?: null,
        );

        $updatedUser = $action->execute($user, $data);

        return $this->successResponse(
            new UserResource($updatedUser),
            'User profile updated successfully'
        );
    }
}
