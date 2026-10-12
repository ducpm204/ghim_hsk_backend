<?php

namespace App\Repositories\User;

use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserInterface
{
    /**
     * Get a paginated list of users.
     */
    public function get($request): LengthAwarePaginator;

    /**
     * Find a user by ID.
     */
    public function findById(int $id): ?User;

    /**
     * Create a new user.
     */
    public function create(array $data): User;

    /**
     * Update an existing user.
     */
    public function update(User $user, array $data): bool;

    /**
     * Check if email is already taken, ignoring soft deletes.
     */
    public function emailExists(string $email, ?int $excludeId = null): bool;

    /**
     * Delete a user.
     */
    public function delete(User $user): bool;

    /**
     * Find a user by email address.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Find a user by password reset token.
     */
    public function findByResetToken(string $token): ?User;
}
