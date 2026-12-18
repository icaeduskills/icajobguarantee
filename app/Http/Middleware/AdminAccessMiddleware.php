<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('admin-login');
        }

        $user = Auth::user();

        // Check if user status is deactivated
        if (isset($user->status) && ($user->status === 0 || $user->status === '0' || $user->status === 'inactive')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('admin-login')->withErrors(['email' => 'Your account has been deactivated.']);
        }

        // Verify that user has administrative privileges (roles or permissions)
        $hasPrivileges = false;
        if (method_exists($user, 'roles')) {
            $hasPrivileges = $user->roles()->exists();
        }
        if (!$hasPrivileges && method_exists($user, 'permissions')) {
            $hasPrivileges = $user->permissions()->exists();
        }

        if (!$hasPrivileges) {
            abort(403, 'Access denied: You do not have administrative privileges.');
        }

        return $next($request);
    }
}

