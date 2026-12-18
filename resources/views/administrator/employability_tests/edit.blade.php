@extends('administrator.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Edit Employability Test: {{ $test->title }}</h5>
                <div>
                    <a href="{{ route('admin-manage-employability-questions', $test->id) }}" class="btn btn-info btn-sm me-1">
                        <i class="bx bx-list-check"></i> Manage Questions
                    </a>
                    <a href="{{ route('admin-employability-tests') }}" class="btn btn-secondary btn-sm">
                        <i class="bx bx-arrow-back"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('admin-update-employability-test', $test->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="title">Test Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $test->title) }}" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status', $test->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="draft" {{ old('status', $test->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="inactive" {{ old('status', $test->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="total_marks">Total Exam Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" class="form-control @error('total_marks') is-invalid @enderror" id="total_marks" name="total_marks" value="{{ old('total_marks', $test->total_marks) }}" required>
                            @error('total_marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="total_time_limit">Exam Duration (Minutes) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('total_time_limit') is-invalid @enderror" id="total_time_limit" name="total_time_limit" value="{{ old('total_time_limit', $test->total_time_limit) }}" required>
                            @error('total_time_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="pass_marks">Passing Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" class="form-control @error('pass_marks') is-invalid @enderror" id="pass_marks" name="pass_marks" value="{{ old('pass_marks', $test->pass_marks) }}" required>
                            @error('pass_marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="negative_marks_per_question">Negative Marks per Wrong MCQ Answer</label>
                            <input type="number" step="0.25" class="form-control @error('negative_marks_per_question') is-invalid @enderror" id="negative_marks_per_question" name="negative_marks_per_question" value="{{ old('negative_marks_per_question', $test->negative_marks_per_question) }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Randomization</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="randomize_questions" name="randomize_questions" value="1" {{ old('randomize_questions', $test->randomize_questions) ? 'checked' : '' }}>
                                <label class="form-check-input-label" for="randomize_questions">Shuffle / Randomize Question Order for Candidates</label>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <hr>
                            <h6 class="fw-bold text-primary"><i class="bx bx-shield-quarter"></i> Anti-Cheating & Frontend Security Settings</h6>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prevent_right_click" name="prevent_right_click" value="1" {{ old('prevent_right_click', $test->prevent_right_click) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="prevent_right_click">Disable Right-Click Context Menu</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prevent_dev_tools" name="prevent_dev_tools" value="1" {{ old('prevent_dev_tools', $test->prevent_dev_tools) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="prevent_dev_tools">Disable Inspect & View Source</label>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prevent_copy_paste" name="prevent_copy_paste" value="1" {{ old('prevent_copy_paste', $test->prevent_copy_paste) ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold" for="prevent_copy_paste">Disable Copy, Cut & Paste</label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="description">Test Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $test->description) }}</textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="instructions">Instructions for Candidates</label>
                            <textarea class="form-control editor" id="instructions" name="instructions" rows="5">{{ old('instructions', $test->instructions) }}</textarea>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Update Test Settings</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
