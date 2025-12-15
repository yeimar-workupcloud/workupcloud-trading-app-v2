<?php

namespace App\Domains\Identity\Authentication\Actions;

use App\Domains\Identity\Authentication\DataTransferObjects\AuthenticationResultData;
use App\Domains\Identity\User\DataTransferObjects\TokenData;
use App\Domains\Identity\User\DataTransferObjects\UserData;
use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Identity\Authentication\Exceptions\InvalidCredentialsException;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

readonly class LoginUserAction
{
    /**
     * Authenticate a user based on the provided email and password and log them into the system.
     *
     * @param  string  $email  The email address of the user.
     * @param  string  $password  The password of the user.
     * @return AuthenticationResultData Contains authenticated user details.
     *
     * @throws InvalidCredentialsException If the credentials are invalid.
     */
    public function execute(string $email, string $password): AuthenticationResultData
    {
        $user = User::query()->where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            throw new InvalidCredentialsException('The provided credentials are incorrect.');
        }

        /** @var AuthenticatableContract $authenticatableUser */
        Auth::guard('web')->attempt(['email' => $email, 'password' => $password]);
        $token = $user->createToken((string) Str::of('API Token')->append(' for ')->append($user->email));

        return new AuthenticationResultData(
            user: UserData::fromModel($user),
            token: TokenData::fromModel(
                model: $token,
                tokenType: 'Bearer',
                expireAt: null
            )
        );
    }
}
