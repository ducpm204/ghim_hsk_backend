<?php

declare(strict_types=1);

namespace App\Domain\User\Repository;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

interface UserRepository
{
    public function find(int $id): User;

    public function saveLastLogin(User $user): bool;

    public function getAll(Request $request): Collection;

    public function findById(int $id): ?User;

    public function store(Request $request): ?User;

    public function update(Request $request, int $id): ?User;

    public function destroy(int $id): bool;
}
