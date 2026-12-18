@extends('administrator.layouts.admin')

@section('content')
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Register -->
            <div class="card">
                @if ($errors->any() && !$isLocked)
                    <div class="alert alert-danger m-3 mb-0">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center">
                        <a href="{{ route('website') }}" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                                <img src="{{ url('assets/frontend/images/logo.png') }}" class="width-60" />
                            </span>
                        </a>
                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-2">Welcome to ICA Online!</h4>
                    <p class="mb-3">Please sign-in to your account and start the adventure</p>
                    @if(session()->has('message'))
                        <div class="alert alert-danger">
                            {{ session()->get('message') }}
                        </div>
                    @endif

                    @if($isLocked)
                        <div class="alert alert-danger py-2 px-3 mb-3 d-flex align-items-center" role="alert" id="lockoutAlert">
                            <i class="bx bx-lock-alt me-2 fs-4 text-danger"></i>
                            <div>
                                <strong>Access Temporarily Locked!</strong><br>
                                <small>Too many failed attempts. Please wait <span id="lockoutSeconds" data-seconds="{{ (int) $lockoutSeconds }}" class="badge bg-danger fw-bold fs-6">{{ $lockoutSeconds }}</span> seconds before trying again.</small>
                            </div>
                        </div>
                    @elseif($remainingAttempts < $maxAttempts)
                        <div class="alert alert-warning py-2 px-3 mb-3 d-flex align-items-center" role="alert">
                            <i class="bx bx-error-circle me-2 fs-5 text-warning"></i>
                            <div>
                                <small><strong>Rate Limit Active:</strong> Invalid credentials. <strong>{{ $remainingAttempts }} of {{ $maxAttempts }} attempts remaining</strong> before temporary lockout.</small>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info py-2 px-3 mb-3 d-flex align-items-center" role="alert">
                            <i class="bx bx-shield-quarter me-2 fs-5 text-info"></i>
                            <div>
                                <small><strong>Security Notice:</strong> Rate limit active (<strong>{{ $maxAttempts }} of {{ $maxAttempts }} attempts remaining</strong>).</small>
                            </div>
                        </div>
                    @endif

                    <form id="formAuthentication" class="mb-3" action="{{ route('login') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email"
                                placeholder="Enter your email" autofocus {{ $isLocked ? 'disabled' : '' }}>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <div class="d-flex justify-content-between">
                                <label class="form-label" for="password">Password</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}">
                                        <small> {{ __('Forgot Password?') }}</small>
                                    </a>
                                @endif
                            </div>
                            <div class="input-group input-group-merge">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password" required
                                    autocomplete="current-password" {{ $isLocked ? 'disabled' : '' }}>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} {{ $isLocked ? 'disabled' : '' }} />
                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <button type="submit" id="submitBtn" class="btn btn-primary d-grid w-100" {{ $isLocked ? 'disabled' : '' }}>
                                <span id="btnText">{{ $isLocked ? 'Locked (' . $lockoutSeconds . 's)' : __('Sign in') }}</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /Register -->
        </div>
    </div>

@endsection