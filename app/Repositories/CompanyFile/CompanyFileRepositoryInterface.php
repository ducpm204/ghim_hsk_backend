<?php

namespace App\Repositories\CompanyFile;

use Illuminate\Support\Collection;

interface CompanyFileRepositoryInterface
{
    /**
     * Get all files for a specific company.
     */
    public function getFilesByCompany(int $companyId): Collection;

    /**
     * Find a file by ID.
     */
    public function find(int $id): ?object;

    /**
     * Create a file record for a company.
     */
    public function create(array $data): object;

    /**
     * Delete a file record.
     */
    public function delete(int $id): bool;
}
