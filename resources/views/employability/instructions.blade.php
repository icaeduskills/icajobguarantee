<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructions - {{ $test->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .instructions-card { border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .header-bg { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; border-radius: 16px 16px 0 0; padding: 30px; }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card instructions-card">
                <div class="header-bg">
                    <h3 class="fw-bold mb-1">{{ $test->title }}</h3>
                    <p class="mb-0 text-white-50">Please review the rules and fill in your details before starting the exam.</p>
                </div>
                <div class="card-body p-4">
                    <div class="row text-center mb-4">
                        <div class="col-md-3 col-6 mb-2">
                            <div class="p-3 bg-light rounded">
                                <i class="bx bx-award text-primary fs-3"></i>
                                <div class="fw-bold fs-5 mt-1">{{ $test->total_marks }}</div>
                                <div class="text-muted small">Total Marks</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <div class="p-3 bg-light rounded">
                                <i class="bx bx-time text-primary fs-3"></i>
                                <div class="fw-bold fs-5 mt-1">{{ $test->total_time_limit }} Mins</div>
                                <div class="text-muted small">Time Limit</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <div class="p-3 bg-light rounded">
                                <i class="bx bx-check-circle text-primary fs-3"></i>
                                <div class="fw-bold fs-5 mt-1">{{ $test->pass_marks }}</div>
                                <div class="text-muted small">Pass Marks</div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <div class="p-3 bg-light rounded">
                                <i class="bx bx-shield-quarter text-danger fs-3"></i>
                                <div class="fw-bold fs-5 mt-1">Secured</div>
                                <div class="text-muted small">Anti-Cheat Mode</div>
                            </div>
                        </div>
                    </div>

                    <h5 class="fw-bold text-dark mb-3"><i class="bx bx-info-circle text-primary"></i> Test Instructions:</h5>
                    <div class="instructions-content p-3 bg-light rounded mb-4">
                        {!! $test->instructions ?? '<p>Please read all questions carefully. Ensure you click Submit Test before the timer ends.</p>' !!}
                    </div>

                    <div class="alert alert-warning border-0 d-flex align-items-center mb-4">
                        <i class="bx bx-error-circle fs-3 me-3"></i>
                        <div>
                            <strong>Security Notice:</strong>
                            <br>
                            This test is protected under strict examination rules. Right-clicking, viewing source, copying content, opening DevTools inspect elements, or navigating away from the page during the exam will be automatically logged and blocked.
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold text-dark mb-3"><i class="bx bx-user-pin text-primary"></i> Candidate Information:</h5>
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <form action="{{ route('employability-test-start', $test->slug) }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold" for="candidate_name">Full Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('candidate_name') is-invalid @enderror" id="candidate_name" name="candidate_name" value="{{ old('candidate_name', auth()->check() ? auth()->user()->name : '') }}" placeholder="Enter your full name" required>
                                @error('candidate_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold" for="candidate_phone">Phone Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-lg @error('candidate_phone') is-invalid @enderror" id="candidate_phone" name="candidate_phone" value="{{ old('candidate_phone') }}" placeholder="10-digit mobile number" required>
                                @error('candidate_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="agree_terms" required>
                            <label class="form-check-label text-muted" for="agree_terms">
                                I have read all instructions carefully and agree to comply with the proctored test environment rules.
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">
                                Start Examination Now <i class="bx bx-right-arrow-alt"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
