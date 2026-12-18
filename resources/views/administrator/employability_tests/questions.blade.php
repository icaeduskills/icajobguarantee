@extends('administrator.layouts.admin')

@section('content')
<div class="row">
    <!-- Test Overview Header Card -->
    <div class="col-12 mb-4">
        <div class="card bg-primary text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="text-white mb-1">{{ $test->title }}</h4>
                    <p class="mb-0 text-white-50">
                        Total Marks: <strong>{{ $test->total_marks }}</strong> | 
                        Time Limit: <strong>{{ $test->total_time_limit }} Mins</strong> | 
                        Pass Marks: <strong>{{ $test->pass_marks }}</strong> | 
                        Questions Count: <strong>{{ $test->questions->count() }}</strong>
                    </p>
                </div>
                <div>
                    <button class="btn btn-light text-primary me-1" data-bs-toggle="modal" data-bs-target="#addSetModal">
                        <i class="bx bx-folder-plus"></i> Add Question Set
                    </button>
                    <button class="btn btn-warning text-dark me-1" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="bx bx-plus-circle"></i> Add Question
                    </button>
                    <a href="{{ route('admin-employability-tests') }}" class="btn btn-outline-light">
                        <i class="bx bx-arrow-back"></i> Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="col-12 mb-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Question Sets Accordion & List -->
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Question Sets / Sections</h5>
                <span class="badge bg-secondary">{{ $test->questionSets->count() }} Sets</span>
            </div>
            <div class="card-body">
                @if($test->questionSets->isEmpty())
                    <div class="text-center py-3">
                        <p class="text-muted">No question sets created yet. You can add questions directly or organize them into Question Sets/Sections.</p>
                        <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addSetModal">
                            <i class="bx bx-folder-plus"></i> Create First Question Set
                        </button>
                    </div>
                @else
                    <div class="row">
                        @foreach($test->questionSets as $set)
                            <div class="col-md-6 mb-3">
                                <div class="border rounded p-3 d-flex justify-content-between align-items-center bg-light">
                                    <div>
                                        <h6 class="mb-1 text-primary"><i class="bx bx-folder"></i> {{ $set->title }}</h6>
                                        <small class="text-muted">
                                            {{ $set->questions->count() }} Questions 
                                            @if($set->set_time_limit)
                                                | <i class="bx bx-time"></i> {{ $set->set_time_limit }} mins
                                            @endif
                                        </small>
                                    </div>
                                    <form action="{{ route('admin-delete-question-set', $set->id) }}" method="POST" onsubmit="return confirm('Delete this Question Set? Questions inside will remain unsectioned.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Set">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Questions List -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Questions ({{ $test->questions->count() }})</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                    <i class="bx bx-plus"></i> Add Question
                </button>
            </div>
            <div class="card-body">
                @forelse($test->questions as $index => $q)
                    <div class="border rounded p-3 mb-3 bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="badge bg-primary mb-2">Q{{ $index + 1 }}</span>
                                <span class="badge bg-{{ $q->question_type === 'mcq' ? 'info' : 'warning' }} mb-2">
                                    {{ strtoupper($q->question_type) }}
                                </span>
                                @if($q->questionSet)
                                    <span class="badge bg-secondary mb-2"><i class="bx bx-folder"></i> {{ $q->questionSet->title }}</span>
                                @endif
                                <span class="badge bg-success mb-2"><i class="bx bx-award"></i> {{ $q->marks }} Marks</span>
                                @if($q->negative_marks > 0)
                                    <span class="badge bg-danger mb-2">-{{ $q->negative_marks }} Neg</span>
                                @endif
                                @if($q->time_limit)
                                    <span class="badge bg-dark mb-2"><i class="bx bx-timer"></i> {{ $q->time_limit }}s Limit</span>
                                @endif
                            </div>
                            <form action="{{ route('admin-delete-employability-question', $q->id) }}" method="POST" onsubmit="return confirm('Delete this question?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            </form>
                        </div>

                        <div class="question-body mt-2 mb-3 fs-6">
                            {!! nl2br(e($q->question)) !!}
                        </div>

                        @if($q->question_type === 'mcq')
                            <div class="options-list ms-3">
                                <h6>Options & Correct Answer:</h6>
                                <div class="row">
                                    @foreach($q->answers as $optIndex => $option)
                                        <div class="col-md-6 mb-2">
                                            <div class="p-2 border rounded {{ $option->is_correct ? 'bg-success text-white fw-bold' : 'bg-light text-dark' }}">
                                                <span class="me-2">{{ chr(65 + $optIndex) }}.</span> {{ $option->option_text }}
                                                @if($option->is_correct)
                                                    <span class="float-end badge bg-white text-success"><i class="bx bx-check-circle"></i> Correct Answer</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning py-2 mb-0">
                                <small><i class="bx bx-info-circle"></i> <strong>Text Answer Question:</strong> Candidate will provide written answer in frontend input field.</small>
                            </div>
                        @endif

                        @if($q->explanation)
                            <div class="mt-2 text-muted small bg-light p-2 rounded">
                                <strong>Explanation / Hint:</strong> {{ $q->explanation }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="bx bx-help-circle display-4 text-muted"></i>
                        <h5 class="mt-3 text-muted">No Questions added yet</h5>
                        <p class="text-muted">Click the button below to add your first question.</p>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                            <i class="bx bx-plus-circle"></i> Add Question Now
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Modal: Add Question Set -->
<div class="modal fade" id="addSetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin-store-question-set', $test->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Create New Question Set / Section</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Set Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" placeholder="e.g. Section A: Quantitative Aptitude" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description (Optional)</label>
                        <textarea class="form-control" name="description" rows="2" placeholder="Brief section description..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Set Time Limit in Minutes (Optional)</label>
                        <input type="number" class="form-control" name="set_time_limit" placeholder="e.g. 15">
                        <small class="text-muted">Leave empty to use overall exam time limit.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Question Set</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Add Question -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('admin-store-employability-question', $test->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add New Question</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Question Set / Section</label>
                            <select class="form-select" name="question_set_id">
                                <option value="">-- Unsectioned / General --</option>
                                @foreach($test->questionSets as $set)
                                    <option value="{{ $set->id }}">{{ $set->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Answer Type <span class="text-danger">*</span></label>
                            <select class="form-select" name="question_type" id="question_type_select" onchange="toggleOptionFields(this.value)" required>
                                <option value="mcq">MCQ (Multiple Choice Options)</option>
                                <option value="text">Text (Written/Descriptive Response)</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Question Wise Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" class="form-control" name="marks" value="1.0" required>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Negative Marks (Optional)</label>
                            <input type="number" step="0.25" class="form-control" name="negative_marks" value="{{ $test->negative_marks_per_question }}">
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label">Question Time Limit (Seconds)</label>
                            <input type="number" class="form-control" name="time_limit" placeholder="e.g. 60">
                            <small class="text-muted">Seconds allowed for this question.</small>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Question Text <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="question" rows="3" placeholder="Enter question body..." required></textarea>
                        </div>

                        <!-- MCQ Options Container -->
                        <div class="col-md-12 mb-3" id="mcq_options_container">
                            <label class="form-label fw-bold">MCQ Options & Select Correct Answer <span class="text-danger">*</span></label>
                            
                            @for($i = 0; $i < 4; $i++)
                                <div class="input-group mb-2">
                                    <div class="input-group-text">
                                        <input class="form-check-input mt-0" type="radio" name="correct_option" value="{{ $i }}" {{ $i === 0 ? 'checked' : '' }}>
                                        <span class="ms-1 fw-bold">Option {{ chr(65 + $i) }}</span>
                                    </div>
                                    <input type="text" class="form-control" name="options[{{ $i }}]" placeholder="Enter Option {{ chr(65 + $i) }} text" {{ $i < 2 ? 'required' : '' }}>
                                </div>
                            @endfor
                            <small class="text-muted">Radio button selects which option is the correct answer.</small>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Explanation / Hint (Optional)</label>
                            <textarea class="form-control" name="explanation" rows="2" placeholder="Optional answer solution explanation..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleOptionFields(type) {
        const mcqContainer = document.getElementById('mcq_options_container');
        if (type === 'text') {
            mcqContainer.style.display = 'none';
        } else {
            mcqContainer.style.display = 'block';
        }
    }
</script>
@endsection
