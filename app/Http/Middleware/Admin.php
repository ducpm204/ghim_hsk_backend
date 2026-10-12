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

            return redirect(route('admin.login.index', ['url_redirect' => url()->full()]));
        }

        return $next($request);
    }
}
