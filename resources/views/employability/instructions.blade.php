<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructions - {{ $test->title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --ics-navy: #0f2952;
            --ics-navy-deep: #091a38;
            --ics-crimson: #c41e3a;
            --ics-gold: #e3a72f;
            --ics-surface: #f4f7fb;
            --ics-border: #dce4f0;
            --ics-text: #13223b;
            --ics-muted: #52627a;
            --ics-success: #0f8a5f;
        }

        body {
            margin: 0;
            font-family: "Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--ics-surface);
            color: var(--ics-text);
            -webkit-font-smoothing: antialiased;
        }

        .ics-hero {
            position: relative;
            overflow: hidden;
            min-height: 100vh;
            padding: 36px 0 64px;
            background:
                radial-gradient(circle at 90% 14%, rgba(196, 30, 58, 0.22), transparent 36%),
                radial-gradient(circle at 10% 88%, rgba(227, 167, 47, 0.18), transparent 40%),
                linear-gradient(135deg, #091936 0%, #112b57 54%, #173a74 100%);
            color: #ffffff;
        }

        .ics-top-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 18px;
            margin-bottom: 26px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .ics-brand-pill {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }

        .ics-brand-badge {
            background: var(--ics-crimson);
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .ics-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 12px;
            font-weight: 600;
            color: #eef4ff;
        }

        .ics-pulse {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #34d399;
            animation: icsPulse 2s ease-in-out infinite;
        }

        @keyframes icsPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.45); opacity: 0.45; }
        }

        .ics-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.55px;
            text-transform: uppercase;
            color: #ffd77a;
            background: rgba(227, 167, 47, 0.15);
            border: 1px solid rgba(227, 167, 47, 0.36);
            padding: 5px 12px;
            border-radius: 6px;
            margin-bottom: 12px;
        }

        .ics-title {
            font-size: clamp(26px, 3.4vw, 38px);
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .ics-subhead {
            font-size: 15px;
            line-height: 1.6;
            color: rgba(235, 242, 255, 0.88);
            max-width: 720px;
            margin-bottom: 22px;
        }

        .ics-metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 26px;
        }

        @media (max-width: 767px) {
            .ics-metrics-grid { grid-template-columns: repeat(2, 1fr); }
        }

        .ics-metric-tile {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 11px;
            padding: 12px 14px;
        }

        .ics-metric-tile strong {
            display: block;
            font-size: 16px;
            font-weight: 800;
            color: #ffd77a;
        }

        .ics-metric-tile span {
            display: block;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.78);
        }

        .ics-flow-card {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            background: #ffffff;
            color: var(--ics-text);
            border-radius: 18px;
            border: 1px solid var(--ics-border);
            overflow: hidden;
            box-shadow: 0 24px 54px -12px rgba(6, 16, 36, 0.56);
        }

        .ics-flow-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 15px 24px;
            background: #0a1b39;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .ics-wiz-progress-track {
            height: 4px;
            width: 100%;
            background: var(--ics-border);
            overflow: hidden;
        }

        .ics-wiz-progress-fill {
            height: 100%;
            width: 100%;
            background: linear-gradient(90deg, var(--ics-crimson), var(--ics-gold));
        }

        .ics-flow-body {
            padding: 24px;
        }

        @media (max-width: 600px) {
            .ics-flow-head, .ics-flow-body {
                padding-left: 16px;
                padding-right: 16px;
            }
        }

        .ics-instructions-box {
            padding: 16px 18px;
            border-radius: 12px;
            background: #eef4ff;
            border: 1px solid #c7d9f8;
            margin-bottom: 14px;
            font-size: 14px;
            line-height: 1.65;
            color: var(--ics-text);
        }

        .ics-instructions-box p:last-child {
            margin-bottom: 0;
        }

        .ics-diag-box {
            background: #fff8eb;
            border: 1px solid #f5d896;
            border-radius: 12px;
            padding: 13px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: var(--ics-text);
        }

        .ics-security-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .ics-sec-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #9a3412;
            background: #ffffff;
            border: 1px solid #f3d085;
            padding: 4px 10px;
            border-radius: 999px;
        }

        .ics-cta-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: linear-gradient(135deg, var(--ics-crimson) 0%, #e02445 100%);
            color: #ffffff;
            border: none;
            padding: 14px 26px;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 14px 30px -6px rgba(196, 30, 58, 0.45);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .ics-cta-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px -6px rgba(196, 30, 58, 0.62);
            color: #ffffff;
        }
    </style>
</head>
<body>
<section class="ics-hero">
    <div class="container" style="max-width:960px;">
        <!-- Top Brand Context Strip -->
        <div class="ics-top-strip">
            <div class="ics-brand-pill">
                <span class="ics-brand-badge">ICA Career Score</span>
                <span>Employability Assessment Portal</span>
            </div>
            <div class="ics-live-pill">
                <span class="ics-pulse"></span>
                <span>{{ $test->total_time_limit }} Mins · {{ $test->questions()->count() }} Questions · Instant Result</span>
            </div>
        </div>

        <!-- Hero Header & Summary Metrics -->
        <div style="max-width:900px;margin:0 auto;">
            <span class="ics-eyebrow">EXAMINATION OVERVIEW &amp; GUIDELINES</span>
            <h1 class="ics-title">{{ $test->title }}</h1>
            <p class="ics-subhead">
                {{ $test->description ?: 'Review the exam pattern, passing benchmark, and proctored guidelines below before starting your employability assessment.' }}
            </p>

            <div class="ics-metrics-grid">
                <div class="ics-metric-tile">
                    <strong>{{ $test->total_marks }} Marks</strong>
                    <span>Total Assessment Score</span>
                </div>
                <div class="ics-metric-tile">
                    <strong>{{ $test->total_time_limit }} Mins</strong>
                    <span>Countdown Time Limit</span>
                </div>
                <div class="ics-metric-tile">
                    <strong>{{ $test->pass_marks }} Marks</strong>
                    <span>Passing Benchmark</span>
                </div>
                <div class="ics-metric-tile">
                    <strong>{{ $test->negative_marks_per_question > 0 ? '-' . $test->negative_marks_per_question . ' / Wrong' : 'No Negative' }}</strong>
                    <span>Marking Scheme</span>
                </div>
            </div>
        </div>

        <!-- Elevated Instructions Card -->
        <div class="ics-flow-card">
            <div class="ics-flow-head">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <strong style="font-size:15px;">Before You Begin</strong>
                </div>
                <span style="background:rgba(255,255,255,0.14);padding:4px 11px;border-radius:999px;font-size:12px;font-weight:600;">
                    <i class="fas fa-shield-alt me-1"></i> Proctored Exam Mode
                </span>
            </div>

            <div class="ics-wiz-progress-track">
                <div class="ics-wiz-progress-fill"></div>
            </div>

            <div class="ics-flow-body">
                @if ($errors->any())
                    <div class="alert alert-danger border-0 mb-3" role="alert">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div style="font-size:12px;font-weight:800;color:var(--ics-navy);text-transform:uppercase;letter-spacing:0.45px;margin-bottom:8px;">
                    <i class="fas fa-info-circle me-1 text-danger"></i> Test Instructions
                </div>
                <div class="ics-instructions-box">
                    {!! $test->instructions ?: '<p>1. Read each question carefully before selecting your answer.</p><p>2. Use the question palette to jump between questions at any time.</p><p>3. Ensure you click <strong>Submit Test</strong> before the timer runs out.</p>' !!}
                </div>

                <div class="ics-diag-box">
                    <div style="font-weight:800;color:#9a3412;margin-bottom:4px;">
                        <i class="fas fa-shield-halved me-1"></i> Examination Security Notice
                    </div>
                    <div>
                        This assessment runs in a secured exam environment. Switching tabs, copying questions, right-clicking, or opening browser developer tools is restricted during your attempt.
                    </div>
                    <div class="ics-security-tags">
                        @if($test->prevent_right_click)
                            <span class="ics-sec-tag"><i class="fas fa-ban"></i> Right-Click Disabled</span>
                        @endif
                        @if($test->prevent_copy_paste)
                            <span class="ics-sec-tag"><i class="fas fa-copy"></i> Copy / Paste Disabled</span>
                        @endif
                        @if($test->prevent_dev_tools)
                            <span class="ics-sec-tag"><i class="fas fa-code"></i> DevTools / View Source Blocked</span>
                        @endif
                        @if($test->randomize_questions)
                            <span class="ics-sec-tag"><i class="fas fa-shuffle"></i> Randomized Question Order</span>
                        @endif
                    </div>
                </div>

                <!-- Direct Launch CTA (No form fields) -->
                <form action="{{ route('employability-test-start', $test->slug) }}" method="POST">
                    @csrf
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2 border-top">
                        <span style="font-size:12px;color:var(--ics-muted);font-weight:600;">
                            <i class="fas fa-clock me-1"></i> Timer starts immediately once you begin.
                        </span>
                        <button type="submit" class="ics-cta-primary">
                            <span>Start Examination Now</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
