<?php

namespace App\Domains\Identity\Authentication\Actions\Password;

use App\Domains\Shared\Identity\Landlord\User\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

readonly class ResetPasswordAction
{
    /**
     * Reset the password for the given user based on the provided email, token, and new password.
     *
     * @param  string  $email  The email address of the user requesting a password reset.
     * @param  string  $token  The token required for verifying the password reset request.
     * @param  string  $password  The new password to be set for the user.
     * @return string The result of the password reset operation.
     */
    public function execute(string $email, string $token, string $password): string
    {
        return Password::reset(
            [
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $password,
                'token' => $token,
            ],
            static function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );
    }
}
