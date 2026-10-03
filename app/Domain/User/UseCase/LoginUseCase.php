<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Entity\AuthEntity;
use App\Exceptions\AuthenticationException;
use App\Http\Requests\API\User\LoginRequest;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
final class LoginUseCase
{
    public function __invoke(LoginRequest $request): AuthEntity
    {
        try {
            $credentials = $request->only('userName', 'password');
            $token = JWTAuth::attempt($credentials);

            if (!$token) {
                throw new AuthenticationException(message: "The username or password is incorrect.", statusCode: 401);
            }
        } catch (JWTException $e) {
            throw new AuthenticationException(previous: $e);
        }

        $user = JWTAuth::user();

        return $this->makeAuthEntity($token, [
            'id' => $user->id,
            'userName' => $user->userName,
            'email' => $user->email,
            'host' => $user->host,
        ]);
    }

    private function makeAuthEntity(string $token, array $userInfo): AuthEntity
    {
        return new AuthEntity(
            token: $token,
            userInfo: $userInfo
        );
    }
}
