<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use App\Models\User;

final class UserCrudEntity
{
    public function __construct(
        private readonly ?User $user,
        private readonly int $statusCode,
    ) {}

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function getStatus(): int
    {
        return $this->statusCode;
    }
}
