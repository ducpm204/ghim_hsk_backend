<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Entity\UserEntity;
use App\Domain\User\Repository\UserRepository;
use App\Http\Requests\API\User\RegisterUserRequest;
use Illuminate\Http\Request;

final class RegisterUserUseCase
{
    public function __construct(private readonly UserRepository $repository) {}

    public function __invoke(RegisterUserRequest $request): UserEntity
    {
        $user = $this->repository->store(new Request($request->validated()));
        abort_unless($user, 500);

        return new UserEntity($user, 201);
    }
}
