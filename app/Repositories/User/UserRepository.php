<?php

namespace App\Repositories\User;

use App\Components\CommonComponent;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Hash;

class UserRepository implements UserInterface
{
    protected User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function get($request): LengthAwarePaginator
    {
        $newSizeLimit = CommonComponent::newListLimitForUser($request);
        $userBuilder = $this->user->newQuery();

        // Support both free_word and search for compatibility
        $searchWord = $request['free_word'] ?? $request['search'] ?? '';

        if ($searchWord !== '') {
            $userBuilder->where(function ($q) use ($searchWord) {
                $q->orWhere(CommonComponent::escapeLikeSentence('user_name', $searchWord));
                $q->orWhere(CommonComponent::escapeLikeSentence('email', $searchWord));
            });
        }

        // Support other filters
        if (isset($request['host']) && $request['host'] !== '') {
            $userBuilder->where('host', (bool) $request['host']);
        }

        // Merge sorting parameters for compatibility with ColumnSortable
        $sort = $request['sort'] ?? 'updated_at';
        $direction = $request['direction'] ?? 'desc';

        request()->merge([
            'sort' => $sort,
            'direction' => $direction,
        ]);
        $users = $userBuilder->sortable(['updated_at' => 'desc'])->paginate($newSizeLimit)->withQueryString();

        // Check if the current page has no results but there are records overall
        if ($users->isEmpty() && $users->total() > 0) {
            Paginator::currentPageResolver(function () {
                return 1;
            });
            $users = $userBuilder->paginate($newSizeLimit, ['*'], 'page', 1)->withQueryString();
        }

        return $users;
    }

    public function findById(int $id): ?User
    {
        return $this->user->find($id);
    }

    public function create(array $data): User
    {
        if (isset($data['password'])) {
            $data['password_hash'] = Hash::make($data['password']);
        }

        return $this->user->create($data);
    }

    public function update(User $user, array $data): bool
    {
        if (isset($data['password']) && ! empty($data['password'])) {
            $data['password_hash'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        return $user->forceFill($data)->save();
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        return $this->user->newQuery()->withTrashed()
            ->where('email', $email)
            ->when($excludeId, function ($query, $excludeId) {
                $query->where('id', '!=', $excludeId);
            })
            ->exists();
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function findByEmail(string $email): ?User
    {
        return $this->user->newQuery()->where('email', $email)->first();
    }

    public function findByResetToken(string $token): ?User
    {
        return $this->user->newQuery()
            ->where('reset_password_token', $token)
            ->first();
    }
}
