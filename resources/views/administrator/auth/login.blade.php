@extends('administrator.layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    @if($isLocked)
                        <div class="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center" role="alert" id="adminLockoutAlert">
                            <div>
                                <strong>Access Temporarily Locked!</strong><br>
                                <small>Too many failed attempts. Please wait <span id="adminLockoutSeconds" data-seconds="{{ (int) $lockoutSeconds }}" class="badge bg-danger fw-bold fs-6">{{ $lockoutSeconds }}</span> seconds before trying again.</small>
                            </div>
                        </div>
                    @elseif($remainingAttempts < $maxAttempts)
                        <div class="alert alert-warning py-2 px-3 mb-3 d-flex align-items-center" role="alert">
                            <div>
                                <small><strong>Rate Limit Active:</strong> Invalid credentials. <strong>{{ $remainingAttempts }} of {{ $maxAttempts }} attempts remaining</strong> before temporary lockout.</small>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center" role="alert">
                            <small><strong>Security Notice:</strong> Rate limit active (<strong>{{ $maxAttempts }} of {{ $maxAttempts }} attempts remaining</strong>).</small>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('verify-login') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" id="adminSubmitBtn" class="btn btn-primary" {{ $isLocked ? 'disabled' : '' }}>
                                    <span id="adminBtnText">{{ $isLocked ? 'Locked (' . $lockoutSeconds . 's)' : __('Login') }}</span>
                                </button>

                                @if (Route::has('admin-password.request'))
                                    <a class="btn btn-link" href="{{ route('admin-password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
