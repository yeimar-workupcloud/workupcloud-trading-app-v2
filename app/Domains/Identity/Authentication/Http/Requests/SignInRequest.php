<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class SignInRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],

        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
