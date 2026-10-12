<?php

namespace App\Repositories\Company;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface CompanyRepositoryInterface
{
    /**
     * Get all companies.
     */
    public function all(): Collection;

    /**
     * Get paginated companies with filters.
     */
    public function getPaginated(array $filters, int $perPage): LengthAwarePaginator;

    /**
     * Find a company by ID.
     */
    public function find(int $id): ?object;

    /**
     * Find a company by unique code.
     */
    public function findByCode(string $code): ?object;

    /**
     * Create a new company.
     */
    public function create(array $data): object;

    /**
     * Update a company.
     */
    public function update(int $id, array $data): bool;

    /**
     * Delete a company.
     */
    public function delete(int $id): bool;
}
