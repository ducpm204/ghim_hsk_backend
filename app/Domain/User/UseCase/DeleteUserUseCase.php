<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Entity\UserCrudEntity;
use App\Domain\User\Repository\UserRepository;
use App\Enums\StatusCode;

final class DeleteUserUseCase
{
    public function __construct(private readonly UserRepository $repository) {}

    public function __invoke(int $id): UserCrudEntity
    {
        $deleted = $this->repository->destroy($id);
        return new UserCrudEntity(null, $deleted ? StatusCode::OK : StatusCode::NOT_FOUND);
    }
}
