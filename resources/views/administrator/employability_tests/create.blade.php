@extends('administrator.layouts.admin')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Create Employability Test</h5>
                <a href="{{ route('admin-employability-tests') }}" class="btn btn-secondary btn-sm">
                    <i class="bx bx-arrow-back"></i> Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin-store-employability-test') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label" for="title">Test Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" placeholder="e.g. Senior Accounting Employability Assessment" required>
                            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="total_marks">Total Exam Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" class="form-control @error('total_marks') is-invalid @enderror" id="total_marks" name="total_marks" value="{{ old('total_marks', 100) }}" required>
                            <small class="text-muted">Total marks allotted for the exam.</small>
                            @error('total_marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="total_time_limit">Exam Duration (Minutes) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('total_time_limit') is-invalid @enderror" id="total_time_limit" name="total_time_limit" value="{{ old('total_time_limit', 60) }}" required>
                            <small class="text-muted">Total exam countdown timer limit.</small>
                            @error('total_time_limit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label" for="pass_marks">Passing Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" class="form-control @error('pass_marks') is-invalid @enderror" id="pass_marks" name="pass_marks" value="{{ old('pass_marks', 40) }}" required>
                            <small class="text-muted">Minimum marks needed to pass.</small>
                            @error('pass_marks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="negative_marks_per_question">Negative Marks per Wrong MCQ Answer</label>
                            <input type="number" step="0.25" class="form-control @error('negative_marks_per_question') is-invalid @enderror" id="negative_marks_per_question" name="negative_marks_per_question" value="{{ old('negative_marks_per_question', 0.00) }}">
                            <small class="text-muted">Default negative mark penalty for wrong MCQ options.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Randomization</label>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="randomize_questions" name="randomize_questions" value="1" {{ old('randomize_questions') ? 'checked' : '' }}>
                                <label class="form-check-input-label" for="randomize_questions">Shuffle / Randomize Question Order for Candidates</label>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <hr>
                            <h6 class="fw-bold text-primary"><i class="bx bx-shield-quarter"></i> Anti-Cheating & Frontend Security Settings</h6>
                            <p class="text-muted small">Configure rules to prevent candidates from copying text, opening DevTools, or inspecting element source code during exam execution.</p>
                            
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prevent_right_click" name="prevent_right_click" value="1" checked>
                                        <label class="form-check-label fw-semibold" for="prevent_right_click">Disable Right-Click Context Menu</label>
                                    </div>
                                    <small class="text-muted d-block ms-4">Blocks context menu click on exam page.</small>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prevent_dev_tools" name="prevent_dev_tools" value="1" checked>
                                        <label class="form-check-label fw-semibold" for="prevent_dev_tools">Disable Inspect & View Source Shortcuts</label>
                                    </div>
                                    <small class="text-muted d-block ms-4">Blocks F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U, etc.</small>
                                </div>

                                <div class="col-md-4 mb-2">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="prevent_copy_paste" name="prevent_copy_paste" value="1" checked>
                                        <label class="form-check-label fw-semibold" for="prevent_copy_paste">Disable Copy, Cut & Paste</label>
                                    </div>
                                    <small class="text-muted d-block ms-4">Blocks text copying (Ctrl+C, Ctrl+V, text selection).</small>
                                </div>
                            </div>
                            <hr>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="description">Test Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Brief summary of what this test evaluates...">{{ old('description') }}</textarea>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="instructions">Instructions for Candidates</label>
                            <textarea class="form-control editor" id="instructions" name="instructions" rows="5" placeholder="Detailed guidelines, rules, duration note, etc.">{{ old('instructions', '1. Read each question carefully before answering.<br>2. Right-click, copying text, and switching tabs are monitored.<br>3. Submit before timer runs out.') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">Create Test & Continue to Questions</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
