<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'has_schwab_connection' => $this->hasSchwabConnection(),
            'email_verified_at' => $this->email_verified_at->toISO8601String(),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            '_links' => [
                'self' => url('/api/v1/user'),
                'watchlists' => url('/api/v1/watchlist'),
                'alerts' => url('/api/v1/alerts'),
            ],
        ];
    }
}
