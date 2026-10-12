<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\User\UserInterface;
use App\Http\Requests\Admin\ProfileUpdateRequest;
use App\Components\CommonComponent;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProfileController extends Controller
{
    protected UserInterface $userRepository;

    public function __construct(UserInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function edit()
    {
        $user = Auth::guard('admin')->user();
        
        return Inertia::render('Admin/Profile/Settings', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $user->avatar ? CommonComponent::getFullUrl($user->avatar) : null,
            ]
        ]);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = Auth::guard('admin')->user();
        $data = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                CommonComponent::deleteFile(dirname($user->avatar), basename($user->avatar));
            }
            $file = $request->file('avatar');
            $fileName = CommonComponent::uploadFileName($file->getClientOriginalExtension());
            $path = CommonComponent::uploadFile('avatars', $file, $fileName);
            if ($path) {
                $data['avatar'] = $path;
            }
        }

        if ($request->filled('password')) {
            $data['password'] = $request->input('password');
        }

        $this->userRepository->update($user, $data);

        return redirect()->back()->with('success', __('messages.profile_update_success'));
    }
}
