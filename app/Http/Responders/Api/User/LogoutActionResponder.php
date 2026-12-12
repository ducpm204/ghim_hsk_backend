<?php

declare(strict_types=1);

namespace App\Http\Responders\Api\User;

use App\Domain\User\Domain\Entity\AuthEntity;
use App\Http\Resources\Api\User\LogoutActionResource;

final class LogoutActionResponder
{
    public function __invoke(AuthEntity $authEntity): LogoutActionResource
    {
        $resourceAry = $this->makeAuthForResource($authEntity);

        return new LogoutActionResource($resourceAry);
    }

    private function makeAuthForResource(AuthEntity $authEntity): array
    {
        return [
            'message' => $authEntity->getMessage(),
        ];
    }
}
