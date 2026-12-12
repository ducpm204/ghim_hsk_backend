<?php

declare(strict_types=1);

namespace App\Domain\User\Domain\Repository;

use App\Models\User;
use Illuminate\Http\Request;

interface UserRepository
{
    public function find(int $id): User;

    public function saveLastLogin(User $user): bool;

    public function findById(int $id): ?User;

    public function store(Request $request): ?User;
}
