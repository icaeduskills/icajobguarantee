<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AdminAuthController extends Controller
{
    public function login(Request $request)
    {
        $ipKey = 'login_ip:' . $request->ip();
        $maxAttempts = session('max_attempts', 5);
        $rateAttempts = RateLimiter::attempts($ipKey);
        $lockoutSeconds = session('lockout_seconds', RateLimiter::availableIn($ipKey));
        $isLocked = $lockoutSeconds > 0;

        if (session()->has('attempts_left')) {
            $remainingAttempts = session('attempts_left');
        } else {
            $remainingAttempts = max(0, $maxAttempts - $rateAttempts);
        }

        return view('administrator.auth.login', compact('maxAttempts', 'remainingAttempts', 'lockoutSeconds', 'isLocked'));
    }

    public function logout(Request $request)
    {
        auth()->guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin-login')->with('success', 'You have been logged out successfully.');
    }
}
