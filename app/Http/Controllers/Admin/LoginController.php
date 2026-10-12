<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\AdminLoginRequest;
use App\Repositories\Admin\AdminInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    private $admin;
    public function __construct(AdminInterface $admin)
    {
        $this->admin = $admin;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Inertia\Response
     */
    public function index(Request $request): Response|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect(route('admin.dashboard.index'));
        }
        return Inertia::render('Auth/Login', [
            'data' => [
                'title' => 'Sign in',
                'request' => $request->all(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminLoginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials, $request->remember_me ?? false)) {
            if (!$this->admin->saveLoginHistory()) {
                Auth::guard('admin')->logout();
                return redirect('/');
            }
            return redirect($request->url_redirect ? $request->url_redirect : route('admin.dashboard.index'));
        }
        return Inertia::render('Auth/Login', [
            'data' => [
                'title' => 'Sign in',
                'message' => 'Login ID and password do not match.',
                'request' => $request->all(),
            ],
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect(route('admin.login.index'));
    }
}
