<?php

namespace App\Http\Middleware;

use App\Enums\StatusCode;
use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class JwtVerify
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if (! $user) {
                return response()->json(['status_code' => StatusCode::FORBIDDEN, 'message' => 'You are not logged in. Please log in.'], StatusCode::OK);
            }
        } catch (\Throwable $e) {
            return response()->json(['status_code' => StatusCode::FORBIDDEN, 'message' => 'You are not logged in. Please log in.'], StatusCode::OK);
        }

        return $next($request);
    }
}
