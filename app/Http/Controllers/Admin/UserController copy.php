<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Models\User;
use App\Http\Requests\Admin\UserRequest;
use App\Repositories\User\UserInterface;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends BaseController
{
    protected UserInterface $user;

    public function __construct(UserInterface $user)
    {
        $this->user = $user;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = $this->user->get($request->all());
        $request->session()->put('admin_users_index_url', $request->fullUrl());

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $request->input('free_word') ?? $request->input('search'),
                'role' => $request->input('role'),
                'status' => $request->input('status'),
                'per_page' => (int) $request->input('per_page', 10),
                'sort' => $request->input('sort', 'updated_at'),
                'direction' => $request->input('direction', 'desc'),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Admin/Users/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $user = $this->user->create($request->validated());

        if ($user) {
            return redirect()->route('admin.users.index')->with('success', __('messages.user_create_success'));
        }

        return redirect()->back()->withInput()->with('error', __('messages.user_create_failed'));
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return Inertia::render('Admin/Users/Show', [
            'user' => $user,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $updated = $this->user->update($user, $request->validated());

        if ($updated) {
            return redirect()->route('admin.users.show', $user)->with('success', __('messages.user_edit_success'));
        }

        return redirect()->back()->withInput()->with('error', __('messages.user_edit_failed'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($this->user->delete($user)) {
            return redirect()->route('admin.users.index')->with('success', __('messages.user_delete_success'));
        }
        return redirect()->back()->withInput()->with('error', __('messages.user_delete_failed'));

    }

    /**
     * AJAX endpoint to check if an email already exists.
     */
    public function checkEmail(Request $request)
    {
        $email = $request->input('email');
        $excludeId = $request->input('id');

        $exists = $this->user->emailExists($email, $excludeId ? (int)$excludeId : null);

        return response()->json([
            'exists' => $exists,
        ]);
    }
}
