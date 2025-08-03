<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubadminPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $permission): Response
    {
        $admin = auth()->guard('admin')->user();

        // Always allow superadmin (admin)
        if ($admin->role === 'admin') {
            return $next($request);
        }

        // Check subadmin permissions
        $permissions = json_decode($admin->permissions, true);
        if (is_array($permissions) && in_array($permission, $permissions)) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
