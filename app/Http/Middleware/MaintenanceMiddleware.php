<?php
namespace App\Http\Middleware;
use App\Models\MaintenanceSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
class MaintenanceMiddleware {
    public function handle(Request $request, Closure $next) {
        if ($request->is('install', 'install/*', 'maintenance', 'rpsl09iN', 'logout')) {
            return $next($request);
        }

        try {
            $m = MaintenanceSetting::current();
            if ($m->is_active && !in_array(auth()->user()?->role, ['super_admin'])) {
                return redirect()->route('maintenance.page');
            }
        } catch (\Throwable $e) {
            Log::warning('Maintenance mode check failed: ' . $e->getMessage());
            return $next($request);
        }

        return $next($request);
    }
}
