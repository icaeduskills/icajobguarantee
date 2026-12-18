@extends('administrator.layouts.admin')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Employability Tests</h5>
        <a href="{{ route('admin-add-employability-test') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-plus"></i> Create New Test
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success mx-3 my-2 alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Test Title</th>
                    <th>Total Marks</th>
                    <th>Time Limit</th>
                    <th>Pass Marks</th>
                    <th>Questions / Sets</th>
                    <th>Attempts</th>
                    <th>Security Flags</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($tests as $test)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $test->title }}</strong>
                        <br>
                        <small class="text-muted">Slug: {{ $test->slug }}</small>
                    </td>
                    <td><span class="badge bg-label-primary fs-6">{{ $test->total_marks }}</span></td>
                    <td><i class="bx bx-time"></i> {{ $test->total_time_limit }} mins</td>
                    <td>{{ $test->pass_marks }}</td>
                    <td>
                        <span class="badge bg-label-info">{{ $test->questions_count }} Questions</span>
                        <span class="badge bg-label-secondary">{{ $test->question_sets_count }} Sets</span>
                    </td>
                    <td>
                        <a href="{{ route('admin-employability-test-attempts', $test->id) }}" class="badge bg-label-warning">
                            {{ $test->attempts_count }} Submissions
                        </a>
                    </td>
                    <td>
                        @if($test->prevent_right_click)
                            <span class="badge bg-danger mb-1" title="Right-click Disabled">No Right-Click</span>
                        @endif
                        @if($test->prevent_dev_tools)
                            <span class="badge bg-warning mb-1" title="DevTools / View Source Blocked">No DevTools</span>
                        @endif
                        @if($test->prevent_copy_paste)
                            <span class="badge bg-dark mb-1" title="Copy/Paste Blocked">No Copy</span>
                        @endif
                    </td>
                    <td>
                        @if($test->status === 'active')
                            <span class="badge bg-success">Active</span>
                        @elseif($test->status === 'inactive')
                            <span class="badge bg-secondary">Inactive</span>
                        @else
                            <span class="badge bg-warning">Draft</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item text-primary" href="{{ route('admin-manage-employability-questions', $test->id) }}">
                                    <i class="bx bx-list-check me-1"></i> Manage Questions & Sets
                                </a>
                                <a class="dropdown-item" href="{{ route('admin-employability-test-attempts', $test->id) }}">
                                    <i class="bx bx-user-check me-1"></i> View Candidate Attempts
                                </a>
                                <a class="dropdown-item" href="{{ route('admin-edit-employability-test', $test->id) }}">
                                    <i class="bx bx-edit-alt me-1"></i> Edit Settings
                                </a>
                                <a class="dropdown-item text-success" href="{{ route('employability-test-instructions', $test->slug) }}" target="_blank">
                                    <i class="bx bx-link-external me-1"></i> Preview Frontend Test
                                </a>
                                <form action="{{ route('admin-delete-employability-test', $test->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this test? All questions and attempts will be removed.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bx bx-trash me-1"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center py-4">
                        <p class="text-muted mb-2">No Employability Tests created yet.</p>
                        <a href="{{ route('admin-add-employability-test') }}" class="btn btn-primary btn-sm">Create First Test</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex justify-content-end">
        {{ $tests->links() }}
    </div>
</div>
@endsection
