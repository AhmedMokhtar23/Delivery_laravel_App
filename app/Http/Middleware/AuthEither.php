<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthEither
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() || auth('sanctum')->check()) {
            return $next($request);
        }

        return response()->json([
            'message' => 'Unauthenticated'
        ], 401);
    }
}
