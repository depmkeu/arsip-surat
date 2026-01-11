<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $header = $request->header('Authorization', '');
        $token = null;

        if (preg_match('/Bearer\s+(.*)$/i', $header, $m)) {
            $token = trim($m[1]);
        }

        if (!$token) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $hash = hash('sha256', $token);
        $user = User::where('api_token', $hash)->first();

        if (!$user) {
            return response()->json(['message' => 'Invalid token'], 401);
        }

        // set current user for request
        auth()->setUser($user);

        return $next($request);
    }
}
