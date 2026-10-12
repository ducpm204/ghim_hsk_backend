<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class CustomRateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $limit = 1, $seconds = 2): Response
    {
        $key = sprintf('custom:%s', $request->ip());

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            return response()->json(['message' => 'Please wait...'], 200);
        }

        RateLimiter::hit($key, $seconds);

        return $next($request);
    }
}
