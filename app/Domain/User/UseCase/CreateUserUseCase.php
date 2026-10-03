<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Entity\UserCrudEntity;
use App\Domain\User\Repository\UserRepository;
use App\Enums\StatusCode;
use App\Http\Requests\API\User\UserCrudRequest;

final class CreateUserUseCase
{
    public function __construct(private readonly UserRepository $repository) {}

    public function __invoke(UserCrudRequest $request): UserCrudEntity
    {
        $user = $this->repository->store($request);
        return new UserCrudEntity($user, $user ? StatusCode::OK : StatusCode::INTERNAL_ERR);
    }
}
