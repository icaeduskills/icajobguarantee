<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employability Tests Directory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-section { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 60px 0; }
        .test-card { border: none; border-radius: 12px; transition: transform 0.2s, box-shadow 0.2s; }
        .test-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    <div class="hero-section text-center">
        <div class="container">
            <h1 class="fw-bold">Employability Assessment Center</h1>
            <p class="lead text-white-50">Evaluate your skills and boost your job readiness with our online assessments.</p>
        </div>
    </div>

    <div class="container my-5">
        <div class="row">
            @forelse($tests as $test)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 test-card shadow-sm">
                        <div class="card-body p-4">
                            <span class="badge bg-primary mb-2">Employability Test</span>
                            <h5 class="card-title fw-bold text-dark">{{ $test->title }}</h5>
                            <p class="card-text text-muted small">
                                {{ Str::limit($test->description, 110, '...') }}
                            </p>
                            <hr>
                            <div class="d-flex justify-content-between text-secondary small mb-3">
                                <span><i class="bx bx-award"></i> {{ $test->total_marks }} Marks</span>
                                <span><i class="bx bx-time"></i> {{ $test->total_time_limit }} Mins</span>
                                <span><i class="bx bx-help-circle"></i> {{ $test->questions_count }} Qs</span>
                            </div>
                            <a href="{{ route('employability-test-instructions', $test->slug) }}" class="btn btn-primary w-100 fw-semibold">
                                Take Test <i class="bx bx-right-arrow-alt"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="bx bx-file-find display-1 text-muted"></i>
                    <h4 class="mt-3 text-muted">No Employability Tests Currently Active</h4>
                    <p class="text-muted">Please check back later for available skill assessments.</p>
                </div>
            @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $tests->links() }}
        </div>
    </div>

</body>
</html>
