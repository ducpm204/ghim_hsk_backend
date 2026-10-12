<?php

namespace App\Repositories\Company;

use App\Components\CommonComponent;
use App\Models\Company;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;

class CompanyRepository implements CompanyRepositoryInterface
{
    public function all(): Collection
    {
        return Company::orderBy('name', 'asc')->get();
    }

    public function getPaginated(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Company::query();

        $searchWord = $filters['free_word'] ?? $filters['search'] ?? '';

        if ($searchWord !== '') {
            $query->where(function ($q) use ($searchWord) {
                $q->orWhere(CommonComponent::escapeLikeSentence('name', $searchWord));
                $q->orWhere(CommonComponent::escapeLikeSentence('code', $searchWord));
                $q->orWhere(CommonComponent::escapeLikeSentence('address', $searchWord));
                $q->orWhere(CommonComponent::escapeLikeSentence('phone', $searchWord));
            });
        }

        $sort = $filters['sort'] ?? 'created_at';
        $direction = $filters['direction'] ?? 'desc';

        // White-list allowed sorting fields
        $allowedSorts = ['name', 'code', 'address', 'phone', 'created_at', 'updated_at'];
        if (in_array($sort, $allowedSorts)) {
            $query->orderBy($sort, $direction === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $companies = $query->paginate($perPage);

        if ($companies->isEmpty() && $companies->total() > 0) {
            Paginator::currentPageResolver(function () {
                return 1;
            });
            $companies = $query->paginate($perPage);
        }

        return $companies;
    }

    public function find(int $id): ?object
    {
        return Company::find($id);
    }

    public function findByCode(string $code): ?object
    {
        return Company::where('code', $code)->first();
    }

    public function create(array $data): object
    {
        return Company::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $company = Company::find($id);
        if (! $company) {
            return false;
        }

        return $company->update($data);
    }

    public function delete(int $id): bool
    {
        $company = Company::find($id);
        if (! $company) {
            return false;
        }

        return $company->delete();
    }
}
