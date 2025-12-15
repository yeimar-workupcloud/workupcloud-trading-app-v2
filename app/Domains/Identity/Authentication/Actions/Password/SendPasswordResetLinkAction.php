<?php

namespace App\Domains\Identity\Authentication\Actions\Password;

use Illuminate\Support\Facades\Password;

readonly class SendPasswordResetLinkAction
{
    /**
     * Handle the process of sending a password-reset link to the provided email address.
     *
     * @param  string  $email  The email address to which the password-reset link will be sent.
     * @return string The response status after attempting to send the reset link.
     */
    public function execute(string $email): string
    {
        return Password::sendResetLink(['email' => $email]);
    }
}
