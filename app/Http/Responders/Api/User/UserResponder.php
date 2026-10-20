<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\User;

use App\Domain\User\Entity\UserEntity;
use App\Http\Resources\Api\User\UserResource;

final class UserResponder
{
    public function user(UserEntity $entity): UserResource
    {
        return new UserResource([
            'user' => $entity->getUser(),
            'status_code' => $entity->getStatus(),
        ]);
    }
}
