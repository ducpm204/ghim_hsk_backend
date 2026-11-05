<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('admin')->check()) {
            $routeName = \Route::currentRouteName();
            if ($request->ajax() || in_array($routeName, ['admin.user.destroy'])) {
                abort(401, 'This operation is not permitted.');
            }

            return redirect()->guest(route('admin.login.index'));
        }

        if (Auth::guard('admin')->user()->status !== 'active') {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login.index')->withErrors(['email' => __('admin::auth.status_blocked')]);
        }

        return $next($request);
    }
}
