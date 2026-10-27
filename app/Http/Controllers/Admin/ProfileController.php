<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Models\AdminActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        $user = Auth::guard('admin')->user();

        return Inertia::render('Admin/Profile/Settings', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar ? Storage::disk('public')->url($user->avatar) : null,
            ],
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = Auth::guard('admin')->user();
        $data = $request->safe()->only(['name', 'email', 'password']);
        if (! $request->filled('password')) {
            unset($data['password']);
        }
        $oldAvatar = $user->avatar;
        $newAvatar = null;
        if ($request->hasFile('avatar')) {
            $newAvatar = $request->file('avatar')->store('avatars', 'public');
            if (! $newAvatar) {
                throw ValidationException::withMessages(['avatar' => __('validation.uploaded', ['attribute' => 'avatar'])]);
            }
            $data['avatar'] = $newAvatar;
        }

        try {
            DB::transaction(function () use ($user, $data): void {
                if (! $user->fill($data)->saveOrFail()) {
                    throw new RuntimeException('Unable to save admin profile.');
                }
                AdminActivity::record('updated', $user);
            });
        } catch (Throwable $exception) {
            if ($newAvatar) {
                Storage::disk('public')->delete($newAvatar);
            }
            throw $exception;
        }
        if ($newAvatar && $oldAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()->back()->with('success', 'profile.updateSuccess');
    }
}
