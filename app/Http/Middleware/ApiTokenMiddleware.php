<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    public function handle(Request $request, Closure $next, string ...$abilities)
    {
        $token = $request->bearerToken();
        if (!$token) return response()->json(['error' => 'Token diperlukan'], 401);
        $apiToken = ApiToken::findByPlainTextToken($token);
        if (!$apiToken || !$apiToken->isValid()) return response()->json(['error' => 'Token tidak valid atau sudah kadaluarsa'], 401);
        foreach ($abilities as $ability) {
            if (!$apiToken->can($ability)) {
                return response()->json(['error' => 'Token tidak memiliki izin untuk endpoint ini'], 403);
            }
        }
        $apiToken->update(['last_used_at' => now()]);
        auth()->login($apiToken->user);
        return $next($request);
    }
}
