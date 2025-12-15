<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\DataTransferObjects;

use App\Domains\Identity\User\Models\User;
use App\Domains\Shared\Contracts\ModelDataContract;
use Illuminate\Database\Eloquent\Model;

final readonly class UserData implements ModelDataContract
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public ?string $email_verified_at,
        public string $created_at,
        public string $updated_at,
    ) {}

    public static function fromModel(Model $model): UserData
    {
        /** @var User $model */
        return new self(
            id: $model->id,
            name: $model->name,
            email: $model->email,
            email_verified_at: $model->email_verified_at?->toISOString(),
            created_at: $model->created_at->toISOString(),
            updated_at: $model->updated_at->toISOString(),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'email_verified_at' => $this->email_verified_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
