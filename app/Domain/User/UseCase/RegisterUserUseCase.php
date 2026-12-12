<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Domain\Entity\UserEntity;
use App\Domain\User\Domain\Repository\UserRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\User\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;

final class RegisterUserUseCase
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function __invoke(RegisterUserRequest $request): UserEntity
    {
        $user = $this->userRepository->store(new Request($request->validated()));
        abort_unless($user, StatusCode::INTERNAL_ERR);

        return $this->makeEntity($user, StatusCode::CREATED);
    }

    private function makeEntity(?User $user, int $statusCode): UserEntity
    {
        return new UserEntity(
            user: $user,
            statusCode: $statusCode
        );
    }
}
