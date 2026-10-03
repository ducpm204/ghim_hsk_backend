<?php

declare(strict_types=1);

namespace App\Domain\User\Entity;

use Illuminate\Database\Eloquent\Collection;

final class UsersEntity
{
    public function __construct(
        private readonly Collection $users,
        private readonly int $statusCode,
    ) {}

    public function getUsers(): Collection
    {
        return $this->users;
    }

    public function getStatus(): int
    {
        return $this->statusCode;
    }
}
