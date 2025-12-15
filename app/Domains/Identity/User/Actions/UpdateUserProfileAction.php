<?php

declare(strict_types=1);

namespace App\Domains\Identity\User\Actions;

use App\Domains\Identity\User\DataTransferObjects\UserData;
use App\Domains\Identity\User\DataTransferObjects\UserProfileData;
use App\Domains\Identity\User\Models\User;

final class UpdateUserProfileAction
{
    public function execute(User $user, UserProfileData $data): UserData
    {
        $user->update($data->toArray());

        return UserData::fromModel($user);
    }
}
