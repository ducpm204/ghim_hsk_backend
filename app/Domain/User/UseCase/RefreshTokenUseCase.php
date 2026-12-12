<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Domain\Entity\AuthEntity;
use App\Exceptions\AuthenticationException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class RefreshTokenUseCase
{
    public function __invoke(): AuthEntity
    {
        try {
            $token = JWTAuth::parseToken()->refresh();
            JWTAuth::setToken($token);
            $user = auth('api')->setToken($token)->user();
        } catch (JWTException $e) {
            throw new AuthenticationException(previous: $e);
        }

        if (! $user) {
            throw new AuthenticationException;
        }

        return new AuthEntity(token: $token, userInfo: [
            'id' => $user->id,
            'user_name' => $user->user_name,
            'email' => $user->email,
            'host' => $user->host,
        ]);
    }
}
