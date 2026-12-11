<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseController;
use App\Http\Requests\Admin\UserRequest;
use App\Models\AdminActivity;
use App\Models\User;
use App\Repositories\User\UserInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
        $request->validate([
            'free_word' => ['nullable', 'string', 'max:255'],
            'search' => ['nullable', 'string', 'max:255'],
            'host' => ['nullable', 'boolean'],
            'sort' => ['sometimes', Rule::in(['user_name', 'email', 'mobile', 'host', 'created_at', 'last_login'])],
            'direction' => ['sometimes', Rule::in(['asc', 'desc'])],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);

        $users = $this->user->get($request->all());
        $request->session()->put('admin_users_index_url', $request->fullUrl());

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'filters' => [
                'search' => $request->input('free_word') ?? $request->input('search'),
                'host' => $request->input('host'),
                'per_page' => $users->perPage(),
                'sort' => $request->input('sort', 'created_at'),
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
            AdminActivity::record('created', $user);

            return redirect()->route('admin.users.index')->with('success', 'users.createSuccess');
        }

        return redirect()->back()->withInput()->with('error', 'users.createFailed');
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
            AdminActivity::record('updated', $user);

            return redirect()->route('admin.users.show', $user)->with('success', 'users.updateSuccess');
        }

        return redirect()->back()->withInput()->with('error', 'users.updateFailed');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($this->user->delete($user)) {
            AdminActivity::record('deleted', $user);

            return redirect()->route('admin.users.index')->with('success', 'users.deleteSuccess');
        }

        return redirect()->back()->withInput()->with('error', 'users.deleteInUse');

    }

    /**
     * AJAX endpoint to check if an email already exists.
     */
    public function checkEmail(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => ['bail', 'required', 'string', 'email', 'max:50'],
            'id' => ['bail', 'nullable', 'integer', 'min:1', 'exists:users,id'],
        ]);

        $excludeId = isset($data['id']) ? (int) $data['id'] : null;
        $exists = $this->user->emailExists($data['email'], $excludeId);

        return response()->json([
            'exists' => $exists,
        ]);
    }
}
