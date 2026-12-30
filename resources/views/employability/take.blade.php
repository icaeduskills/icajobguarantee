<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $test->title }} - Exam in Progress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* CSS Protection: Lock text selection, copying, and right clicking */
        body, html, * {
            -webkit-user-select: none !important;
            -moz-user-select: none !important;
            -ms-user-select: none !important;
            user-select: none !important;
            -webkit-touch-callout: none !important;
        }
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .exam-header { background: #1e293b; color: white; padding: 15px 0; position: sticky; top: 0; z-index: 1000; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .timer-badge { font-size: 1.25rem; font-weight: bold; font-family: monospace; }
        .question-card { border-radius: 12px; border: none; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; }
        .option-label {
            display: block; border: 2px solid #e2e8f0; border-radius: 8px; padding: 14px 18px;
            cursor: pointer; transition: all 0.2s ease; margin-bottom: 10px; background-color: #fff;
        }
        .option-label:hover { border-color: #3b82f6; background-color: #f8fafc; }
        .form-check-input:checked + .option-text-wrap { font-weight: 600; color: #1e40af; }
        .form-check-input:checked ~ .option-label, .option-label.selected {
            border-color: #2563eb; background-color: #eff6ff;
        }
        .q-palette-btn { width: 38px; height: 38px; padding: 0; font-weight: 600; border-radius: 8px; }
        .security-banner { background-color: #ef4444; color: white; font-size: 0.85rem; padding: 6px 0; text-align: center; }
    </style>
</head>
<body oncontextmenu="return false;" ondragstart="return false;" onselectstart="return false;">

    <!-- Top Security Warning Banner -->
    <div class="security-banner fw-bold">
        <i class="bx bx-shield-quarter"></i> PROCTORED SECURE EXAM SESSION — RIGHT CLICK, COPY, INSPECT ELEMENT & VIEW SOURCE ARE DISABLED
    </div>

    <!-- Exam Header Bar -->
    <header class="exam-header">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 text-white text-truncate">{{ $test->title }}</h5>
                    <small class="text-white-50">Candidate: {{ $attempt->candidate_name }}@if($attempt->candidate_email || $attempt->candidate_phone) ({{ $attempt->candidate_email ?: $attempt->candidate_phone }})@endif</small>
                </div>
                <div class="col-md-6 text-md-end mt-2 mt-md-0">
                    <span class="text-white-50 me-2">Time Remaining:</span>
                    <span class="badge bg-warning text-dark timer-badge" id="timer_display">00:00:00</span>
                    <button type="button" onclick="confirmSubmit()" class="btn btn-success btn-sm ms-3 fw-bold">
                        <i class="bx bx-check-circle"></i> Submit Test
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="container-fluid px-4 my-4">
        <form id="examForm" action="{{ route('employability-test-submit', ['slug' => $test->slug, 'attemptId' => $attempt->id]) }}" method="POST">
            @csrf
            <div class="row">
                <!-- Main Questions Panel -->
                <div class="col-lg-9">
                    <!-- Question Sets Navigation Tabs if present -->
                    @if($questionSets->count() > 0)
                        <ul class="nav nav-pills mb-3 bg-white p-2 rounded shadow-sm" id="setTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-bold set-filter-btn" data-set-id="all" type="button">
                                    All Questions ({{ $questions->count() }})
                                </button>
                            </li>
                            @foreach($questionSets as $set)
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link fw-semibold set-filter-btn" data-set-id="{{ $set->id }}" data-set-title="{{ $set->title }}" data-set-desc="{{ $set->description }}" type="button">
                                        {{ $set->title }} ({{ $questions->where('question_set_id', $set->id)->count() }})
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <div id="activeSetBanner" class="alert alert-info border-0 mb-3 d-none">
                            <h6 class="fw-bold mb-1" id="activeSetTitle"></h6>
                            <p class="mb-0 small" id="activeSetDesc"></p>
                        </div>
                    @endif

                    <div id="questionsContainer">
                        @foreach($questions as $qIndex => $q)
                            <div class="card question-card mb-4" id="q_card_{{ $q->id }}" data-set-id="{{ $q->question_set_id ?? '' }}">
                                    <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-primary fs-6">Question {{ $qIndex + 1 }} of {{ $questions->count() }}</span>
                                            <span class="badge bg-secondary ms-1">{{ strtoupper($q->question_type) }}</span>
                                            @if($q->questionSet)
                                                <span class="badge bg-info ms-1">{{ $q->questionSet->title }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="badge bg-success fs-6">+{{ $q->marks }} Marks</span>
                                            @if($q->negative_marks > 0)
                                                <span class="badge bg-danger fs-6">-{{ $q->negative_marks }} Neg</span>
                                            @endif
                                            @if($q->time_limit)
                                                <span class="badge bg-dark fs-6 ms-1"><i class="bx bx-timer"></i> {{ $q->time_limit }}s Limit</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body px-4 pb-4">
                                        <div class="question-text fs-5 text-dark fw-medium mb-4">
                                            {!! nl2br(e($q->question)) !!}
                                        </div>

                                        @if($q->question_type === 'mcq')
                                            <div class="options-group">
                                                @foreach($q->answers as $optIndex => $option)
                                                    <label class="option-label" id="label_opt_{{ $option->id }}">
                                                        <div class="d-flex align-items-center">
                                                            <input type="radio" class="form-check-input me-3" name="answers[{{ $q->id }}]" value="{{ $option->id }}" onchange="markQuestionAnswered({{ $q->id }}, {{ $qIndex + 1 }})">
                                                            <div class="option-text-wrap fs-6">
                                                                <strong class="me-2">{{ chr(65 + $optIndex) }}.</strong> {{ $option->option_text }}
                                                            </div>
                                                        </div>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-answer-box">
                                                <label class="form-label fw-bold text-secondary">Write your answer below:</label>
                                                <textarea class="form-control" name="answers[{{ $q->id }}]" rows="4" placeholder="Type your full answer here..." oninput="markQuestionAnswered({{ $q->id }}, {{ $qIndex + 1 }})"></textarea>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                    </div>
                </div>

                <!-- Side Question Palette & Navigation -->
                <div class="col-lg-3">
                    <div class="card question-card sticky-top" style="top: 90px;">
                        <div class="card-header bg-white font-bold border-bottom">
                            <h6 class="mb-0 fw-bold text-dark"><i class="bx bx-grid-alt"></i> Question Palette</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach($questions as $qIndex => $q)
                                    <a href="#q_card_{{ $q->id }}" class="btn btn-outline-secondary q-palette-btn" id="palette_btn_{{ $qIndex + 1 }}">
                                        {{ $qIndex + 1 }}
                                    </a>
                                @endforeach
                            </div>
                            <hr>
                            <div class="small text-muted">
                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge bg-success me-2">&nbsp;</span> Answered
                                </div>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-outline-secondary border me-2">&nbsp;</span> Unanswered
                                </div>
                            </div>
                            <hr>
                            <div class="d-grid">
                                <button type="button" onclick="confirmSubmit()" class="btn btn-primary fw-bold py-2">
                                    Submit Test Final
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.set-filter-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.set-filter-btn').forEach(function (b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');

                const targetSetId = this.getAttribute('data-set-id');
                document.querySelectorAll('#questionsContainer .question-card').forEach(function (card) {
                    const cardSetId = card.getAttribute('data-set-id') || '';
                    card.classList.toggle('d-none', targetSetId !== 'all' && cardSetId !== targetSetId);
                });

                const banner = document.getElementById('activeSetBanner');
                if (banner) {
                    const title = this.getAttribute('data-set-title') || '';
                    const desc = this.getAttribute('data-set-desc') || '';
                    if (targetSetId !== 'all' && (title || desc)) {
                        document.getElementById('activeSetTitle').innerText = title;
                        document.getElementById('activeSetDesc').innerText = desc;
                        banner.classList.remove('d-none');
                    } else {
                        banner.classList.add('d-none');
                    }
                }
            });
        });

        // --- 1. Exam Countdown Timer Logic ---
        let totalSeconds = {{ $remainingSeconds }};
        const timerDisplay = document.getElementById('timer_display');

        function updateTimer() {
            if (totalSeconds <= 0) {
                alert('Exam time limit reached! Auto-submitting your test.');
                document.getElementById('examForm').submit();
                return;
            }
            totalSeconds--;
            let hours = Math.floor(totalSeconds / 3600);
            let minutes = Math.floor((totalSeconds % 3600) / 60);
            let seconds = totalSeconds % 60;

            timerDisplay.innerText = 
                (hours < 10 ? '0' + hours : hours) + ':' +
                (minutes < 10 ? '0' + minutes : minutes) + ':' +
                (seconds < 10 ? '0' + seconds : seconds);
        }

        setInterval(updateTimer, 1000);
        updateTimer();

        function markQuestionAnswered(qId, qNumber) {
            const btn = document.getElementById('palette_btn_' + qNumber);
            if (btn) {
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-success', 'text-white');
            }
        }

        function confirmSubmit() {
            if (confirm('Are you sure you want to submit your test? Once submitted, you cannot change your answers.')) {
                document.getElementById('examForm').submit();
            }
        }

        // --- 2. SECURITY & ANTI-CHEATING SCRIPT (Prevent Right Click, View Source, Inspect Element, Shortcuts) ---
        
        // Prevent Right-Click Context Menu
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            alert('Security Notice: Right-click is disabled during the exam.');
            return false;
        });

        // Prevent Dragging elements
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });

        // Prevent Copy, Cut, Paste
        document.addEventListener('copy', function(e) { e.preventDefault(); return false; });
        document.addEventListener('cut', function(e) { e.preventDefault(); return false; });
        document.addEventListener('paste', function(e) { e.preventDefault(); return false; });

        // Intercept Key Combinations (F12, Inspect Element, View Source, Save, Print)
        document.addEventListener('keydown', function(e) {
            // F12 key
            if (e.keyCode === 123 || e.key === 'F12') {
                e.preventDefault();
                alert('Security Notice: Developer tools shortcut F12 is disabled.');
                return false;
            }

            // Ctrl+Shift+I / Cmd+Option+I (Inspect)
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.keyCode === 73 || e.key === 'I' || e.key === 'i')) {
                e.preventDefault();
                alert('Security Notice: Inspect Element is disabled.');
                return false;
            }

            // Ctrl+Shift+J / Cmd+Option+J (Console)
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.keyCode === 74 || e.key === 'J' || e.key === 'j')) {
                e.preventDefault();
                alert('Security Notice: Developer Console is disabled.');
                return false;
            }

            // Ctrl+Shift+C (Select Element)
            if ((e.ctrlKey || e.metaKey) && e.shiftKey && (e.keyCode === 67 || e.key === 'C' || e.key === 'c')) {
                e.preventDefault();
                return false;
            }

            // Ctrl+U / Cmd+Option+U (View Source)
            if ((e.ctrlKey || e.metaKey) && (e.keyCode === 85 || e.key === 'U' || e.key === 'u')) {
                e.preventDefault();
                alert('Security Notice: View Source is disabled.');
                return false;
            }

            // Ctrl+S / Cmd+S (Save Page)
            if ((e.ctrlKey || e.metaKey) && (e.keyCode === 83 || e.key === 'S' || e.key === 's')) {
                e.preventDefault();
                return false;
            }

            // Ctrl+P / Cmd+P (Print)
            if ((e.ctrlKey || e.metaKey) && (e.keyCode === 80 || e.key === 'P' || e.key === 'p')) {
                e.preventDefault();
                return false;
            }

            // Ctrl+C, Ctrl+V, Ctrl+X, Ctrl+A (Unless typing in text input)
            if ((e.ctrlKey || e.metaKey) && ['c', 'v', 'x', 'a', 'C', 'V', 'X', 'A'].includes(e.key)) {
                if (e.target.tagName !== 'TEXTAREA' && e.target.tagName !== 'INPUT') {
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Tab switch / Window focus loss warning
        window.addEventListener('blur', function() {
            console.warn('Exam window lost focus!');
        });
    </script>
</body>
</html>
