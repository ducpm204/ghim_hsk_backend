<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\User;

use App\Domain\User\Entity\UserCrudEntity;
use App\Domain\User\Entity\UsersEntity;
use App\Http\Resources\Api\User\UserCrudResource;

final class UserCrudResponder
{
    public function users(UsersEntity $entity): UserCrudResource
    {
        return new UserCrudResource([
            'users' => $entity->getUsers(),
            'status_code' => $entity->getStatus(),
        ]);
    }

    public function user(UserCrudEntity $entity): UserCrudResource
    {
        return new UserCrudResource([
            'user' => $entity->getUser(),
            'status_code' => $entity->getStatus(),
        ]);
    }
}
