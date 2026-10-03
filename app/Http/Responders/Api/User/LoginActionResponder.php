<?php

namespace App\Http\Responders\Api\User;

use App\Domain\User\Entity\AuthEntity;
use App\Http\Resources\Api\User\LoginActionResource;

/**
 */
final class LoginActionResponder
{
    /**
     * @param AuthEntity $authEntity
     * @return LoginActionResource
     */
    public function __invoke(AuthEntity $authEntity): LoginActionResource
    {
        $resourceAry = $this->makeAuthForResource($authEntity);
        return new LoginActionResource($resourceAry);
    }

    /**
     * @param  AuthEntity  $authEntity
     *
     * @return array
     */
    private function makeAuthForResource(AuthEntity $authEntity)
    {
        return [
            'token' => $authEntity->getToken(),
            'userInfo' => $authEntity->getUserInfo(),
        ];
    }
}