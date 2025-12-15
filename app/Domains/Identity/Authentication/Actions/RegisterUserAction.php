<?php

namespace App\Domains\Identity\Authentication\Actions;

use App\Domains\Identity\Authentication\DataTransferObjects\AuthenticationResultData;
use App\Domains\Identity\Authentication\DataTransferObjects\RegisterUserData;
use App\Domains\Identity\User\DataTransferObjects\TokenData;
use App\Domains\Identity\User\DataTransferObjects\UserData;
use App\Domains\Identity\User\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

readonly class RegisterUserAction
{
    /**
     * Handles the registration of a new user by persisting their information
     * to the database and returning authentication result data.
     *
     * @param  RegisterUserData  $data  The data required for user registration, including name, email, and password.
     * @return AuthenticationResultData Contains the result of the authentication process and user-related data.
     */
    public function execute(RegisterUserData $data): AuthenticationResultData
    {
        $user = User::query()->create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
        ]);
        $token = $user->createToken((string) Str::of('API Token')->append(' for ')->append($user->email));

        return new AuthenticationResultData(
            user: UserData::fromModel($user),
            token: TokenData::fromModel(
                model: $token,
                tokenType: 'Bearer',
                expireAt: null
            ),
        );
    }
}
