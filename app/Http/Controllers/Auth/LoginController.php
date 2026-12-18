<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/administrator';

    /**
     * Max login attempts before lockout.
     */
    protected $maxAttempts = 5;

    /**
     * Lockout decay time in minutes.
     */
    protected $decayMinutes = 1;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Get the IP-based rate limiting key.
     */
    protected function ipThrottleKey(Request $request)
    {
        return 'login_ip:' . $request->ip();
    }

    /**
     * Get real-time rate limit metrics.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    protected function getRateLimitMetrics(Request $request)
    {
        $ipKey = $this->ipThrottleKey($request);
        $maxAttempts = session('max_attempts', $this->maxAttempts());
        $rateAttempts = RateLimiter::attempts($ipKey);
        $lockoutSeconds = session('lockout_seconds', RateLimiter::availableIn($ipKey));
        $isLocked = $lockoutSeconds > 0;

        if (session()->has('attempts_left')) {
            $remainingAttempts = session('attempts_left');
        } else {
            $remainingAttempts = max(0, $maxAttempts - $rateAttempts);
        }

        return compact('maxAttempts', 'remainingAttempts', 'lockoutSeconds', 'isLocked');
    }

    /**
     * Show the application's login form.
     */
    public function showLoginForm(Request $request)
    {
        return view('auth.login', $this->getRateLimitMetrics($request));
    }

    /**
     * Handle a login request to the application.
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        $ipKey = $this->ipThrottleKey($request);
        $emailKey = $this->throttleKey($request);

        // Check if locked out either by IP or by Email
        $isIpLocked = RateLimiter::tooManyAttempts($ipKey, $this->maxAttempts());
        $isEmailLocked = RateLimiter::tooManyAttempts($emailKey, $this->maxAttempts());

        if ($isIpLocked || $isEmailLocked) {
            $this->fireLockoutEvent($request);

            $seconds = max(
                RateLimiter::availableIn($ipKey),
                RateLimiter::availableIn($emailKey)
            );

            return redirect()->back()
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => "Too many login attempts. Access is locked. Please try again in {$seconds} seconds.",
                ])
                ->with('lockout_seconds', $seconds);
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            // Clear attempts on successful login
            RateLimiter::clear($ipKey);
            RateLimiter::clear($emailKey);

            return $this->sendLoginResponse($request);
        }

        // Increment attempts on failure
        RateLimiter::hit($ipKey, $this->decayMinutes() * 60);
        RateLimiter::hit($emailKey, $this->decayMinutes() * 60);

        $ipAttempts = RateLimiter::attempts($ipKey);
        $remaining = max(0, $this->maxAttempts() - $ipAttempts);

        if ($remaining === 0) {
            $seconds = max(
                RateLimiter::availableIn($ipKey),
                RateLimiter::availableIn($emailKey)
            );

            return redirect()->back()
                ->withInput($request->only($this->username(), 'remember'))
                ->withErrors([
                    $this->username() => "Too many login attempts. Access is locked. Please try again in {$seconds} seconds.",
                ])
                ->with('lockout_seconds', $seconds);
        }

        return redirect()->back()
            ->withInput($request->only($this->username(), 'remember'))
            ->withErrors([
                $this->username() => trans('auth.failed'),
            ])
            ->with('attempts_left', $remaining)
            ->with('max_attempts', $this->maxAttempts());
    }
}
