<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\AssignGuard;
use App\Http\Middleware\JwtVerify;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Routing\Middleware\ThrottleRequests;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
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
            // 'custom.rate-limit' => CustomRateLimit::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
