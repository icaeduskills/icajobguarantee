<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Result - {{ $test->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .result-card { border-radius: 16px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.08); overflow: hidden; }
        .result-header { padding: 40px 20px; text-align: center; color: white; }
        .result-header.passed { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
        .result-header.failed { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card result-card">
                @php
                    $isPassed = $attempt->total_score >= $test->pass_marks;
                @endphp
                <div class="result-header {{ $isPassed ? 'passed' : 'failed' }}">
                    <i class="bx {{ $isPassed ? 'bx-check-circle' : 'bx-x-circle' }} display-1 mb-2"></i>
                    <h2 class="fw-bold mb-1">{{ $isPassed ? 'Congratulations! Test Passed' : 'Test Completed' }}</h2>
                    <p class="mb-0 opacity-75">{{ $test->title }}</p>
                </div>

                <div class="card-body p-4 text-center">
                    <div class="row text-center mb-4">
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Score Obtained</small>
                                <strong class="fs-3 text-dark">{{ $attempt->total_score }}</strong> / {{ $test->total_marks }}
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Percentage</small>
                                <strong class="fs-3 text-primary">{{ $attempt->percentage }}%</strong>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 bg-light rounded">
                                <small class="text-muted d-block">Time Taken</small>
                                <strong class="fs-3 text-dark">
                                    {{ floor(($attempt->time_taken ?? 0) / 60) }}m {{ ($attempt->time_taken ?? 0) % 60 }}s
                                </strong>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-{{ $isPassed ? 'success' : 'secondary' }} border-0 py-3 mb-4">
                        <strong>Candidate:</strong> {{ $attempt->candidate_name }} ({{ $attempt->candidate_email ?: $attempt->candidate_phone }})
                        <br>
                        <strong>Passing Benchmark:</strong> {{ $test->pass_marks }} Marks | <strong>Status:</strong> {{ strtoupper($attempt->status) }}
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('employability-tests-list') }}" class="btn btn-outline-primary px-4 fw-bold">
                            <i class="bx bx-home"></i> Back to Assessments
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
