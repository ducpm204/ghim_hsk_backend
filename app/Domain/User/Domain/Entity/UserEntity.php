<?php

declare(strict_types=1);

namespace App\Domain\User\Domain\Entity;

use App\Models\User;

class UserEntity
{
    private ?User $user;

    private int $statusCode;

    public function __construct(?User $user, int $statusCode)
    {
        $this->setUser($user);
        $this->setStatus($statusCode);
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): void
    {
        $this->user = $user;
    }

    public function getStatus(): int
    {
        return $this->statusCode;
    }

    public function setStatus(int $statusCode): void
    {
        $this->statusCode = $statusCode;
    }
}
