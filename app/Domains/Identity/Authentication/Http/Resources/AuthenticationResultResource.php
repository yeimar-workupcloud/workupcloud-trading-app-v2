<?php

declare(strict_types=1);

namespace App\Domains\Identity\Authentication\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class AuthenticationResultResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->user->id,
            'name' => $this->user->name,
            'email' => $this->user->email,
            'email_verified_at' => $this->user->email_verified_at,
            'token' => [
                'value' => $this->token->plainTextToken,
                'type' => 'Bearer',
                'abilities' => $this->token->abilities ?? [],
            ],
            'created_at' => $this->user->created_at,
            'updated_at' => $this->user->updated_at,
            '_links' => [
                'self' => url('/api/v1/user'),
                'watchlists' => url('/api/v1/watchlist'),
                'alerts' => url('/api/v1/alerts'),
                'sign-out' => url('/api/v1/auth/sign-out'),
                'sign-up' => url('/api/v1/auth/sign-up'),
                'sign-in' => url('/api/v1/auth/sign-in'),
            ],
        ];
    }
}
