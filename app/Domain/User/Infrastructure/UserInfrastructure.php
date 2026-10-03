<?php

declare(strict_types=1);

namespace App\Domain\User\Infrastructure;

use App\Domain\User\Repository\UserRepository;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserInfrastructure implements UserRepository
{
    #[\Override] public function find(int $id): User
    {
        return User::where('id', $id)->firstOrFail();
    }

    #[\Override] public function saveLastLogin(User $user): bool
    {
        $user->last_login_at = Carbon::now();
        return $user->save();
    }

    public function getAll(Request $request): Collection
    {
        return User::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();
                $query->where(function ($query) use ($search): void {
                    $query->where('userName', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('firstName', 'like', "%{$search}%")
                        ->orWhere('lastName', 'like', "%{$search}%");
                });
            })
            ->latest('registeredAt')
            ->get();
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    public function store(Request $request): ?User
    {
        $user = new User();
        $user->userName = $request->input('userName');
        $user->firstName = $request->input('firstName');
        $user->middleName = $request->input('middleName');
        $user->lastName = $request->input('lastName');
        $user->mobile = $request->input('mobile');
        $user->email = $request->input('email');
        $user->passwordHash = Hash::make($request->input('password'));
        $user->host = $request->boolean('host');
        $user->registeredAt = now();
        $user->intro = $request->input('intro');
        $user->profile = $request->input('profile');

        return $user->save() ? $user : null;
    }

    public function update(Request $request, int $id): ?User
    {
        $user = $this->findById($id);
        if (!$user) {
            return null;
        }

        $user->userName = $request->input('userName', $user->userName);
        $user->firstName = $request->input('firstName', $user->firstName);
        $user->middleName = $request->input('middleName', $user->middleName);
        $user->lastName = $request->input('lastName', $user->lastName);
        $user->mobile = $request->input('mobile', $user->mobile);
        $user->email = $request->input('email', $user->email);
        $user->host = $request->has('host') ? $request->boolean('host') : $user->host;
        $user->intro = $request->input('intro', $user->intro);
        $user->profile = $request->input('profile', $user->profile);

        if ($request->filled('password')) {
            $user->passwordHash = Hash::make($request->input('password'));
        }

        return $user->save() ? $user->refresh() : null;
    }

    public function destroy(int $id): bool
    {
        $user = $this->findById($id);
        return $user ? (bool) $user->delete() : false;
    }
}
