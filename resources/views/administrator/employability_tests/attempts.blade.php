@extends('administrator.layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0">Candidate Attempts: {{ $test->title }}</h5>
            <small class="text-muted">Total Marks: {{ $test->total_marks }} | Passing Score: {{ $test->pass_marks }}</small>
        </div>
        <a href="{{ route('admin-employability-tests') }}" class="btn btn-secondary btn-sm">
            <i class="bx bx-arrow-back"></i> Back to Tests
        </a>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Candidate Name</th>
                    <th>Email / Phone</th>
                    <th>Start Time</th>
                    <th>Time Taken</th>
                    <th>Total Score</th>
                    <th>Percentage</th>
                    <th>Result Status</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($attempts as $attempt)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><strong>{{ $attempt->candidate_name }}</strong></td>
                    <td>
                        @if(!empty($attempt->candidate_email))
                            {{ $attempt->candidate_email }}
                            <br>
                        @endif
                        <small class="text-muted">{{ $attempt->candidate_phone ?? 'N/A' }}</small>
                    </td>
                    <td>{{ $attempt->start_time->format('d M Y, h:i A') }}</td>
                    <td>
                        @if($attempt->time_taken)
                            {{ floor($attempt->time_taken / 60) }}m {{ $attempt->time_taken % 60 }}s
                        @else
                            <span class="text-muted">In progress</span>
                        @endif
                    </td>
                    <td>
                        <span class="fw-bold fs-6">{{ $attempt->total_score }}</span> / {{ $test->total_marks }}
                    </td>
                    <td>
                        <span class="badge bg-label-info fs-6">{{ $attempt->percentage }}%</span>
                    </td>
                    <td>
                        @if($attempt->status === 'completed')
                            @if($attempt->total_score >= $test->pass_marks)
                                <span class="badge bg-success">PASSED</span>
                            @else
                                <span class="badge bg-danger">FAILED</span>
                            @endif
                        @elseif($attempt->status === 'timed_out')
                            <span class="badge bg-warning">TIMED OUT</span>
                        @else
                            <span class="badge bg-primary">IN PROGRESS</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <p class="text-muted mb-0">No attempts recorded for this test yet.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex justify-content-end">
        {{ $attempts->links() }}
    </div>
</div>
@endsection
