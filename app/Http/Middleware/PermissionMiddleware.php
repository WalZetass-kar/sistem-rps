<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string ...$permissions): \Symfony\Component\HttpFoundation\Response
    {
        if (!auth()->check()) return redirect()->route('login');

        foreach ($permissions as $perm) {
            if (auth()->user()->hasPermission($perm)) return $next($request);
        }

        abort(403, 'Anda tidak memiliki izin untuk aksi ini.');
    }
}
