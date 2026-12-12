<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Domain\Entity\UserEntity;
use App\Enums\StatusCode;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class GetUserUseCase
{
    public function __invoke(): UserEntity
    {
        return new UserEntity(
            user: JWTAuth::user(),
            statusCode: StatusCode::OK
        );
    }
}
