<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\User;

use App\Domain\User\Domain\Entity\UserEntity;
use App\Http\Resources\Api\User\RegisterActionResource;

final class RegisterActionResponder
{
    public function __invoke(UserEntity $userEntity): RegisterActionResource
    {
        $resourceAry = $this->makeAuthForResource($userEntity);

        return new RegisterActionResource($resourceAry);
    }

    private function makeAuthForResource(UserEntity $userEntity): array
    {
        return [
            'user' => $userEntity->getUser(),
            'status_code' => $userEntity->getStatus(),
        ];
    }
}
