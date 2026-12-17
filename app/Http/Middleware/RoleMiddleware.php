<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('admin.login');
        }

        if (!empty($roles) && !in_array($admin->role ?? 'admin', $roles, true)) {
            abort(403, 'Forbidden: insufficient role permissions.');
        }

        return $next($request);
    }
}
