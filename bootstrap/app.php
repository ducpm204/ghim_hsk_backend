<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\AdminHandleInertiaRequests;
use App\Http\Middleware\AssignGuard;
use App\Http\Middleware\CustomRateLimit;
use App\Http\Middleware\JwtVerify;
use App\Http\Middleware\SiteAdmin;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        using: function () {
            Route::middleware(['web', 'siteAdmin'])
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::middleware('apiMiddleware')
                ->prefix('api/v1')
                ->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['locale', 'appearance']);
        $middleware->appendToGroup('siteAdmin', [
            SiteAdmin::class,
            AdminHandleInertiaRequests::class,
        ]);

        $middleware->appendToGroup('apiMiddleware', [
            'assign.guard:api',
            SubstituteBindings::class,
        ]);
        $middleware->alias([
            'assign.guard' => AssignGuard::class,
            'admin' => Admin::class,
            'throttle' => ThrottleRequests::class,
            'jwt.verify' => JwtVerify::class,
            'auth.jwt' => Authenticate::class,
            'custom.rate-limit' => CustomRateLimit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['old_password']);

        $exceptions->render(function (ThrottleRequestsException $exception, Request $request): ?RedirectResponse {
            if (! $request->routeIs('admin.login.store') || ! $request->header('X-Inertia')) {
                return null;
            }

            $seconds = (int) ($exception->getHeaders()['Retry-After'] ?? 60);

            return redirect()->route('admin.login.index')
                ->withErrors(['email' => __('admin::auth.throttle', ['seconds' => $seconds])])
                ->withInput($request->only('email'));
        });

        $exceptions->render(function (Exception $e, Request $request) {
            if ($request->is('api/*')) {
                $statusCode = 500;
                try {
                    $statusCode = $e->getStatusCode();
                } catch (Throwable $th) {
                }

                return response()->json([
                    'message' => $e->getMessage(),
                    'status_code' => $statusCode,
                ]);
            }
        });
    })->create();
