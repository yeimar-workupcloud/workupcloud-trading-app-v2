<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Http\Controllers\Api\v1;

use App\Domains\Identity\Authentication\Actions\LoginUserAction;
use App\Domains\Identity\Authentication\Docs\SignInDoc;
use App\Domains\Identity\Authentication\Http\Requests\SignInRequest;
use App\Domains\Identity\Authentication\Http\Resources\AuthenticationResultResource;
use App\Domains\Shared\Traits\FormatsApiResponses;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

final class SignInController extends Controller
{
    use FormatsApiResponses, SignInDoc;

    public function __invoke(SignInRequest $signInRequest, LoginUserAction $loginUserAction): \Illuminate\Http\JsonResponse
    {
        if (! Auth::guard('web')->attempt($signInRequest->only('email', 'password'))) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $result = $loginUserAction->execute(
            email: $signInRequest->email,
            password: $signInRequest->password,
        );

        return $this->successResponse(
            new AuthenticationResultResource($result),
            'Sign-in successful'
        );
    }
}
