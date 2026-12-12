<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\User;

use App\Domain\User\Domain\Entity\AuthEntity;
use App\Http\Resources\Api\User\LoginActionResource;

final class LoginActionResponder
{
    public function __invoke(AuthEntity $authEntity): LoginActionResource
    {
        $resourceAry = $this->makeAuthForResource($authEntity);

        return new LoginActionResource($resourceAry);
    }

    private function makeAuthForResource(AuthEntity $authEntity): array
    {
        return [
            'token' => $authEntity->getToken(),
            'userInfo' => $authEntity->getUserInfo(),
        ];
    }
}
