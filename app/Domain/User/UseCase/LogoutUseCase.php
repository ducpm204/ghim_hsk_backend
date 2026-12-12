<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Domain\Entity\AuthEntity;
use App\Domain\User\Domain\Repository\UserRepository;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class LogoutUseCase
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function __invoke(): AuthEntity
    {
        JWTAuth::parseToken()->invalidate(true);
        \Session::flush();

        return new AuthEntity(
            message: 'Successfully logged out',
        );
    }
}
