<?php

declare(strict_types=1);

namespace App\Domain\User\UseCase;

use App\Domain\User\Entity\UsersEntity;
use App\Domain\User\Repository\UserRepository;
use App\Enums\StatusCode;
use Illuminate\Http\Request;

final class GetUsersUseCase
{
    public function __construct(private readonly UserRepository $repository) {}

    public function __invoke(Request $request): UsersEntity
    {
        return new UsersEntity($this->repository->getAll($request), StatusCode::OK);
    }
}
