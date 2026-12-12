<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\User;

use App\Domain\User\Domain\Entity\UserEntity;
use App\Http\Resources\Api\User\ProfileActionResource;

final class ProfileActionResponder
{
    public function __invoke(UserEntity $userEntity): ProfileActionResource
    {
        $resourceAry = $this->makeAuthForResource($userEntity);

        return new ProfileActionResource($resourceAry);
    }

    private function makeAuthForResource(UserEntity $userEntity): array
    {
        return [
            'user' => $userEntity->getUser(),
            'status_code' => $userEntity->getStatus(),
        ];
    }
}
