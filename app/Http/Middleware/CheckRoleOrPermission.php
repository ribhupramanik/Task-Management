<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRoleOrPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role = null, $permission = null): Response
    {
         // Check if admin is logged in
        if (auth()->guard('admin')->check()) {
            $admin = auth()->guard('admin')->user();

            // Superadmin (role = admin)
            if ($admin->role === 'admin') {
                return $next($request);
            }

            // Subadmin with correct permission
            if ($admin->role === 'subadmin' && $admin->permissions) {
                $permissions = json_decode($admin->permissions, true);
                if (in_array($permission, $permissions)) {
                    return $next($request);
                }
            }
        }

        // Check if manager is logged in via user guard
        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role === $role) {
                return $next($request);
            }
        }

        // Otherwise, redirect or abort
        return redirect('/')->with('error', 'Unauthorized');
    }
}
