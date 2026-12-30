<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Career Score Report - {{ $attempt->candidate_name }} | {{ $test->title }}</title>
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
            --ics-warning: #b45309;
        }

        body {
            margin: 0;
            font-family: "Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: var(--ics-surface);
            color: var(--ics-text);
            -webkit-font-smoothing: antialiased;
        }

        /* Hero Report Banner (Single unified section combining Hero + #ics-report-unlock) */
        .ics-hero {
            position: relative;
            overflow: hidden;
            padding: 28px 0 44px;
            background:
                radial-gradient(circle at 90% 14%, rgba(196, 30, 58, 0.22), transparent 36%),
                radial-gradient(circle at 10% 88%, rgba(227, 167, 47, 0.16), transparent 40%),
                linear-gradient(135deg, #091936 0%, #112b57 54%, #173a74 100%);
            color: #ffffff;
            border-bottom: 5px solid var(--ics-crimson);
        }

        .ics-hero.ics-hero--locked {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .ics-unlock-card {
            background: #ffffff;
            color: var(--ics-text);
            border-radius: 18px;
            border: 1px solid var(--ics-border);
            box-shadow: 0 24px 54px -12px rgba(6, 16, 36, 0.56);
            overflow: hidden;
        }

        .ics-unlock-perks {
            list-style: none;
            padding: 0;
            margin: 0 0 14px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 10px;
            font-size: 12px;
            color: var(--ics-navy);
            font-weight: 600;
        }

        @media (max-width: 575px) {
            .ics-unlock-perks { grid-template-columns: 1fr; }
        }

        .ics-report-body {
            padding: 34px 0 56px;
            animation: icsUnlockFade 0.35s ease-out;
        }

        @keyframes icsUnlockFade {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .ics-top-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 16px;
            margin-bottom: 22px;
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

        .ics-eyebrow {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #ffd77a;
            background: rgba(227, 167, 47, 0.15);
            border: 1px solid rgba(227, 167, 47, 0.36);
            padding: 4px 11px;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .ics-title {
            font-size: clamp(26px, 3.6vw, 38px);
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .ics-score-hero-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 24px;
            margin-bottom: 22px;
        }

        .ics-big-score {
            font-size: clamp(38px, 5vw, 52px);
            font-weight: 900;
            line-height: 1;
            color: #ffd77a;
            letter-spacing: -0.03em;
            white-space: nowrap;
        }

        .ics-big-score small {
            font-size: 18px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.7);
        }

        .ics-verdict-title {
            font-size: 16px;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .ics-verdict-sub {
            font-size: 14px;
            line-height: 1.55;
            color: rgba(235, 242, 255, 0.86);
            margin: 0;
            max-width: 680px;
        }

        /* Benchmark Progress Table inside Navy Header (mirrors PDF Page 1) */
        .ics-bench-table-wrap {
            background: rgba(6, 17, 38, 0.45);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 14px;
            overflow: hidden;
        }

        .ics-bench-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .ics-bench-table th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.45px;
            color: rgba(255, 255, 255, 0.75);
            background: rgba(255, 255, 255, 0.06);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        .ics-bench-table td {
            padding: 11px 14px;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            vertical-align: middle;
        }

        .ics-bench-table tr:last-child td {
            border-bottom: none;
        }

        .ics-prog-track {
            width: 100%;
            min-width: 120px;
            height: 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            overflow: hidden;
        }

        .ics-prog-fill {
            height: 100%;
            border-radius: 999px;
        }

        /* Main Report Content */
        .ics-card {
            background: #ffffff;
            border: 1px solid var(--ics-border);
            border-radius: 16px;
            box-shadow: 0 12px 32px -12px rgba(15, 41, 82, 0.12);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .ics-card-head {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 22px;
            background: var(--ics-navy);
            color: #ffffff;
        }

        .ics-card-head.crimson {
            background: linear-gradient(135deg, var(--ics-crimson) 0%, #a5162f 100%);
        }

        .ics-card-head.emerald {
            background: linear-gradient(135deg, #0b6e4b 0%, var(--ics-success) 100%);
        }

        .ics-card-body {
            padding: 22px;
        }

        .ics-field label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--ics-navy);
            margin-bottom: 5px;
        }

        .ics-field input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--ics-border);
            border-radius: 9px;
            font-size: 13px;
            color: var(--ics-text);
            background: #ffffff;
        }

        .ics-field input:focus {
            outline: none;
            border-color: var(--ics-navy);
            box-shadow: 0 0 0 3px rgba(15, 41, 82, 0.1);
        }

        .ics-cta-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: linear-gradient(135deg, var(--ics-crimson) 0%, #e02445 100%);
            color: #ffffff !important;
            border: none;
            padding: 13px 24px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            box-shadow: 0 12px 26px -6px rgba(196, 30, 58, 0.45);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .ics-cta-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 32px -6px rgba(196, 30, 58, 0.6);
        }

        .ics-section-heading {
            font-size: 20px;
            font-weight: 900;
            color: var(--ics-navy);
            margin-bottom: 4px;
        }

        .ics-section-sub {
            font-size: 13px;
            color: var(--ics-muted);
            margin-bottom: 16px;
        }

        /* Weakness Cards */
        .ics-weak-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        @media (max-width: 767px) {
            .ics-weak-grid { grid-template-columns: 1fr; }
        }

        .ics-weak-item {
            padding: 15px 16px;
            border-radius: 12px;
            border: 1px solid #f4c7cf;
            border-left: 4px solid var(--ics-crimson);
            background: #fff7f8;
        }

        .ics-weak-tag {
            display: inline-block;
            font-size: 11px;
            font-weight: 800;
            color: var(--ics-crimson);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 5px;
        }

        /* PDF-style Scorecard & Workshop Table */
        .ics-pdf-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .ics-pdf-table th {
            background: var(--ics-navy);
            color: #ffffff;
            padding: 10px 14px;
            font-size: 12px;
            font-weight: 700;
            text-align: left;
        }

        .ics-pdf-table.crimson-th th {
            background: #a5162f;
        }

        .ics-pdf-table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--ics-border);
            vertical-align: top;
        }

        .ics-pdf-table tr:last-child td {
            border-bottom: none;
        }

        .ics-pdf-table tr.row-recommended {
            background: #fff8eb;
        }

        /* 3-Step Improvement Plan */
        .ics-step-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        @media (max-width: 820px) {
            .ics-step-list { grid-template-columns: 1fr; }
        }

        .ics-step-card {
            padding: 16px;
            border-radius: 12px;
            background: var(--ics-surface);
            border: 1px solid var(--ics-border);
        }

        .ics-step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: var(--ics-navy);
            color: #ffd77a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        /* Final Counselor CTA Banner */
        .ics-counselor-cta {
            background: linear-gradient(135deg, #091936 0%, #143366 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 28px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 20px 44px -12px rgba(9, 25, 54, 0.35);
        }

        @media print {
            .ics-no-print { display: none !important; }
            body { background: #ffffff; }
            .ics-hero { padding: 20px 0 24px; }
            .ics-card { box-shadow: none; break-inside: avoid; }
        }
    </style>
</head>
<body>
@php
    $firstName = trim(explode(' ', trim($attempt->candidate_name))[0] ?? $attempt->candidate_name);
    $totalQuestions = max(1, $questions->count());
    $isPassed = $attempt->total_score >= $test->pass_marks;
    $pct = round($attempt->percentage);
    $isStrong = $pct >= 80;
    $minutesTaken = floor(($attempt->time_taken ?? 0) / 60);
    $secondsTaken = ($attempt->time_taken ?? 0) % 60;
    $accuracyPct = round(($correctCount / $totalQuestions) * 100);
    $testLower = strtolower($test->title . ' ' . $test->slug);
    $recommendedWorkshopKey = str_contains($testLower, 'tally') ? 'tally'
        : (str_contains($testLower, 'excel') ? 'excel'
        : (str_contains($testLower, 'sap') ? 'sap'
        : (str_contains($testLower, 'zoho') ? 'zoho' : 'combined')));

    $counselorWaText = rawurlencode(
        "Hello ICA Counselor, I completed {$test->title} ({$attempt->total_score}/{$test->total_marks}, {$pct}%). " .
        "Name: {$attempt->candidate_name}" .
        ($candidateCity ? ", City: {$candidateCity}" : "") .
        ($attempt->candidate_phone ? ", WhatsApp: {$attempt->candidate_phone}" : "") .
        ". Please guide me on improving my weak areas and booking a free workshop."
    );
@endphp

<!-- 1. UNIFIED SINGLE-SECTION HERO + REPORT UNLOCK FORM (Mirrors ica-career-score.blade.php) -->
<section class="ics-hero {{ !$hasContactDetails ? 'ics-hero--locked' : '' }}">
    <div class="container" style="max-width:1180px;">
        <div class="ics-top-strip">
            <div class="ics-brand-pill">
                <span class="ics-brand-badge">ICA Career Score</span>
                <span>Employability Assessment Report</span>
            </div>
            <div class="ics-live-pill">
                <i class="fas fa-stopwatch text-warning"></i>
                <span>{{ $test->title }} · {{ $minutesTaken }}m {{ $secondsTaken }}s</span>
            </div>
        </div>

        <div class="row align-items-center g-4">
            <!-- Left Column: Personalized Greeting, Score Verdict & Benchmark Progress -->
            <div class="col-lg-7">
                <span class="ics-eyebrow">ICA CAREER SCORE — EMPLOYABILITY REPORT</span>
                <h1 class="ics-title">Hello {{ $attempt->candidate_name }}, here is your Career Score</h1>

                <div class="ics-score-hero-row">
                    <div class="ics-big-score">
                        {{ $attempt->total_score }}<small> / {{ $test->total_marks }}</small>
                    </div>
                    <div>
                        <div class="ics-verdict-title">
                            @if($isStrong)
                                Career Readiness: {{ $pct }}% — You meet the ICA benchmark!
                            @elseif($isPassed)
                                Career Readiness: {{ $pct }}% — Passed, but key skill gaps can slow you down.
                            @else
                                Career Readiness: {{ $pct }}% — Critical gaps detected that can get you stuck.
                            @endif
                        </div>
                        <p class="ics-verdict-sub">
                            @if($isStrong)
                                Your practical accuracy is strong ({{ $correctCount }} of {{ $totalQuestions }} right). Use this scorecard to validate your skills in interviews, or sharpen edge cases to command faster promotions.
                            @elseif($isPassed)
                                You cleared the {{ $test->pass_marks }}-mark pass bar, yet {{ $wrongCount + $unansweredCount }} missed questions show areas where live employer tests or salary appraisals can stall your growth.
                            @else
                                You scored below the {{ $test->pass_marks }}-mark benchmark ({{ $wrongCount + $unansweredCount }} questions missed or skipped). Without fixing these bottlenecks, technical job rounds become risky.
                            @endif
                        </p>
                    </div>
                </div>

                <!-- Benchmark Progress Table -->
                <div class="ics-bench-table-wrap">
                    <table class="ics-bench-table">
                        <thead>
                            <tr>
                                <th>Area / Benchmark</th>
                                <th style="width:34%;">Benchmark Progress</th>
                                <th>Score</th>
                                <th>Standard</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($sectionBreakdown->isNotEmpty())
                                @foreach($sectionBreakdown as $sec)
                                    @php
                                        $barColor = $sec['percent'] >= 80 ? '#22c55e' : ($sec['percent'] >= 50 ? '#e3a72f' : '#ef4444');
                                    @endphp
                                    <tr>
                                        <td class="fw-bold">{{ $sec['title'] }}</td>
                                        <td>
                                            <div class="ics-prog-track">
                                                <div class="ics-prog-fill" style="width:{{ min(100, $sec['percent']) }}%;background:{{ $barColor }};"></div>
                                            </div>
                                        </td>
                                        <td class="fw-bold">{{ $sec['earned_clean'] }}/{{ $sec['possible_clean'] }}</td>
                                        <td>
                                            <span class="badge {{ $sec['percent'] >= 80 ? 'bg-success' : ($sec['percent'] >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                                {{ $sec['standard'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td class="fw-bold">{{ $test->title }}</td>
                                    <td>
                                        <div class="ics-prog-track">
                                            <div class="ics-prog-fill" style="width:{{ min(100, $pct) }}%;background:{{ $pct >= 80 ? '#22c55e' : ($pct >= 50 ? '#e3a72f' : '#ef4444') }};"></div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">{{ $attempt->total_score }}/{{ $test->total_marks }}</td>
                                    <td>
                                        <span class="badge {{ $isStrong ? 'bg-success' : ($isPassed ? 'bg-warning text-dark' : 'bg-danger') }}">
                                            {{ $isStrong ? 'At ICA' : ($isPassed ? 'Developing' : 'Gap') }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Accuracy ({{ $correctCount }}/{{ $totalQuestions }} right)</td>
                                    <td>
                                        <div class="ics-prog-track">
                                            <div class="ics-prog-fill" style="width:{{ min(100, $accuracyPct) }}%;background:{{ $accuracyPct >= 80 ? '#22c55e' : ($accuracyPct >= 50 ? '#e3a72f' : '#ef4444') }};"></div>
                                        </div>
                                    </td>
                                    <td class="fw-bold">{{ $accuracyPct }}%</td>
                                    <td>
                                        <span class="badge {{ $accuracyPct >= 80 ? 'bg-success' : ($accuracyPct >= 50 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                            {{ $accuracyPct >= 80 ? 'Strong' : 'Needs Review' }}
                                        </span>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right Column: Integrated Report Unlock Card (inside same hero section) -->
            <div class="col-lg-5">
                <section id="ics-report-unlock" class="ics-unlock-card ics-no-print">
                    @if(!$hasContactDetails)
                        <div class="ics-card-head crimson">
                            <div class="fw-bold" style="font-size:14px;">
                                <i class="fas fa-file-pdf me-1"></i> Get Detailed Score Report PDF
                            </div>
                            <span class="badge bg-light text-danger fw-bold">UNLOCK REPORT</span>
                        </div>
                        <div class="ics-card-body">
                            <p class="mb-2" style="font-size:13px;color:var(--ics-muted);line-height:1.5;">
                                Fill in your <strong>Email</strong>, <strong>WhatsApp Number</strong>, and <strong>City</strong> to unlock the full breakdown below &amp; receive your PDF:
                            </p>

                            <ul class="ics-unlock-perks">
                                <li><i class="fas fa-check-circle text-success me-1"></i> Weakness Breakdown</li>
                                <li><i class="fas fa-check-circle text-success me-1"></i> 3-Step Improvement Plan</li>
                                <li><i class="fas fa-check-circle text-success me-1"></i> Free Workshop Match</li>
                                <li><i class="fas fa-check-circle text-success me-1"></i> Printable Score PDF</li>
                            </ul>

                            @if ($errors->any())
                                <div class="alert alert-danger border-0 py-2 mb-3">
                                    <ul class="mb-0 small">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('employability-test-save-lead', ['slug' => $test->slug, 'attemptId' => $attempt->id]) }}" method="POST">
                                @csrf
                                <div class="ics-field mb-2">
                                    <label for="candidate_email">Email Address *</label>
                                    <input type="email" id="candidate_email" name="candidate_email" value="{{ old('candidate_email', $attempt->candidate_email) }}" required placeholder="you@example.com">
                                </div>
                                <div class="ics-field mb-2">
                                    <label for="candidate_phone">WhatsApp Number *</label>
                                    <input type="tel" id="candidate_phone" name="candidate_phone" value="{{ old('candidate_phone', $attempt->candidate_phone) }}" required placeholder="10-digit WhatsApp number">
                                </div>
                                <div class="ics-field mb-3">
                                    <label for="candidate_city">City *</label>
                                    <input type="text" id="candidate_city" name="candidate_city" value="{{ old('candidate_city', $candidateCity) }}" required placeholder="e.g. Kolkata, Delhi, Pune">
                                </div>

                                <button type="submit" class="ics-cta-primary w-100 justify-content-center mb-2">
                                    <span>Unlock Full Report &amp; Send PDF</span>
                                    <i class="fas fa-arrow-right"></i>
                                </button>
                                <div class="text-center" style="font-size:11px;color:var(--ics-muted);">
                                    <i class="fas fa-lock me-1 text-success"></i> Instant unlock on this page + PDF delivery
                                </div>
                            </form>
                        </div>
                    @else
                        <div class="ics-card-head emerald">
                            <div class="fw-bold" style="font-size:14px;">
                                <i class="fas fa-check-circle me-1"></i> Detailed Score Report Unlocked
                            </div>
                            <span class="badge bg-light text-success fw-bold">PDF READY</span>
                        </div>
                        <div class="ics-card-body">
                            <p class="mb-2" style="font-size:13px;color:var(--ics-muted);">
                                Your complete weakness diagnostic, 3-step guideline, and workshop roadmap are unlocked below.
                            </p>
                            <div class="p-2 rounded-3 mb-3" style="background:var(--ics-surface);border:1px solid var(--ics-border);font-size:12px;">
                                <div><strong>Email:</strong> {{ $attempt->candidate_email }}</div>
                                <div><strong>WhatsApp:</strong> {{ $attempt->candidate_phone }}</div>
                                <div><strong>City:</strong> {{ $candidateCity }}</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="button" onclick="window.print()" class="ics-cta-primary justify-content-center" style="padding:11px 16px;font-size:13px;">
                                    <i class="fas fa-download"></i> Download / Print Detailed PDF
                                </button>
                                <a href="https://wa.me/918450006000?text={{ $counselorWaText }}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold" style="padding:10px 14px;font-size:13px;border-radius:10px;">
                                    <i class="fab fa-whatsapp me-1"></i> Get PDF on WhatsApp
                                </a>
                                <a href="#ics-unlocked-report" class="btn btn-outline-primary btn-sm fw-bold" style="border-radius:9px;">
                                    View Weakness &amp; Improvement Guide ↓
                                </a>
                            </div>
                        </div>
                    @endif
                </section>
            </div>
        </div>
    </div>
</section>

@if($hasContactDetails)
<main id="ics-unlocked-report" class="ics-report-body">
    <div class="container" style="max-width:1180px;">

        <!-- 3. CATCHY MARKETING SECTION: FEW POINTS OF YOUR WEAKNESS (WHAT MAKES YOU STUCK) -->
        <section class="ics-card">
            <div class="ics-card-body">
                <h2 class="ics-section-heading">Where You Risk Getting Stuck — Key Weakness Points</h2>
                <p class="ics-section-sub">
                    Even smart candidates lose job offers or increments over small practical gaps. Here is what could hold {{ $firstName }} back in real work and hiring rounds:
                </p>

                <div class="ics-weak-grid mb-4">
                    @if($weakQuestions->isNotEmpty())
                        @foreach($weakQuestions as $idx => $wk)
                            <div class="ics-weak-item">
                                <span class="ics-weak-tag">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    {{ $wk['status'] }} · {{ $wk['section'] }}
                                </span>
                                <div class="fw-bold mb-1" style="font-size:13px;color:var(--ics-navy);">
                                    {{ \Illuminate\Support\Str::limit($wk['question'], 115) }}
                                </div>
                                <p class="mb-0" style="font-size:12px;color:var(--ics-muted);line-height:1.55;">
                                    {{ $wk['explanation'] ? \Illuminate\Support\Str::limit($wk['explanation'], 165) : 'Hesitating on this exact workflow slows down live reconciliations and triggers avoidable errors during timed hiring tests.' }}
                                </p>
                            </div>
                        @endforeach
                    @else
                        <div class="ics-weak-item">
                            <span class="ics-weak-tag"><i class="fas fa-bolt me-1"></i> Timed Employer Pressure</span>
                            <div class="fw-bold mb-1" style="font-size:13px;color:var(--ics-navy);">15-Minute Live Screen Tests Expose Theory-Only Knowledge</div>
                            <p class="mb-0" style="font-size:12px;color:var(--ics-muted);line-height:1.55;">
                                Multiple-choice accuracy is great, yet employers evaluate how fast you fix messy real-company data under strict audit deadlines.
                            </p>
                        </div>
                        <div class="ics-weak-item">
                            <span class="ics-weak-tag"><i class="fas fa-chart-line me-1"></i> Promotion &amp; Appraisal Ceiling</span>
                            <div class="fw-bold mb-1" style="font-size:13px;color:var(--ics-navy);">Routine Entries Alone Do Not Unlock Higher Pay</div>
                            <p class="mb-0" style="font-size:12px;color:var(--ics-muted);line-height:1.55;">
                                Stepping up to senior MIS, GST reconciliation, and compliance ownership requires error-free cross-tool execution—not guesswork.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- PDF-style Scorecard & Career Relevance Table -->
                <div style="border:1px solid var(--ics-border);border-radius:12px;overflow:hidden;">
                    <table class="ics-pdf-table">
                        <thead>
                            <tr>
                                <th style="width:24%;">Metric</th>
                                <th style="width:16%;">Your Score</th>
                                <th>Assessment &amp; Career Relevance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold" style="color:var(--ics-navy);">
                                    {{ $test->title }}
                                    <div class="small fw-normal text-muted">{{ $isStrong ? 'At ICA standard' : ($isPassed ? 'Cleared pass bar' : 'Below benchmark') }}</div>
                                </td>
                                <td class="fw-bold" style="color:{{ $isPassed ? 'var(--ics-success)' : 'var(--ics-crimson)' }};">
                                    {{ $attempt->total_score }}/{{ $test->total_marks }}
                                </td>
                                <td style="color:var(--ics-text);">
                                    You answered <strong>{{ $correctCount }} out of {{ $totalQuestions }}</strong> questions accurately in {{ $minutesTaken }}m {{ $secondsTaken }}s. Employers test practical speed first, so eliminating small errors immediately boosts your shortlist rate.
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold" style="color:var(--ics-navy);">
                                    Missed / Skipped Gaps
                                    <div class="small fw-normal text-muted">Priority focus areas</div>
                                </td>
                                <td class="fw-bold" style="color:var(--ics-crimson);">
                                    {{ $wrongCount + $unansweredCount }} Qs
                                </td>
                                <td style="color:var(--ics-text);">
                                    @if(($wrongCount + $unansweredCount) > 0)
                                        These {{ $wrongCount }} incorrect and {{ $unansweredCount }} skipped questions represent exact topics where candidates get stuck during live machine tests and statutory compliance reviews.
                                    @else
                                        Zero missed questions—keep your edge sharp with live AI-assisted accounting workflows and multi-tool MIS dashboards.
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 4. NEXT SECTION: GUIDELINE HOW TO IMPROVE + FREE WORKSHOP OPTIONS (Mirrors attached PDF) -->
        <section class="ics-card">
            <div class="ics-card-body">
                <h2 class="ics-section-heading">Your 3-Step Guideline to Improve &amp; Stand Out</h2>
                <p class="ics-section-sub">
                    Follow this proven roadmap to turn your weak spots into verified job-ready strengths:
                </p>

                <div class="ics-step-list mb-4">
                    <div class="ics-step-card">
                        <span class="ics-step-num">1</span>
                        <h6 class="fw-bold mb-1" style="color:var(--ics-navy);">Fix Your Weakest Area First</h6>
                        <p class="mb-0" style="font-size:13px;color:var(--ics-muted);line-height:1.55;">
                            Stop revising what you already know. Focus directly on the missed topics above—closing one major gap delivers the fastest jump in interview and appraisal confidence.
                        </p>
                    </div>
                    <div class="ics-step-card">
                        <span class="ics-step-num">2</span>
                        <h6 class="fw-bold mb-1" style="color:var(--ics-navy);">Practise on Real Work, Not Theory</h6>
                        <p class="mb-0" style="font-size:13px;color:var(--ics-muted);line-height:1.55;">
                            Employers hire people who can deliver on Day 1. Train on live company vouchers, real GSTR-2B/TDS reconciliations, Power BI MIS reports, and timed software tasks.
                        </p>
                    </div>
                    <div class="ics-step-card">
                        <span class="ics-step-num">3</span>
                        <h6 class="fw-bold mb-1" style="color:var(--ics-navy);">Retake &amp; Show Verified Proof</h6>
                        <p class="mb-0" style="font-size:13px;color:var(--ics-muted);line-height:1.55;">
                            Join a free 5-day practical workshop (opens with a 15-minute hands-on check), then retake the test. Use your before-and-after report as proof in interviews.
                        </p>
                    </div>
                </div>

                <!-- Recommended Free Workshop Table (inspired by PDF Page 2) -->
                <div style="background:#fff7f8;border:1px solid #f4c7cf;border-left:4px solid var(--ics-crimson);border-radius:12px;padding:16px;">
                    <div class="fw-bold mb-1" style="color:var(--ics-crimson);font-size:15px;">
                        {{ $firstName }}, Upgrade Faster with a Free Practical Workshop
                    </div>
                    <p class="mb-3" style="font-size:12px;color:var(--ics-muted);">
                        Seats are limited to 15 per batch for hands-on attention across 100+ ICA centres in 23 states (plus weekly online combined batches).
                    </p>
                    <div style="border:1px solid var(--ics-border);border-radius:10px;overflow:hidden;background:#fff;">
                        <table class="ics-pdf-table crimson-th">
                            <thead>
                                <tr>
                                    <th style="width:42%;">Workshop Track</th>
                                    <th>Practical Focus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="{{ $recommendedWorkshopKey === 'tally' ? 'row-recommended' : '' }}">
                                    <td class="fw-bold">
                                        Free 5-day TallyPrime Practical Workshop
                                        @if($recommendedWorkshopKey === 'tally') <span class="badge bg-danger ms-1">Recommended</span> @endif
                                    </td>
                                    <td>Hands-on TallyPrime entries, BRS, GST &amp; payroll on real company data at your nearest ICA centre.</td>
                                </tr>
                                <tr class="{{ $recommendedWorkshopKey === 'excel' ? 'row-recommended' : '' }}">
                                    <td class="fw-bold">
                                        Free 5-day Advanced Excel &amp; Power BI Workshop
                                        @if($recommendedWorkshopKey === 'excel') <span class="badge bg-danger ms-1">Recommended</span> @endif
                                    </td>
                                    <td>Build XLOOKUP reconciliations, Pivot MIS reports, Power Query automation, and Power BI dashboards.</td>
                                </tr>
                                <tr class="{{ $recommendedWorkshopKey === 'sap' ? 'row-recommended' : '' }}">
                                    <td class="fw-bold">
                                        Free 5-day SAP S/4HANA FICO Practical Workshop
                                        @if($recommendedWorkshopKey === 'sap') <span class="badge bg-danger ms-1">Recommended</span> @endif
                                    </td>
                                    <td>Live enterprise FICO workflows: ACDOCA, MIGO/MIRO, BP master, F110 payment run &amp; period closing.</td>
                                </tr>
                                <tr class="{{ $recommendedWorkshopKey === 'zoho' ? 'row-recommended' : '' }}">
                                    <td class="fw-bold">
                                        Free 5-day Zoho Books &amp; Cloud GST Workshop
                                        @if($recommendedWorkshopKey === 'zoho') <span class="badge bg-danger ms-1">Recommended</span> @endif
                                    </td>
                                    <td>Cloud invoicing, expenses, GST filing, e-way bills, transaction locking, and bank feeds.</td>
                                </tr>
                                <tr class="{{ $recommendedWorkshopKey === 'combined' ? 'row-recommended' : '' }}">
                                    <td class="fw-bold">
                                        Free Combined Workshop (All Core Areas + AI Tools)
                                        @if($recommendedWorkshopKey === 'combined') <span class="badge bg-danger ms-1">Recommended</span> @endif
                                    </td>
                                    <td>Practical look across software, Excel, GST compliance, interview communication &amp; AI productivity tools.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. LAST CTA SECTION: "For more information Contact to Counselor" -->
        <section class="ics-counselor-cta ics-no-print">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="ics-eyebrow mb-2">1-ON-1 CAREER GUIDANCE</span>
                    <h2 class="fw-black mb-2" style="font-size:clamp(22px, 3vw, 28px);color:#ffffff;">
                        Ready to turn this score into a better job or promotion?
                    </h2>
                    <p class="mb-0" style="font-size:14px;color:rgba(235, 242, 255, 0.86);line-height:1.6;">
                        Speak directly with an ICA Academic &amp; Career Counselor to review your {{ $attempt->total_score }}/{{ $test->total_marks }} score, plan your weakest-area fix, and reserve your free 15-seat practical workshop batch.
                    </p>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="https://wa.me/918450006000?text={{ $counselorWaText }}" target="_blank" rel="noopener noreferrer" class="ics-cta-primary w-100 justify-content-center mb-2">
                        <i class="fab fa-whatsapp fs-5"></i>
                        <span>For more information Contact to Counselor</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <div class="d-flex flex-wrap justify-content-center justify-content-lg-end gap-3" style="font-size:12px;color:rgba(255,255,255,0.78);">
                        <span><i class="fas fa-phone-alt me-1 text-warning"></i> WhatsApp / Desk: <strong>84 5000 6000</strong></span>
                        <a href="{{ url('/contact-us') }}" style="color:#ffd77a;text-decoration:underline;font-weight:700;">Contact ICA Center →</a>
                    </div>
                </div>
            </div>
        </section>

    </div>
</main>
@if(session('report_unlocked'))
<script>
    window.addEventListener('load', function () {
        var target = document.getElementById('ics-unlocked-report');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
</script>
@endif
@endif
</body>
</html>
