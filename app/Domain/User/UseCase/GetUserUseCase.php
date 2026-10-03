<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Entity\UserCrudEntity;
use App\Domain\User\Repository\UserRepository;
use App\Enums\StatusCode;

final class GetUserUseCase
{
    public function __construct(private readonly UserRepository $repository) {}

    public function __invoke(int $id): UserCrudEntity
    {
        $user = $this->repository->findById($id);
        return new UserCrudEntity($user, $user ? StatusCode::OK : StatusCode::NOT_FOUND);
    }
}
