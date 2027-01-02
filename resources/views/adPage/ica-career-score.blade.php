@extends('layouts.main')
@php
    $employabilityTests = collect();
    $scopedSetIds = [];
    try {
        if (isset($contentMain) && $contentMain instanceof \App\Models\Adspage) {
            $scopedSetIds = $contentMain->getEmployabilityQuestionSetIds();
            $employabilityTests = $contentMain->getEmployabilityTestsWithQuestionSets();
        } else {
            $employabilityTests = \App\Models\EmployabilityTest::where('status', 'active')
                ->withCount('questions')
                ->with(['questionSets' => function ($q) {
                    $q->withCount('questions')
                        ->withSum('questions', 'marks')
                        ->orderBy('sort_order', 'asc');
                }])
                ->latest()
                ->get();
        }
    } catch (\Throwable $e) {
        $employabilityTests = collect();
    }

    $testsPayload = $employabilityTests->map(function ($t) use ($scopedSetIds) {
        $sets = ($t->questionSets ?? collect())->values();
        $hasScopedSets = !empty($scopedSetIds) && $sets->isNotEmpty();

        $effectiveQuestionsCount = $hasScopedSets
            ? (int) $sets->sum(fn ($s) => (int) ($s->questions_count ?? 0))
            : (int) ($t->questions_count ?? 0);

        $effectiveTotalMarks = $hasScopedSets
            ? (float) $sets->sum(fn ($s) => (float) ($s->questions_sum_marks ?? 0))
            : (float) $t->total_marks;

        $effectiveTimeLimit = $hasScopedSets && (int) $sets->sum(fn ($s) => (int) ($s->set_time_limit ?? 0)) > 0
            ? (int) $sets->sum(fn ($s) => (int) ($s->set_time_limit ?? 0))
            : (int) $t->total_time_limit;

        $questionSetsPayload = $sets->map(function ($s) {
            return [
                'id' => (int) $s->id,
                'title' => $s->title,
                'description' => $s->description ?? '',
                'set_time_limit' => $s->set_time_limit ? (int) $s->set_time_limit : null,
                'questions_count' => (int) ($s->questions_count ?? 0),
                'marks' => (float) ($s->questions_sum_marks ?? 0),
            ];
        })->values();

        return [
            'id' => (int) $t->id,
            'title' => $t->title,
            'slug' => $t->slug,
            'description' => \Illuminate\Support\Str::limit(strip_tags($t->description ?? ''), 125),
            'total_marks' => $effectiveTotalMarks > 0 ? $effectiveTotalMarks : (float) $t->total_marks,
            'total_time_limit' => $effectiveTimeLimit > 0 ? $effectiveTimeLimit : (int) $t->total_time_limit,
            'pass_marks' => (float) $t->pass_marks,
            'questions_count' => $effectiveQuestionsCount,
            'question_sets' => $questionSetsPayload,
            'start_url' => route('employability-test-start', $t->slug),
            'instructions_url' => route('employability-test-instructions', $t->slug),
        ];
    })->values();

    $defaultTest = $testsPayload->first();
@endphp

@section('style')
<style>
    :root {
        --ics-navy: #0f2952;
        --ics-navy-deep: #091a38;
        --ics-crimson: #c41e3a;
        --ics-crimson-dark: #a0162d;
        --ics-gold: #e3a72f;
        --ics-surface: #f4f7fb;
        --ics-border: #dce4f0;
        --ics-text: #13223b;
        --ics-muted: #52627a;
        --ics-success: #0f8a5f;
        --ics-warning: #b45309;
    }
    header.custom-header-style {
    display: none;
}

    footer {
        display: none;
    }
    #feedback{
        display: none;

    }

    /* 1-Section Step 1 Banner (clears absolute .custom-header-style cleanly) */
    .ics-hero {
        position: relative;
        overflow: hidden;
        padding: 30px 0 116px;
        background:
            radial-gradient(circle at 90% 16%, rgba(196, 30, 58, 0.22), transparent 36%),
            radial-gradient(circle at 10% 88%, rgba(227, 167, 47, 0.18), transparent 40%),
            linear-gradient(135deg, #091936 0%, #112b57 54%, #173a74 100%);
        color: #ffffff;
        font-family: "Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    @media (max-width: 991px) {
        .ics-hero { padding: 30px 0 132px; }
    }

    .ics-hero p {
        color: rgba(235, 242, 255, 0.88);
    }

    .ics-top-strip {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 18px;
        margin-bottom: 24px;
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

    /* Audience Switcher */
    .ics-audience-switch {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 4px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        margin-bottom: 14px;
    }

    .ics-aud-btn {
        border: none;
        background: transparent;
        color: rgba(255, 255, 255, 0.8);
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .ics-aud-btn.active {
        background: #ffffff;
        color: var(--ics-navy);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.22);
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
        margin-bottom: 14px;
    }

    .ics-title {
        font-size: clamp(28px, 3.8vw, 44px);
        font-weight: 900;
        line-height: 1.14;
        letter-spacing: -0.02em;
        color: #ffffff;
        margin-bottom: 14px;
    }

    .ics-title .ics-underline {
        color: #ffd77a;
        text-decoration: underline;
        text-decoration-color: var(--ics-crimson);
        text-underline-offset: 6px;
        text-decoration-thickness: 3px;
    }

    .ics-subhead {
        font-size: 15px;
        line-height: 1.6;
        max-width: 590px;
        margin-bottom: 18px;
    }

    .ics-stack-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: rgba(255, 255, 255, 0.74);
        margin-bottom: 8px;
    }

    .ics-stack-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 22px;
    }

    .ics-stack-btn {
        padding: 8px 15px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .ics-stack-btn:hover {
        border-color: #ffd77a;
    }

    .ics-stack-btn.active {
        background: #ffd77a;
        color: var(--ics-navy-deep);
        border-color: #ffd77a;
    }

    /* Hero Question Sets Strip */
    .ics-hero-sets-wrap {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 11px 13px;
        margin-bottom: 18px;
    }

    .ics-hero-sets-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 8px;
    }

    .ics-hero-sets-label {
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: rgba(255, 255, 255, 0.8);
    }

    .ics-hero-sets-summary {
        font-size: 11px;
        font-weight: 700;
        color: #ffd77a;
    }

    .ics-hero-sets-row {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .ics-hero-set-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 11px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.22);
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .ics-hero-set-btn:hover {
        border-color: #ffd77a;
    }

    .ics-hero-set-btn.active {
        background: #ffffff;
        color: var(--ics-navy);
        border-color: #ffffff;
    }

    .ics-hero-set-meta {
        font-size: 11px;
        font-weight: 600;
        opacity: 0.82;
    }

    /* Sticky Bottom Screen CTA Bar (replaces inline banner CTA) */
    .ics-sticky-bar {
        position: fixed;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 9995;
        background: rgba(9, 25, 54, 0.94);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-top: 1px solid rgba(255, 255, 255, 0.16);
        box-shadow: 0 -10px 30px rgba(9, 25, 54, 0.38);
        padding: 12px 0;
        color: #ffffff;
        font-family: "Roboto", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    }

    .ics-sticky-inner {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .ics-sticky-info {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .ics-sticky-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 215, 122, 0.14);
        border: 1px solid rgba(255, 215, 122, 0.38);
        color: #ffd77a;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 5px 10px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .ics-sticky-track {
        font-size: 14px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.25;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 440px;
    }

    .ics-sticky-sub {
        font-size: 12px;
        color: rgba(235, 242, 255, 0.8);
        line-height: 1.3;
    }

    .ics-sticky-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-left: auto;
    }

    .ics-cta-primary {
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background: linear-gradient(135deg, var(--ics-crimson) 0%, #e02445 100%);
        color: #ffffff !important;
        border: none;
        padding: 13px 24px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 12px 26px -6px rgba(196, 30, 58, 0.65);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .ics-cta-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 32px -6px rgba(196, 30, 58, 0.8);
    }

    .ics-cta-pill {
        background: rgba(255, 255, 255, 0.18);
        padding: 3px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .ics-cta-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.26);
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.18s ease;
        text-decoration: none;
    }

    .ics-cta-secondary:hover {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff !important;
    }

    @media (max-width: 991px) {
        .ics-sticky-badge, .ics-sticky-sub { display: none; }
        .ics-sticky-track { max-width: 100%; font-size: 13px; }
    }

    @media (max-width: 767px) {
        .ics-sticky-bar { padding: 10px 0; }
        .ics-sticky-inner { flex-direction: column; align-items: stretch; gap: 8px; }
        .ics-sticky-info { justify-content: center; text-align: center; }
        .ics-sticky-actions { margin-left: 0; width: 100%; }
        .ics-sticky-actions .ics-cta-primary { width: 100%; padding: 12px 18px; font-size: 14px; }
        .ics-sticky-actions .ics-cta-secondary { width: 100%; padding: 10px 14px; }
    }

    /* 4-Tile Trust Strip */
    .ics-metrics-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
    }

    @media (max-width: 767px) {
        .ics-metrics-grid { grid-template-columns: repeat(2, 1fr); }
    }

    .ics-metric-tile {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        padding: 10px 12px;
    }

    .ics-metric-tile strong {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #ffffff;
    }

    .ics-metric-tile span {
        display: block;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.74);
    }

    /* Right Column Interactive Scorecard Preview Card */
    .ics-preview-card {
        background: #ffffff;
        color: var(--ics-text);
        border-radius: 18px;
        border: 1px solid var(--ics-border);
        padding: 20px;
        box-shadow: 0 24px 52px -12px rgba(6, 16, 36, 0.56);
    }

    .ics-preview-card p {
        color: var(--ics-text);
        margin: 0;
    }

    .ics-preview-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 12px;
        margin-bottom: 12px;
        border-bottom: 1px solid var(--ics-border);
    }

    .ics-preview-kicker {
        font-size: 11px;
        font-weight: 800;
        color: var(--ics-crimson);
        text-transform: uppercase;
        letter-spacing: 0.45px;
    }

    .ics-preview-sub {
        font-size: 14px;
        font-weight: 800;
        color: var(--ics-navy);
    }

    .ics-preview-score {
        font-size: 22px;
        font-weight: 900;
        color: var(--ics-navy);
        line-height: 1;
    }

    .ics-radar-poly {
        transition: points 0.4s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ics-diag-box {
        background: #fff8eb;
        border: 1px solid #f5d896;
        border-radius: 12px;
        padding: 11px 12px;
        margin: 10px 0 0;
    }

    /* Same-Banner Wizard Card (No separate section, no step indicators) */
    .ics-hidden {
        display: none !important;
    }

    .ics-wizard-wrap {
        animation: icsFadeIn 0.28s ease-out;
    }

    @keyframes icsFadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .ics-flow-card {
        width: 100%;
        max-width: 840px;
        margin: 0 auto;
        background: #ffffff;
        color: var(--ics-text);
        border-radius: 18px;
        border: 1px solid var(--ics-border);
        overflow: hidden;
        box-shadow: 0 24px 54px -12px rgba(6, 16, 36, 0.56);
    }

    .ics-flow-card p {
        color: var(--ics-muted);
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
        width: 20%;
        background: linear-gradient(90deg, var(--ics-crimson), var(--ics-gold));
        transition: width 0.32s ease;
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

    .ics-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 12px;
    }

    @media (max-width: 600px) {
        .ics-form-grid { grid-template-columns: 1fr; }
    }

    .ics-field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--ics-navy);
    }

    .ics-field input {
        width: 100%;
        padding: 9px 11px;
        border: 1px solid var(--ics-border);
        border-radius: 8px;
        font-size: 13px;
        color: var(--ics-text);
        background: #ffffff;
    }

    /* Radio Button Grid (Employability Tests) & Radio Button Boxes */
    .ics-group-label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: var(--ics-navy);
        margin-bottom: 7px;
    }

    .ics-test-radio-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .ics-test-radio-grid--single {
        grid-template-columns: 1fr;
    }

    .ics-test-radio-grid--two {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    @media (max-width: 820px) {
        .ics-test-radio-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* Wizard Question Sets Selector */
    .ics-wiz-sets-wrap {
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px dashed var(--ics-border);
    }

    .ics-wiz-sets-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 7px;
        font-size: 12px;
        font-weight: 700;
        color: var(--ics-navy);
    }

    .ics-wiz-sets-row {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .ics-wiz-set-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 8px;
        border: 1.5px solid var(--ics-border);
        background: #ffffff;
        color: var(--ics-navy);
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .ics-wiz-set-btn:hover {
        border-color: #93afd9;
    }

    .ics-wiz-set-btn.active {
        border-color: var(--ics-crimson);
        background: #fff5f6;
        color: var(--ics-crimson);
    }

    .ics-wiz-set-desc {
        margin: 7px 0 0;
        font-size: 12px;
        color: var(--ics-muted);
    }

    .ics-box-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .ics-box-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    @media (max-width: 600px) {
        .ics-test-radio-grid,
        .ics-box-grid-2,
        .ics-box-grid-3 {
            grid-template-columns: 1fr;
        }
    }

    .ics-radio-card,
    .ics-radio-box {
        position: relative;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 13px;
        border-radius: 11px;
        border: 1.5px solid var(--ics-border);
        background: #ffffff;
        cursor: pointer;
        transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
        margin: 0;
    }

    .ics-radio-card:hover,
    .ics-radio-box:hover {
        border-color: #93afd9;
    }

    .ics-radio-card.active,
    .ics-radio-box.active {
        border-color: var(--ics-navy);
        background: #eef4ff;
        box-shadow: 0 4px 12px -4px rgba(15, 41, 82, 0.22);
    }

    .ics-radio-card input[type="radio"],
    .ics-radio-box input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .ics-radio-dot {
        flex-shrink: 0;
        width: 17px;
        height: 17px;
        margin-top: 2px;
        border-radius: 50%;
        border: 2px solid #94a3b8;
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: border-color 0.16s ease;
    }

    .ics-radio-card.active .ics-radio-dot,
    .ics-radio-box.active .ics-radio-dot {
        border-color: var(--ics-crimson);
    }

    .ics-radio-dot::after {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--ics-crimson);
        transform: scale(0);
        transition: transform 0.15s ease;
    }

    .ics-radio-card.active .ics-radio-dot::after,
    .ics-radio-box.active .ics-radio-dot::after {
        transform: scale(1);
    }

    .ics-radio-content {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .ics-radio-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--ics-navy);
        line-height: 1.25;
    }

    .ics-radio-meta {
        font-size: 12px;
        color: var(--ics-muted);
        margin-top: 2px;
    }

    /* Range Bars */
    .ics-range-card {
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid var(--ics-border);
        background: var(--ics-surface);
    }

    .ics-range-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        margin-bottom: 10px;
    }

    .ics-range-val {
        font-size: 12px;
        font-weight: 800;
        color: var(--ics-crimson);
        background: #ffffff;
        border: 1px solid #f3c4cd;
        padding: 3px 9px;
        border-radius: 999px;
    }

    .ics-range-input {
        -webkit-appearance: none;
        appearance: none;
        width: 100%;
        height: 7px;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--ics-crimson) 0%, var(--ics-crimson) 33.3%, var(--ics-border) 33.3%, var(--ics-border) 100%);
        outline: none;
        cursor: pointer;
    }

    .ics-range-input::-webkit-slider-thumb {
        -webkit-appearance: none;


        
        appearance: none;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--ics-navy);
        border: 3px solid #ffffff;
        box-shadow: 0 2px 8px rgba(15, 41, 82, 0.35);
        cursor: pointer;
    }

    .ics-range-input::-moz-range-thumb {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: var(--ics-navy);
        border: 3px solid #ffffff;
        box-shadow: 0 2px 8px rgba(15, 41, 82, 0.35);
        cursor: pointer;
    }

    .ics-range-ticks {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 4px;
        margin-top: 8px;
    }

    .ics-range-tick {
        background: transparent;
        border: none;
        padding: 2px 0;
        font-size: 11px;
        font-weight: 600;
        color: var(--ics-muted);
        text-align: center;
        cursor: pointer;
    }

    .ics-range-tick.active {
        color: var(--ics-navy);
        font-weight: 800;
    }

    .ics-test-summary-card {
        padding: 12px 14px;
        border-radius: 12px;
        background: #eef4ff;
        border: 1px solid #c7d9f8;
        margin-bottom: 14px;
    }

    .ics-consent-box {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 11px 12px;
        border-radius: 10px;
        background: var(--ics-surface);
        border: 1px solid var(--ics-border);
        font-size: 12px;
        color: var(--ics-muted);
        margin-bottom: 16px;
        cursor: pointer;
    }

    .ics-q-card {
        padding: 12px;
        border-radius: 12px;
        border: 1px solid var(--ics-border);
        background: var(--ics-surface);
        margin-bottom: 10px;
    }

    .ics-rate-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 6px;
        margin-top: 8px;
    }

    @media (max-width: 600px) {
        .ics-rate-grid { grid-template-columns: repeat(2, 1fr); }
    }

    .ics-rate-btn {
        padding: 7px 6px;
        border-radius: 7px;
        border: 1px solid var(--ics-border);
        background: #ffffff;
        color: var(--ics-text);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .ics-rate-btn.active {
        background: var(--ics-navy);
        color: #ffffff;
        border-color: var(--ics-navy);
    }

    .ics-para-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 14px 0;
    }

    @media (max-width: 600px) {
        .ics-para-grid { grid-template-columns: 1fr; }
    }

    .ics-para-card {
        padding: 12px;
        border-radius: 10px;
        border: 1px solid var(--ics-border);
        background: var(--ics-surface);
    }

    .ics-para-card.lowest {
        border-color: var(--ics-crimson);
        background: #fff5f6;
    }

    @media print {
        .custom-header-style, footer, #feedback, .ics-top-strip, .ics-sticky-bar, .ics-no-print {
            display: none !important;
        }
        .ics-hero {
            background: #ffffff !important;
            padding: 0 !important;
        }
        .ics-flow-card {
            box-shadow: none !important;
            border: none !important;
            max-width: 100% !important;
        }
    }
</style>
@endsection

@section('content')
<section class="ics-hero" id="ics-step1-banner" aria-label="ICA Career Score Step 1 Banner">
    <div class="container">
        <!-- Compact Diagnostic Context Strip -->
        <div class="ics-top-strip">
            <div class="ics-brand-pill">
                <span class="ics-brand-badge">ICA Career Score</span>
                <span>4-Minute Skill Mirror &amp; Employability Check</span>
            </div>
            <div class="ics-live-pill">
                <span class="ics-pulse"></span>
                @if($employabilityTests->isNotEmpty())
                    <span>{{ $employabilityTests->count() }} Live Employability {{ \Illuminate\Support\Str::plural('Test', $employabilityTests->count()) }} Connected</span>
                @else
                    <span>Free Assessment · Instant Radar PDF</span>
                @endif
            </div>
        </div>

        <!-- Wizard View 1: Initial 1-Section Hero Grid -->
        <div id="ics-view-hero" class="row align-items-center g-4 ics-wizard-wrap">
            <!-- Left Column: Audience Hook, Software Track & Catchy CTA -->
            <div class="col-lg-7">
                <div class="ics-audience-switch" role="tablist" aria-label="Select your current status">
                    <button type="button" id="ics-tab-working" class="ics-aud-btn active" onclick="icsApp.setAudience('working')">
                        <i class="fas fa-briefcase me-1"></i> Working in Accounts or Finance
                    </button>
                    <button type="button" id="ics-tab-fresher" class="ics-aud-btn" onclick="icsApp.setAudience('fresher')">
                        <i class="fas fa-user-tie me-1"></i> Fresher / Job Seeker
                    </button>
                    <button type="button" id="ics-tab-student" class="ics-aud-btn" onclick="icsApp.setAudience('student')">
                        <i class="fas fa-user-graduate me-1"></i> College Student
                    </button>
                </div>

                <div>
                    <span id="ics-eyebrow" class="ics-eyebrow">FOR ACCOUNTS &amp; FINANCE PROFESSIONALS · PROMOTION &amp; INCREMENT CHECK</span>
                </div>

                <h1 id="ics-headline" class="ics-title">
                    Are you getting the <span class="ics-underline">promotion</span> you deserve?
                </h1>

                <p id="ics-subhead" class="ics-subhead">
                    Take a free 4-minute employability check across 20 real on-the-job situations. Pinpoint the exact skill gap holding back your salary growth, unlock your Radar Scorecard PDF, and book a free targeted workshop.
                </p>

                <div class="ics-stack-label">{{ $employabilityTests->isNotEmpty() ? 'Select your employability test' : 'Select your accounting software track' }}</div>
                <div class="ics-stack-row" role="radiogroup" aria-label="{{ $employabilityTests->isNotEmpty() ? 'Employability test choice' : 'Accounting software choice' }}">
                    @if($employabilityTests->isNotEmpty())
                        @foreach($testsPayload as $idx => $testItem)
                            <button
                                type="button"
                                class="ics-stack-btn {{ $idx === 0 ? 'active' : '' }}"
                                data-test-slug="{{ $testItem['slug'] }}"
                                onclick="icsApp.selectHeroTest(this.dataset.testSlug)"
                            >
                                {{ $testItem['title'] }}
                            </button>
                        @endforeach
                    @else
                        <button type="button" class="ics-stack-btn active" data-sw="Tally" onclick="icsApp.setSoftware('Tally')">Tally / TallyPrime</button>
                        <button type="button" class="ics-stack-btn" data-sw="Zoho Books" onclick="icsApp.setSoftware('Zoho Books')">Zoho Books</button>
                        <button type="button" class="ics-stack-btn" data-sw="SAP" onclick="icsApp.setSoftware('SAP')">SAP S/4HANA FICO</button>
                    @endif
                </div>

                @if($employabilityTests->isNotEmpty())
                    @php
                        $defaultSets = collect($defaultTest['question_sets'] ?? []);
                    @endphp
                    <div id="ics-hero-sets-wrap" class="ics-hero-sets-wrap {{ $defaultSets->isEmpty() ? 'ics-hidden' : '' }}">
                        <div class="ics-hero-sets-head">
                            <span class="ics-hero-sets-label">Question Sets Included</span>
                            <span id="ics-hero-sets-summary" class="ics-hero-sets-summary">
                                {{ $defaultSets->count() }} {{ \Illuminate\Support\Str::plural('Set', $defaultSets->count()) }} · {{ $defaultTest['questions_count'] }} Qs · {{ $defaultTest['total_time_limit'] }} Mins
                            </span>
                        </div>
                        <div id="ics-hero-sets-row" class="ics-hero-sets-row" role="radiogroup" aria-label="Question Sets">
                            @if($defaultSets->count() > 1)
                                <button type="button" class="ics-hero-set-btn active" data-set-id="all" onclick="icsApp.selectSet('all')">
                                    <span>All {{ $defaultSets->count() }} Sets</span>
                                    <span class="ics-hero-set-meta">({{ $defaultTest['questions_count'] }} Qs)</span>
                                </button>
                            @endif
                            @foreach($defaultSets as $sIdx => $setItem)
                                <button
                                    type="button"
                                    class="ics-hero-set-btn {{ ($defaultSets->count() === 1 && $sIdx === 0) ? 'active' : '' }}"
                                    data-set-id="{{ $setItem['id'] }}"
                                    onclick="icsApp.selectSet({{ $setItem['id'] }})"
                                >
                                    <span>{{ $setItem['title'] }}</span>
                                    <span class="ics-hero-set-meta">({{ $setItem['questions_count'] }} Qs)</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Factual Plan Highlights -->
                <div class="ics-metrics-grid">
                    <div class="ics-metric-tile">
                        <strong id="ics-metric-q">{{ $defaultTest ? ($defaultTest['questions_count'] . ' ' . \Illuminate\Support\Str::plural('Question', $defaultTest['questions_count'])) : '20 Situations' }}</strong>
                        <span id="ics-metric-s">{{ $defaultTest && count($defaultTest['question_sets'] ?? []) ? (count($defaultTest['question_sets']) . ' Question ' . \Illuminate\Support\Str::plural('Set', count($defaultTest['question_sets']))) : 'Real work mirror' }}</span>
                    </div>
                    <div class="ics-metric-tile">
                        <strong>8/10 Standard</strong>
                        <span>ICA readiness bar</span>
                    </div>
                    <div class="ics-metric-tile">
                        <strong>2-Min PDF</strong>
                        <span>Scorecard &amp; diagnosis</span>
                    </div>
                    <div class="ics-metric-tile">
                        <strong>Free Workshop</strong>
                        <span>On your weakest area</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Interactive Scorecard Preview -->
            <div class="col-lg-5">
                <div class="ics-preview-card">
                    <div class="ics-preview-head">
                        <div>
                            <div class="ics-preview-kicker">Interactive Employability Model</div>
                            <div id="ics-preview-sub" class="ics-preview-sub">Working in Accounts or Finance · {{ $defaultTest['title'] ?? 'Tally' }}</div>
                        </div>
                        <div class="text-end">
                            <div style="font-size:12px;color:var(--ics-muted);font-weight:600;">Sample Score</div>
                            <div class="ics-preview-score">
                                <span id="ics-preview-total">25.5</span><span style="font-size:12px;color:var(--ics-muted);font-weight:600;"> / 40</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column align-items-center">
                        <svg viewBox="0 0 360 250" style="width:100%;max-width:340px;height:auto;" role="img" aria-label="4-area employability radar preview">
                            <polygon points="180,108.5 196.5,125 180,141.5 163.5,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                            <polygon points="180,92 213,125 180,158 147,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                            <polygon points="180,75.5 229.5,125 180,174.5 130.5,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                            <polygon points="180,59 246,125 180,191 114,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                            <line x1="180" y1="59" x2="180" y2="191" stroke="#dce4f0" stroke-width="1" />
                            <line x1="114" y1="125" x2="246" y2="125" stroke="#dce4f0" stroke-width="1" />
                            <polygon points="180,72.2 232.8,125 180,177.8 127.2,125" fill="none" stroke="#0f8a5f" stroke-width="1.6" stroke-dasharray="4 3" />
                            <polygon id="ics-hero-poly" class="ics-radar-poly" points="180,72.2 216.3,125 180,154.7 133.8,125" fill="rgba(15, 41, 82, 0.22)" stroke="#0f2952" stroke-width="2.5" />

                            <text x="180" y="34" text-anchor="middle" fill="#13223b" font-size="12" font-weight="700">Software</text>
                            <text id="ics-lbl-sw" x="180" y="49" text-anchor="middle" fill="#0f2952" font-size="12" font-weight="700">8.0 / 10</text>
                            <text x="256" y="121" text-anchor="start" fill="#13223b" font-size="12" font-weight="700">Analytics</text>
                            <text id="ics-lbl-da" x="256" y="137" text-anchor="start" fill="#0f2952" font-size="12" font-weight="700">5.5 / 10</text>
                            <text x="180" y="212" text-anchor="middle" fill="#13223b" font-size="12" font-weight="700">Compliance</text>
                            <text id="ics-lbl-co" x="180" y="228" text-anchor="middle" fill="#c41e3a" font-size="12" font-weight="700">4.5 / 10 ★</text>
                            <text x="104" y="121" text-anchor="end" fill="#13223b" font-size="12" font-weight="700">Communication</text>
                            <text id="ics-lbl-cm" x="104" y="137" text-anchor="end" fill="#0f2952" font-size="12" font-weight="700">7.5 / 10</text>
                        </svg>

                        <div class="d-flex gap-3" style="font-size:12px;color:var(--ics-muted);">
                            <span class="d-inline-flex align-items-center gap-1">
                                <span style="width:12px;height:2px;background:#0f2952;display:inline-block;"></span> Sample Profile
                            </span>
                            <span class="d-inline-flex align-items-center gap-1">
                                <span style="width:12px;height:2px;border-bottom:2px dashed #0f8a5f;display:inline-block;"></span> ICA Standard (8/10)
                            </span>
                        </div>
                    </div>

                    <div class="ics-diag-box">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <span id="ics-rec-badge" style="font-size:12px;font-weight:800;color:#9a3412;">★ Lowest Area: Compliance (4.5/10)</span>
                            <span id="ics-track-tag" style="font-size:12px;font-weight:700;background:#fff;border:1px solid #f3d085;padding:2px 8px;border-radius:6px;">5-Day Free Track</span>
                        </div>
                        <p id="ics-diag-note" style="font-size:12px;">
                            Recommended: Join the 5-day Compliance workshop (opens with a 15-min practical check on Day 1 to uncover real filing gaps).
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wizard View 2: Same-Banner Wizard Flow (No step labels, swaps smoothly in-place) -->
        <div id="ics-view-wizard" class="ics-wizard-wrap ics-hidden">
            <div class="ics-flow-card">
                <div class="ics-flow-head ics-no-print">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" onclick="icsApp.exitWizard()" style="background:rgba(255,255,255,0.14);border:1px solid rgba(255,255,255,0.28);color:#fff;padding:5px 11px;border-radius:7px;font-size:12px;font-weight:700;cursor:pointer;">
                            ← Back
                        </button>
                        <strong id="ics-flow-title" style="font-size:15px;">ICA Career Score Assessment</strong>
                    </div>
                    <span id="ics-flow-track-badge" style="background:rgba(255,255,255,0.14);padding:4px 11px;border-radius:999px;font-size:12px;font-weight:600;">Working in Accounts or Finance · {{ $defaultTest['title'] ?? 'Tally' }}</span>
                </div>

                <!-- Smooth hairline progress bar (no step numbers) -->
                <div class="ics-wiz-progress-track ics-no-print">
                    <div id="ics-wiz-progress" class="ics-wiz-progress-fill"></div>
                </div>

                <div class="ics-flow-body">
            <!-- DEFAULT LEAD FORM -> SUBMITS DIRECTLY TO EMPLOYABILITY TEST MODEL -->
            <div id="ics-panel-self">
                <form id="ics-step-lead" action="{{ $defaultTest['start_url'] ?? '#' }}" method="POST" onsubmit="return icsApp.handleLeadSubmit(event)">
                    @csrf
                    <input type="hidden" name="adpage_slug" value="{{ isset($contentMain) ? ($contentMain->slug ?? '') : '' }}">
                    <div id="ics-selected-sets-inputs">
                        @if($defaultTest && !empty($defaultTest['question_sets']))
                            @foreach($defaultTest['question_sets'] as $setItem)
                                <input type="hidden" name="question_set_ids[]" value="{{ $setItem['id'] }}">
                            @endforeach
                        @endif
                    </div>
                    <div class="mb-3">
                        <span class="ics-group-label">Current Status</span>
                        <div class="ics-box-grid-3" role="radiogroup" aria-label="Current Status">
                            <label class="ics-radio-box active" data-role-box="working">
                                <input type="radio" name="current_status" value="working" checked onchange="icsApp.setLeadRole('working')">
                                <span class="ics-radio-dot" aria-hidden="true"></span>
                                <span class="ics-radio-content">
                                    <strong class="ics-radio-title">Working in Accounts or Finance</strong>
                                    <span class="ics-radio-meta">Promotion &amp; increment check</span>
                                </span>
                            </label>
                            <label class="ics-radio-box" data-role-box="fresher">
                                <input type="radio" name="current_status" value="fresher" onchange="icsApp.setLeadRole('fresher')">
                                <span class="ics-radio-dot" aria-hidden="true"></span>
                                <span class="ics-radio-content">
                                    <strong class="ics-radio-title">Fresher / Job Seeker</strong>
                                    <span class="ics-radio-meta">Interview &amp; job-readiness check</span>
                                </span>
                            </label>
                            <label class="ics-radio-box" data-role-box="student">
                                <input type="radio" name="current_status" value="student" onchange="icsApp.setLeadRole('student')">
                                <span class="ics-radio-dot" aria-hidden="true"></span>
                                <span class="ics-radio-content">
                                    <strong class="ics-radio-title">College Student</strong>
                                    <span class="ics-radio-meta">Campus &amp; first-job readiness</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    @if($employabilityTests->isNotEmpty())
                        <div class="mb-3">
                            <span class="ics-group-label">Select Employability Test</span>
                            <div id="ics-test-radio-grid" class="ics-test-radio-grid {{ $testsPayload->count() === 1 ? 'ics-test-radio-grid--single' : ($testsPayload->count() === 2 ? 'ics-test-radio-grid--two' : '') }}" role="radiogroup" aria-label="Select Employability Test">
                                @foreach($testsPayload as $idx => $testItem)
                                    <label class="ics-radio-card {{ $idx === 0 ? 'active' : '' }}" data-test-slug="{{ $testItem['slug'] }}">
                                        <input
                                            type="radio"
                                            name="ics_selected_test"
                                            value="{{ $testItem['slug'] }}"
                                            {{ $idx === 0 ? 'checked' : '' }}
                                            onchange="icsApp.onSelectLiveTest(this.value)"
                                        >
                                        <span class="ics-radio-dot" aria-hidden="true"></span>
                                        <span class="ics-radio-content">
                                            <strong class="ics-radio-title">{{ $testItem['title'] }}</strong>
                                            <span class="ics-radio-meta">{{ $testItem['total_time_limit'] }} Mins · {{ $testItem['questions_count'] }} Qs · {{ $testItem['total_marks'] }} Marks{{ !empty($testItem['question_sets']) ? ' · ' . count($testItem['question_sets']) . ' ' . \Illuminate\Support\Str::plural('Set', count($testItem['question_sets'])) : '' }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="ics-test-summary-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                <strong id="ics-live-title" style="font-size:14px;color:var(--ics-navy);">{{ $defaultTest['title'] }}</strong>
                                <span id="ics-live-meta" style="font-size:12px;font-weight:700;color:var(--ics-crimson);">
                                    {{ $defaultTest['total_marks'] }} Marks · {{ $defaultTest['total_time_limit'] }} Mins · {{ $defaultTest['questions_count'] }} Questions
                                </span>
                            </div>
                            <p id="ics-live-desc" style="font-size:12px;margin:0;">{{ $defaultTest['description'] ?: 'Assess your practical job-readiness and receive an instant performance score.' }}</p>

                            @php
                                $wizardDefaultSets = collect($defaultTest['question_sets'] ?? []);
                            @endphp
                            <div id="ics-live-sets-wrap" class="ics-wiz-sets-wrap {{ $wizardDefaultSets->isEmpty() ? 'ics-hidden' : '' }}">
                                <div class="ics-wiz-sets-head">
                                    <span>Question Sets in this Assessment</span>
                                    <span id="ics-live-sets-count" style="color:var(--ics-muted);font-weight:600;">
                                        {{ $wizardDefaultSets->count() }} {{ \Illuminate\Support\Str::plural('Set', $wizardDefaultSets->count()) }}
                                    </span>
                                </div>
                                <div id="ics-wizard-sets-row" class="ics-wiz-sets-row" role="radiogroup" aria-label="Select Question Set">
                                    @if($wizardDefaultSets->count() > 1)
                                        <button type="button" class="ics-wiz-set-btn active" data-set-id="all" onclick="icsApp.selectSet('all')">
                                            All {{ $wizardDefaultSets->count() }} Sets ({{ $defaultTest['questions_count'] }} Qs)
                                        </button>
                                    @endif
                                    @foreach($wizardDefaultSets as $sIdx => $setItem)
                                        <button
                                            type="button"
                                            class="ics-wiz-set-btn {{ ($wizardDefaultSets->count() === 1 && $sIdx === 0) ? 'active' : '' }}"
                                            data-set-id="{{ $setItem['id'] }}"
                                            onclick="icsApp.selectSet({{ $setItem['id'] }})"
                                        >
                                            {{ $setItem['title'] }} ({{ $setItem['questions_count'] }} Qs)
                                        </button>
                                    @endforeach
                                </div>
                                <p id="ics-live-set-desc" class="ics-wiz-set-desc {{ $wizardDefaultSets->count() === 1 && !empty($wizardDefaultSets->first()['description']) ? '' : 'ics-hidden' }}">
                                    {{ $wizardDefaultSets->count() === 1 ? ($wizardDefaultSets->first()['description'] ?? '') : '' }}
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="mb-3">
                            <span class="ics-group-label">Primary Software</span>
                            <div class="ics-box-grid-3" role="radiogroup" aria-label="Primary Software">
                                <label class="ics-radio-box active" data-sw-box="Tally">
                                    <input type="radio" name="ics_lead_software" value="Tally" checked onchange="icsApp.setLeadSoftware('Tally')">
                                    <span class="ics-radio-dot" aria-hidden="true"></span>
                                    <span class="ics-radio-content">
                                        <strong class="ics-radio-title">Tally / TallyPrime</strong>
                                        <span class="ics-radio-meta">Entries, BRS &amp; GST</span>
                                    </span>
                                </label>
                                <label class="ics-radio-box" data-sw-box="Zoho Books">
                                    <input type="radio" name="ics_lead_software" value="Zoho Books" onchange="icsApp.setLeadSoftware('Zoho Books')">
                                    <span class="ics-radio-dot" aria-hidden="true"></span>
                                    <span class="ics-radio-content">
                                        <strong class="ics-radio-title">Zoho Books</strong>
                                        <span class="ics-radio-meta">Cloud accounting &amp; GST</span>
                                    </span>
                                </label>
                                <label class="ics-radio-box" data-sw-box="SAP">
                                    <input type="radio" name="ics_lead_software" value="SAP" onchange="icsApp.setLeadSoftware('SAP')">
                                    <span class="ics-radio-dot" aria-hidden="true"></span>
                                    <span class="ics-radio-content">
                                        <strong class="ics-radio-title">SAP S/4HANA FICO</strong>
                                        <span class="ics-radio-meta">Enterprise FI &amp; CO</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                    @endif

                    <div class="ics-field mb-3">
                        <label for="ics-f-name">Full Name *</label>
                        <input id="ics-f-name" name="candidate_name" type="text" value="{{ old('candidate_name', auth()->check() ? auth()->user()->name : '') }}" required placeholder="e.g. Rohan Sharma">
                    </div>

                    <div id="ics-working-fields" class="ics-form-grid">
                        <div class="ics-range-card">
                            <div class="ics-range-head">
                                <label for="ics-r-salary" style="font-size:12px;font-weight:700;color:var(--ics-navy);margin:0;">Current Monthly Salary</label>
                                <span id="ics-val-salary" class="ics-range-val">₹20,000–35,000</span>
                            </div>
                            <input id="ics-r-salary" class="ics-range-input" type="range" min="0" max="3" step="1" value="1" oninput="icsApp.updateRange('salary', this.value)">
                            <div class="ics-range-ticks" data-ticks-for="salary">
                                <button type="button" class="ics-range-tick" data-idx="0" onclick="icsApp.updateRange('salary', 0)">Below ₹20k</button>
                                <button type="button" class="ics-range-tick active" data-idx="1" onclick="icsApp.updateRange('salary', 1)">₹20k–35k</button>
                                <button type="button" class="ics-range-tick" data-idx="2" onclick="icsApp.updateRange('salary', 2)">₹35k–50k</button>
                                <button type="button" class="ics-range-tick" data-idx="3" onclick="icsApp.updateRange('salary', 3)">Above ₹50k</button>
                            </div>
                        </div>

                        <div class="ics-range-card">
                            <div class="ics-range-head">
                                <label for="ics-r-increment" style="font-size:12px;font-weight:700;color:var(--ics-navy);margin:0;">Avg Yearly Increment (3 Yrs)</label>
                                <span id="ics-val-increment" class="ics-range-val">0–10%</span>
                            </div>
                            <input id="ics-r-increment" class="ics-range-input" type="range" min="0" max="3" step="1" value="0" oninput="icsApp.updateRange('increment', this.value)">
                            <div class="ics-range-ticks" data-ticks-for="increment">
                                <button type="button" class="ics-range-tick active" data-idx="0" onclick="icsApp.updateRange('increment', 0)">0–10%</button>
                                <button type="button" class="ics-range-tick" data-idx="1" onclick="icsApp.updateRange('increment', 1)">10–20%</button>
                                <button type="button" class="ics-range-tick" data-idx="2" onclick="icsApp.updateRange('increment', 2)">20–30%</button>
                                <button type="button" class="ics-range-tick" data-idx="3" onclick="icsApp.updateRange('increment', 3)">Above 30%</button>
                            </div>
                        </div>
                    </div>

                    <div id="ics-fresher-fields" class="ics-hidden mb-3">
                        <div class="ics-range-card">
                            <div class="ics-range-head">
                                <label for="ics-r-interviews" style="font-size:12px;font-weight:700;color:var(--ics-navy);margin:0;">Job Interviews Attended</label>
                                <span id="ics-val-interviews" class="ics-range-val">None</span>
                            </div>
                            <input id="ics-r-interviews" class="ics-range-input" type="range" min="0" max="3" step="1" value="0" oninput="icsApp.updateRange('interviews', this.value)">
                            <div class="ics-range-ticks" data-ticks-for="interviews">
                                <button type="button" class="ics-range-tick active" data-idx="0" onclick="icsApp.updateRange('interviews', 0)">None</button>
                                <button type="button" class="ics-range-tick" data-idx="1" onclick="icsApp.updateRange('interviews', 1)">1–2</button>
                                <button type="button" class="ics-range-tick" data-idx="2" onclick="icsApp.updateRange('interviews', 2)">3–5</button>
                                <button type="button" class="ics-range-tick" data-idx="3" onclick="icsApp.updateRange('interviews', 3)">More than 5</button>
                            </div>
                        </div>
                    </div>

                    <label class="ics-consent-box">
                        <input id="ics-f-consent" type="checkbox" required checked style="margin-top:3px;">
                        <span>I consent to ICA Edu Skills generating my Career Score PDF and contacting me via call or WhatsApp with my diagnostic report and free workshop details (DPDP Act compliant).</span>
                    </label>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        @if($defaultTest)
                            <a id="ics-live-instructions-link" href="{{ $defaultTest['instructions_url'] }}" style="font-size:12px;font-weight:700;color:var(--ics-navy);text-decoration:underline;">
                                View Full Test Instructions →
                            </a>
                        @else
                            <button type="button" onclick="icsApp.demoFill(true)" style="background:#fff;border:1px solid var(--ics-border);color:var(--ics-navy);padding:8px 13px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;">
                                Quick Demo Fill →
                            </button>
                        @endif
                        <button type="submit" style="background:var(--ics-crimson);color:#fff;border:none;padding:12px 22px;border-radius:10px;font-size:14px;font-weight:800;cursor:pointer;">
                            {{ $employabilityTests->isNotEmpty() ? 'Start Employability Test →' : 'Begin 20-Situation Check →' }}
                        </button>
                    </div>
                </form>

                <!-- Questions View (No Step Labels) -->
                <div id="ics-step-questions" class="ics-hidden">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h4 id="ics-area-title" style="font-size:17px;font-weight:800;color:var(--ics-navy);margin:0;">Accounting Software</h4>
                            <div style="font-size:12px;color:var(--ics-muted);">Rate how confidently you can handle each real-world task</div>
                        </div>
                        <button type="button" onclick="icsApp.quickRateArea()" style="font-size:12px;font-weight:700;padding:6px 10px;border-radius:7px;border:1px solid var(--ics-border);background:#fff;cursor:pointer;">
                            Quick-Rate
                        </button>
                    </div>

                    <div id="ics-questions-list"></div>

                    <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
                        <button type="button" onclick="icsApp.prevArea()" style="padding:8px 14px;border-radius:8px;border:1px solid var(--ics-border);background:#fff;font-size:12px;font-weight:700;cursor:pointer;">← Back</button>
                        <span id="ics-area-error" class="ics-hidden" style="font-size:12px;font-weight:700;color:var(--ics-crimson);">Please rate all 5 situations.</span>
                        <button id="ics-next-btn" type="button" onclick="icsApp.nextArea()" style="padding:10px 18px;border-radius:10px;border:none;background:var(--ics-navy);color:#fff;font-size:13px;font-weight:800;cursor:pointer;">Continue →</button>
                    </div>
                </div>

                <!-- Step 3: Scorecard & Workshop -->
                <div id="ics-step-scorecard" class="ics-hidden">
                    <div class="d-flex justify-content-between align-items-center gap-2 p-3 rounded-3 mb-3" style="background:var(--ics-surface);border:1px solid var(--ics-border);">
                        <div>
                            <div id="ics-sc-meta" style="font-size:12px;color:var(--ics-muted);">Candidate</div>
                            <h4 style="font-size:17px;font-weight:900;color:var(--ics-navy);margin:0;">Your ICA Career Score</h4>
                        </div>
                        <div class="text-end">
                            <div style="font-size:24px;font-weight:900;color:var(--ics-crimson);"><span id="ics-sc-total">0</span><span style="font-size:12px;color:var(--ics-muted);"> / 40</span></div>
                            <div id="ics-sc-bench" style="font-size:12px;font-weight:700;"></div>
                        </div>
                    </div>

                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <div class="p-2 rounded-3 d-flex justify-content-center" style="background:var(--ics-surface);border:1px solid var(--ics-border);">
                                <svg viewBox="0 0 360 250" style="width:100%;max-width:300px;height:auto;">
                                    <polygon points="180,108.5 196.5,125 180,141.5 163.5,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                                    <polygon points="180,92 213,125 180,158 147,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                                    <polygon points="180,75.5 229.5,125 180,174.5 130.5,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                                    <polygon points="180,59 246,125 180,191 114,125" fill="none" stroke="#dce4f0" stroke-width="1" />
                                    <line x1="180" y1="59" x2="180" y2="191" stroke="#dce4f0" stroke-width="1" />
                                    <line x1="114" y1="125" x2="246" y2="125" stroke="#dce4f0" stroke-width="1" />
                                    <polygon points="180,72.2 232.8,125 180,177.8 127.2,125" fill="none" stroke="#0f8a5f" stroke-width="1.5" stroke-dasharray="4 3" />
                                    <polygon id="ics-sc-poly" class="ics-radar-poly" points="180,125 180,125 180,125 180,125" fill="rgba(15,41,82,0.22)" stroke="#0f2952" stroke-width="2.5" />
                                    <text x="180" y="34" text-anchor="middle" fill="#13223b" font-size="12" font-weight="700">Software</text>
                                    <text id="ics-sc-lbl-0" x="180" y="49" text-anchor="middle" fill="#0f2952" font-size="12" font-weight="700">0/10</text>
                                    <text x="256" y="121" text-anchor="start" fill="#13223b" font-size="12" font-weight="700">Analytics</text>
                                    <text id="ics-sc-lbl-1" x="256" y="137" text-anchor="start" fill="#0f2952" font-size="12" font-weight="700">0/10</text>
                                    <text x="180" y="212" text-anchor="middle" fill="#13223b" font-size="12" font-weight="700">Compliance</text>
                                    <text id="ics-sc-lbl-2" x="180" y="228" text-anchor="middle" fill="#0f2952" font-size="12" font-weight="700">0/10</text>
                                    <text x="104" y="121" text-anchor="end" fill="#13223b" font-size="12" font-weight="700">Communication</text>
                                    <text id="ics-sc-lbl-3" x="104" y="137" text-anchor="end" fill="#0f2952" font-size="12" font-weight="700">0/10</text>
                                </svg>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="ics-test-summary-card mb-2">
                                <div style="font-size:11px;font-weight:800;color:var(--ics-navy);text-transform:uppercase;">Recommended Free Workshop</div>
                                <div id="ics-sc-rec-title" style="font-size:14px;font-weight:800;margin:2px 0;"></div>
                                <div id="ics-sc-rec-reason" style="font-size:12px;color:var(--ics-muted);"></div>
                            </div>
                            <div class="ics-diag-box" style="margin:0;">
                                <p style="font-size:12px;"><strong>Day-1 Practical Check:</strong> Self-ratings often run high. Every workshop opens Day 1 with a <strong>15-minute hands-on check</strong> on these exact tasks.</p>
                            </div>
                        </div>
                    </div>

                    <div id="ics-sc-paragraphs" class="ics-para-grid"></div>

                    <div class="ics-no-print p-3 rounded-3" style="background:var(--ics-surface);border:1px solid var(--ics-border);">
                        <div style="font-size:12px;font-weight:800;color:var(--ics-navy);margin-bottom:8px;">RECOMMENDED ACTION: BOOK WORKSHOP OR TAKE PROCTORED TEST</div>
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" onclick="window.print()" style="padding:9px 14px;border-radius:9px;border:1px solid var(--ics-border);background:#fff;font-size:12px;font-weight:700;cursor:pointer;">
                                    Download / Print PDF
                                </button>
                            </div>
                            <a id="ics-wa-link" href="https://wa.me/918450006000" target="_blank" rel="noopener noreferrer" style="background:var(--ics-success);color:#fff;padding:10px 16px;border-radius:9px;font-size:13px;font-weight:800;text-decoration:none;">
                                Book on WhatsApp (84 5000 6000) →
                            </a>
                        </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sticky Bottom Screen CTA Bar (Connected to Employability Test Wizard) -->
<div id="ics-sticky-cta" class="ics-sticky-bar ics-no-print" role="region" aria-label="Start Employability Check">
    <div class="container">
        <div class="ics-sticky-inner">
            <div class="ics-sticky-info">
                <span class="ics-sticky-badge"><span class="ics-pulse"></span> Ready</span>
                <div style="min-width:0;">
                    <div id="ics-sticky-track" class="ics-sticky-track">
                        Working in Accounts or Finance · {{ $defaultTest['title'] ?? 'Tally' }}
                    </div>
                    <div class="ics-sticky-sub">20 Situations · Instant Radar Scorecard &amp; Diagnosis PDF</div>
                </div>
            </div>
            <div class="ics-sticky-actions">
                @if(!$defaultTest)
                    <button type="button" class="ics-cta-secondary" onclick="icsApp.enterWizard('quick-preview')">
                        <i class="fas fa-play-circle"></i>
                        <span>Try Sample Situations</span>
                    </button>
                @endif
                <button type="button" class="ics-cta-primary" onclick="icsApp.enterWizard('lead')">
                    <span id="ics-cta-text">Reveal My Employability Score</span>
                    <span class="ics-cta-pill">FREE · 4 MIN</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
(function () {
    const LIVE_TESTS = @json($testsPayload);

    const state = {
        audience: 'working',
        software: 'Tally',
        leadRole: 'working',
        leadSoftware: 'Tally',
        selectedTestSlug: LIVE_TESTS.length ? LIVE_TESTS[0].slug : '',
        selectedTestTitle: LIVE_TESTS.length ? LIVE_TESTS[0].title : '',
        selectedSetId: 'all',
        selectedSetTitle: '',
        salaryIdx: 1,
        incrementIdx: 0,
        interviewsIdx: 0,
        currentAreaIdx: 0,
        answers: Array.from({ length: 4 }, () => Array(5).fill(null))
    };

    const RANGE_CONFIG = {
        salary: {
            inputId: 'ics-r-salary',
            valId: 'ics-val-salary',
            labels: ['Below ₹20,000', '₹20,000–35,000', '₹35,000–50,000', 'Above ₹50,000'],
            values: ['below20', '20to35', '35to50', 'above50']
        },
        increment: {
            inputId: 'ics-r-increment',
            valId: 'ics-val-increment',
            labels: ['0–10%', '10–20%', '20–30%', 'Above 30%'],
            values: ['0to10', '10to20', '20to30', 'above30']
        },
        interviews: {
            inputId: 'ics-r-interviews',
            valId: 'ics-val-interviews',
            labels: ['None', '1–2 interviews', '3–5 interviews', 'More than 5 interviews'],
            values: ['none', '1to2', '3to5', 'more5']
        }
    };

    const AUDIENCE_META = {
        working: {
            label: 'Working in Accounts or Finance',
            qKey: 'working',
            isWorking: true,
            eyebrow: 'FOR ACCOUNTS & FINANCE PROFESSIONALS · PROMOTION & INCREMENT CHECK',
            headline: 'Are you getting the <span class="ics-underline">promotion</span> you deserve?',
            subhead: 'Take a free 4-minute employability check across 20 real on-the-job situations. Pinpoint the exact skill gap holding back your salary growth, unlock your Radar Scorecard PDF, and book a free targeted workshop.',
            cta: 'Reveal My Promotion Score'
        },
        fresher: {
            label: 'Fresher / Job Seeker',
            qKey: 'fresher',
            isWorking: false,
            eyebrow: 'FOR FRESHERS & JOB SEEKERS · INTERVIEW & JOB-READINESS CHECK',
            headline: 'Are you truly <span class="ics-underline">job-ready</span> for your next interview?',
            subhead: 'Test yourself on 20 real job-test and interview situations before employers test you. See your 4-area Radar Scorecard vs. the 8/10 ICA benchmark and unlock a free targeted workshop.',
            cta: 'Check My Job-Readiness Score'
        },
        student: {
            label: 'College Student',
            qKey: 'fresher',
            isWorking: false,
            eyebrow: 'FOR COLLEGE STUDENTS · CAMPUS & FIRST-JOB READINESS CHECK',
            headline: 'Are you truly <span class="ics-underline">job-ready</span> before placements begin?',
            subhead: 'Test yourself on 20 practical accounting, Excel, GST, and interview situations employers expect on Day 1. See your 4-area Radar Scorecard vs. the 8/10 ICA benchmark.',
            cta: 'Check My Placement Readiness'
        }
    };

    const AREAS = [
        { key: 'sw', label: 'Accounting Software', trackName: 'Software Mastery Track' },
        { key: 'da', label: 'Data Analytics (Excel & Power BI)', trackName: 'Excel & Power BI Track' },
        { key: 'co', label: 'Compliance (GST, TDS & Tax)', trackName: 'GST & TDS Compliance Track' },
        { key: 'cm', label: 'Communication', trackName: 'Business & Interview Comm Track' }
    ];

    const SAMPLE_PREVIEW = {
        scores: [8.0, 5.5, 4.5, 7.5],
        note: 'Recommended: Join the 5-day Compliance workshop (opens with a 15-min practical check on Day 1 to uncover real filing gaps).'
    };

    const QUESTIONS = {
        working: [
            [
                'Configuring GST-compliant ledger groups, HSN/SAC codes, and cost centres in {SW} from scratch.',
                'Recording multi-rate purchase/sales vouchers with Reverse Charge (RCM), TDS, and credit notes in {SW}.',
                'Performing monthly Bank Reconciliation (BRS) and clearing unpresented entries accurately in {SW}.',
                'Reconciling vendor balances, ageing payables/receivables, and clearing suspense entries before month-end close.',
                'Generating and verifying Trial Balance, P&L, Balance Sheet, and GST summaries directly in {SW}.'
            ],
            [
                'Using XLOOKUP/INDEX-MATCH and SUMIFS to reconcile 10,000+ rows of GSTR-2B vs. purchase registers.',
                'Building dynamic Pivot Tables with slicers to summarize branch-wise expenses and ageing buckets.',
                'Cleaning messy ERP exports automatically using Power Query (unpivoting, merging, deduplicating).',
                'Preparing Budget vs. Actual variance reports and automated MIS summaries for leadership.',
                'Connecting accounting tables in Power BI using DAX measures (YTD, MoM growth) for visual dashboards.'
            ],
            [
                'Reconciling GSTR-2B with books, flagging ineligible ITC (Sec 17(5)), and resolving vendor mismatches.',
                'Preparing and cross-checking monthly GSTR-1 and GSTR-3B summaries before filing without late fees.',
                'Identifying correct TDS sections (194C, 194J, 194I, 194H), thresholds, and deposit due dates.',
                'Preparing quarterly TDS return data (24Q/26Q) and reconciling Form 26AS / AIS with books.',
                'Computing basic taxable income adjustments, IT Act vs. Companies Act depreciation, and advance tax.'
            ],
            [
                'Writing crisp, structured emails to vendors, auditors, or managers explaining discrepancies and next steps.',
                'Presenting monthly MIS numbers, cash-flow risks, and GST variances clearly to non-finance stakeholders.',
                'Quantifying your skill value and process impact convincingly during annual appraisal discussions.',
                'Coordinating across procurement, sales, and statutory teams to close monthly books on schedule.',
                'Handling tough statutory auditor or management queries calmly with clean supporting schedules.'
            ]
        ],
        fresher: [
            [
                'Creating a company profile, chart of accounts, and opening balances cleanly in {SW} during a timed job test.',
                'Passing day-to-day journal, payment, receipt, contra, and GST invoice entries accurately in {SW}.',
                'Matching bank statement entries against book records and explaining BRS differences in {SW}.',
                'Explaining debit/credit notes, TDS deduction entries, and outstanding ageing reports in an interview.',
                'Exporting clean ledger statements, Trial Balance, and financial statements from {SW} under a deadline.'
            ],
            [
                'Writing error-free XLOOKUP/VLOOKUP, SUMIFS, COUNTIFS, and nested IF formulas in a hiring test.',
                'Building an accurate Pivot Table summary from raw sales or expense sheets within 5 minutes.',
                'Standardizing messy dates, text strings, and duplicate vendor names before analysis.',
                'Spotting mismatches across two ledger tables using conditional formatting and lookup formulas.',
                'Explaining how Excel MIS reports and a basic Power BI dashboard aid management decisions.'
            ],
            [
                'Differentiating CGST, SGST, IGST and explaining Input Tax Credit (ITC) eligibility in an interview.',
                'Explaining the filing purpose and due dates of GSTR-1, GSTR-3B, and GSTR-2B clearly to recruiters.',
                'Identifying applicable TDS sections and deduction rates for contractor, rent, and professional bills.',
                'Explaining how Form 26AS, AIS, and Form 16 / 16A work during compliance checks.',
                'Answering questions on heads of income, Chapter VI-A deductions, and advance tax rules confidently.'
            ],
            [
                'Delivering a clear, confident 60-second self-introduction tailored to an accounts/finance role.',
                'Explaining practical accounting concepts (accruals, BRS, ITC) simply during technical interviews.',
                'Contributing structured points during a Group Discussion (GD) with clarity and poise.',
                'Writing professional job application emails and workplace updates with zero tone errors.',
                'Answering "Why should we hire you?" and salary expectation questions convincingly.'
            ]
        ]
    };

    const RATINGS = [
        { label: 'Easily, on my own', marks: 2 },
        { label: 'With some help', marks: 1 },
        { label: 'Not able yet', marks: 0.5 },
        { label: 'Learn from scratch', marks: 0 }
    ];

    function adjustHeaderClearance() {
        const header = document.querySelector('.custom-header-style');
        const hero = document.getElementById('ics-step1-banner');
        if (header && hero) {
            const h = header.offsetHeight;
            if (h > 40) hero.style.paddingTop = (h + 26) + 'px';
        }
    }

    function scoresToPoints(scores) {
        const cx = 180, cy = 125, R = 66;
        const dirs = [[0, -1], [1, 0], [0, 1], [-1, 0]];
        return scores.map((s, i) => {
            const r = (Math.max(0, Math.min(10, s)) / 10) * R;
            return `${(cx + dirs[i][0] * r).toFixed(1)},${(cy + dirs[i][1] * r).toFixed(1)}`;
        }).join(' ');
    }

    function escapeHtml(str) {
        return String(str == null ? '' : str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function getSelectedLiveTest() {
        if (!LIVE_TESTS.length) return null;
        return LIVE_TESTS.find(t => t.slug === state.selectedTestSlug) || LIVE_TESTS[0];
    }

    function getActiveSetsForTest(testObj) {
        const sets = (testObj && Array.isArray(testObj.question_sets)) ? testObj.question_sets : [];
        if (!sets.length) return [];
        if (state.selectedSetId !== 'all') {
            const match = sets.find(s => String(s.id) === String(state.selectedSetId));
            if (match) return [match];
        }
        return sets;
    }

    function getActiveTrackText() {
        const base = LIVE_TESTS.length ? (state.selectedTestTitle || state.software) : state.software;
        if (!LIVE_TESTS.length) return state.leadSoftware || state.software;
        if (state.selectedSetTitle) return `${base} · ${state.selectedSetTitle}`;
        return base;
    }

    function updateFlowTrackBadge() {
        const flowBadge = document.getElementById('ics-flow-track-badge');
        if (!flowBadge) return;
        const roleLabel = (AUDIENCE_META[state.leadRole] || AUDIENCE_META.working).label;
        flowBadge.textContent = `${roleLabel} · ${getActiveTrackText()}`;
    }

    function renderQuestionSetControls(testObj) {
        const sets = (testObj && Array.isArray(testObj.question_sets)) ? testObj.question_sets : [];
        const heroWrap = document.getElementById('ics-hero-sets-wrap');
        const heroRow = document.getElementById('ics-hero-sets-row');
        const wizWrap = document.getElementById('ics-live-sets-wrap');
        const wizRow = document.getElementById('ics-wizard-sets-row');
        const wizCount = document.getElementById('ics-live-sets-count');

        const hasSets = sets.length > 0;
        if (heroWrap) heroWrap.classList.toggle('ics-hidden', !hasSets);
        if (wizWrap) wizWrap.classList.toggle('ics-hidden', !hasSets);

        if (!hasSets) return;

        const totalQs = sets.reduce((sum, s) => sum + (parseInt(s.questions_count, 10) || 0), 0);
        const setCountLabel = `${sets.length} ${sets.length === 1 ? 'Set' : 'Sets'}`;
        if (wizCount) wizCount.textContent = setCountLabel;

        const buildChips = (btnClass, extraMetaSpan) => {
            let html = '';
            if (sets.length > 1) {
                html += `<button type="button" class="${btnClass}" data-set-id="all" onclick="icsApp.selectSet('all')">`;
                html += extraMetaSpan
                    ? `<span>All ${sets.length} Sets</span><span class="ics-hero-set-meta">(${totalQs} Qs)</span>`
                    : `All ${sets.length} Sets (${totalQs} Qs)`;
                html += `</button>`;
            }
            sets.forEach(s => {
                html += `<button type="button" class="${btnClass}" data-set-id="${s.id}" onclick="icsApp.selectSet(${s.id})">`;
                html += extraMetaSpan
                    ? `<span>${escapeHtml(s.title)}</span><span class="ics-hero-set-meta">(${s.questions_count} Qs)</span>`
                    : `${escapeHtml(s.title)} (${s.questions_count} Qs)`;
                html += `</button>`;
            });
            return html;
        };

        if (heroRow) heroRow.innerHTML = buildChips('ics-hero-set-btn', true);
        if (wizRow) wizRow.innerHTML = buildChips('ics-wiz-set-btn', false);
    }

    function applySetSelection(setId, testObj) {
        const test = testObj || getSelectedLiveTest();
        if (!test) return;

        const sets = Array.isArray(test.question_sets) ? test.question_sets : [];
        if (sets.length === 1) {
            state.selectedSetId = sets[0].id;
            state.selectedSetTitle = sets[0].title;
        } else if (setId !== 'all' && sets.some(s => String(s.id) === String(setId))) {
            const match = sets.find(s => String(s.id) === String(setId));
            state.selectedSetId = match.id;
            state.selectedSetTitle = match.title;
        } else {
            state.selectedSetId = 'all';
            state.selectedSetTitle = '';
        }

        const activeKey = String(state.selectedSetId);
        document.querySelectorAll('.ics-hero-set-btn, .ics-wiz-set-btn').forEach(btn => {
            btn.classList.toggle('active', String(btn.dataset.setId) === activeKey);
        });

        const activeSets = getActiveSetsForTest(test);
        const effQs = activeSets.length
            ? activeSets.reduce((sum, s) => sum + (parseInt(s.questions_count, 10) || 0), 0)
            : (parseInt(test.questions_count, 10) || 0);
        const effMarksRaw = activeSets.length
            ? activeSets.reduce((sum, s) => sum + (parseFloat(s.marks) || 0), 0)
            : (parseFloat(test.total_marks) || 0);
        const effMarks = effMarksRaw > 0 ? effMarksRaw : test.total_marks;
        const sumSetMins = activeSets.reduce((sum, s) => sum + (parseInt(s.set_time_limit, 10) || 0), 0);
        const effMins = (activeSets.length && sumSetMins > 0) ? sumSetMins : test.total_time_limit;

        const metaEl = document.getElementById('ics-live-meta');
        if (metaEl) metaEl.textContent = `${effMarks} Marks · ${effMins} Mins · ${effQs} Questions`;

        const heroSummary = document.getElementById('ics-hero-sets-summary');
        if (heroSummary && sets.length) {
            const scopeLabel = activeSets.length === 1 && sets.length > 1
                ? activeSets[0].title
                : `${activeSets.length} ${activeSets.length === 1 ? 'Set' : 'Sets'}`;
            heroSummary.textContent = `${scopeLabel} · ${effQs} Qs · ${effMins} Mins`;
        }

        const metricQ = document.getElementById('ics-metric-q');
        const metricS = document.getElementById('ics-metric-s');
        if (metricQ) metricQ.textContent = `${effQs} ${effQs === 1 ? 'Question' : 'Questions'}`;
        if (metricS) {
            if (activeSets.length === 1) metricS.textContent = activeSets[0].title;
            else if (sets.length) metricS.textContent = `${sets.length} Question ${sets.length === 1 ? 'Set' : 'Sets'}`;
            else metricS.textContent = 'Real work mirror';
        }

        const setDescEl = document.getElementById('ics-live-set-desc');
        if (setDescEl) {
            const singleDesc = activeSets.length === 1 ? (activeSets[0].description || '') : '';
            setDescEl.textContent = singleDesc;
            setDescEl.classList.toggle('ics-hidden', !singleDesc);
        }

        const hiddenInputsWrap = document.getElementById('ics-selected-sets-inputs');
        if (hiddenInputsWrap) {
            hiddenInputsWrap.innerHTML = activeSets.map(s => `<input type="hidden" name="question_set_ids[]" value="${s.id}">`).join('');
        }

        updateFlowTrackBadge();
        updatePreview();
    }

    function syncLiveTestCard(testObj, preserveSet) {
        if (!testObj) return;
        const changedTest = state.selectedTestSlug !== testObj.slug;
        state.selectedTestSlug = testObj.slug;
        state.selectedTestTitle = testObj.title;
        if (changedTest || !preserveSet) {
            state.selectedSetId = 'all';
            state.selectedSetTitle = '';
        }

        const form = document.getElementById('ics-step-lead');
        document.querySelectorAll('.ics-stack-row .ics-stack-btn[data-test-slug]').forEach(btn => {
            btn.classList.toggle('active', btn.dataset.testSlug === testObj.slug);
        });
        document.querySelectorAll('#ics-test-radio-grid .ics-radio-card').forEach(card => {
            const match = card.dataset.testSlug === testObj.slug;
            card.classList.toggle('active', match);
            const inp = card.querySelector('input[type="radio"]');
            if (inp) inp.checked = match;
        });
        if (form) form.action = testObj.start_url;
        const titleEl = document.getElementById('ics-live-title');
        const descEl = document.getElementById('ics-live-desc');
        const linkEl = document.getElementById('ics-live-instructions-link');
        if (titleEl) titleEl.textContent = testObj.title;
        if (descEl) descEl.textContent = testObj.description || 'Assess your practical job-readiness and receive an instant performance score.';
        if (linkEl) linkEl.href = testObj.instructions_url;

        renderQuestionSetControls(testObj);
        applySetSelection(state.selectedSetId, testObj);
    }

    function updatePreview() {
        const p = SAMPLE_PREVIEW;
        const scores = p.scores;
        const minVal = Math.min(...scores);
        const minIdx = scores.indexOf(minVal);
        const weakCount = scores.filter(s => s < 7).length;
        const audLabel = AUDIENCE_META[state.audience].label;
        const activeTrackLabel = LIVE_TESTS.length ? getActiveTrackText() : state.software;

        document.getElementById('ics-preview-sub').textContent = `${audLabel} · ${activeTrackLabel}`;
        const stickyTrack = document.getElementById('ics-sticky-track');
        if (stickyTrack) stickyTrack.textContent = `${audLabel} · ${activeTrackLabel}`;
        document.getElementById('ics-preview-total').textContent = scores.reduce((a, b) => a + b, 0).toFixed(1);
        document.getElementById('ics-hero-poly').setAttribute('points', scoresToPoints(scores));

        ['ics-lbl-sw', 'ics-lbl-da', 'ics-lbl-co', 'ics-lbl-cm'].forEach((id, i) => {
            const el = document.getElementById(id);
            const low = i === minIdx && scores[i] < 8;
            el.textContent = `${scores[i].toFixed(1)} / 10${low ? ' ★' : ''}`;
            el.setAttribute('fill', low ? '#c41e3a' : '#0f2952');
        });

        document.getElementById('ics-rec-badge').textContent = minVal >= 8 ? '★ Above ICA Benchmark (8+/10)' : `★ Lowest Area: ${AREAS[minIdx].label} (${minVal.toFixed(1)}/10)`;
        document.getElementById('ics-track-tag').textContent = minVal >= 8 ? 'Advanced Track' : (weakCount >= 2 ? 'Combined Online' : '5-Day Free Track');
        document.getElementById('ics-diag-note').textContent = p.note;
    }

    window.icsApp = {
        setAudience(aud) {
            state.audience = AUDIENCE_META[aud] ? aud : 'working';
            const meta = AUDIENCE_META[state.audience];
            ['working', 'fresher', 'student'].forEach(k => {
                const btn = document.getElementById(`ics-tab-${k}`);
                if (btn) btn.classList.toggle('active', k === state.audience);
            });
            document.getElementById('ics-eyebrow').textContent = meta.eyebrow;
            document.getElementById('ics-headline').innerHTML = meta.headline;
            document.getElementById('ics-subhead').textContent = meta.subhead;
            document.getElementById('ics-cta-text').textContent = meta.cta;
            updatePreview();
        },

        setSoftware(sw) {
            state.software = sw;
            document.querySelectorAll('.ics-stack-btn[data-sw]').forEach(b => b.classList.toggle('active', b.dataset.sw === sw));
            updatePreview();
        },

        selectHeroTest(slug) {
            const found = LIVE_TESTS.find(t => t.slug === slug);
            if (found) syncLiveTestCard(found, false);
        },

        selectSet(setId) {
            const found = getSelectedLiveTest();
            if (found) applySetSelection(setId, found);
        },

        enterWizard(mode) {
            this.setLeadRole(state.audience);
            this.setLeadSoftware(state.software);
            this.updateRange('salary', state.salaryIdx);
            this.updateRange('increment', state.incrementIdx);
            this.updateRange('interviews', state.interviewsIdx);
            if (LIVE_TESTS.length) syncLiveTestCard(getSelectedLiveTest(), true);

            document.getElementById('ics-view-hero').classList.add('ics-hidden');
            document.getElementById('ics-view-wizard').classList.remove('ics-hidden');
            const stickyCta = document.getElementById('ics-sticky-cta');
            if (stickyCta) stickyCta.classList.add('ics-hidden');

            if (mode === 'quick-preview' && !LIVE_TESTS.length) {
                this.demoFill(true);
            } else {
                this.showSelfStep(1);
            }

            const banner = document.getElementById('ics-step1-banner');
            if (banner) {
                window.scrollTo({ top: Math.max(0, banner.offsetTop), behavior: 'smooth' });
            }
        },

        exitWizard() {
            document.getElementById('ics-view-wizard').classList.add('ics-hidden');
            document.getElementById('ics-view-hero').classList.remove('ics-hidden');
            const stickyCta = document.getElementById('ics-sticky-cta');
            if (stickyCta) stickyCta.classList.remove('ics-hidden');
            const banner = document.getElementById('ics-step1-banner');
            if (banner) {
                window.scrollTo({ top: Math.max(0, banner.offsetTop), behavior: 'smooth' });
            }
        },

        onSelectLiveTest(slug) {
            const found = LIVE_TESTS.find(t => t.slug === slug);
            if (found) syncLiveTestCard(found, false);
        },

        setLeadRole(role) {
            state.leadRole = AUDIENCE_META[role] ? role : 'working';
            document.querySelectorAll('[data-role-box]').forEach(box => {
                const match = box.dataset.roleBox === state.leadRole;
                box.classList.toggle('active', match);
                const inp = box.querySelector('input[type="radio"]');
                if (inp) inp.checked = match;
            });
            const isWork = AUDIENCE_META[state.leadRole].isWorking;
            document.getElementById('ics-working-fields').classList.toggle('ics-hidden', !isWork);
            document.getElementById('ics-fresher-fields').classList.toggle('ics-hidden', isWork);
            updateFlowTrackBadge();
        },

        setLeadSoftware(sw) {
            state.leadSoftware = sw;
            document.querySelectorAll('[data-sw-box]').forEach(box => {
                const match = box.dataset.swBox === sw;
                box.classList.toggle('active', match);
                const inp = box.querySelector('input[type="radio"]');
                if (inp) inp.checked = match;
            });
            updateFlowTrackBadge();
        },

        updateRange(type, idxRaw) {
            const cfg = RANGE_CONFIG[type];
            if (!cfg) return;
            const idx = Math.max(0, Math.min(3, parseInt(idxRaw, 10) || 0));
            state[`${type}Idx`] = idx;
            const input = document.getElementById(cfg.inputId);
            const valEl = document.getElementById(cfg.valId);
            if (input) {
                input.value = idx;
                const pct = (idx / 3) * 100;
                input.style.background = `linear-gradient(90deg, var(--ics-crimson) 0%, var(--ics-crimson) ${pct}%, var(--ics-border) ${pct}%, var(--ics-border) 100%)`;
            }
            if (valEl) valEl.textContent = cfg.labels[idx];
            document.querySelectorAll(`[data-ticks-for="${type}"] .ics-range-tick`).forEach(btn => {
                btn.classList.toggle('active', parseInt(btn.dataset.idx, 10) === idx);
            });
        },

        demoFill(jump) {
            this.setLeadRole(state.audience);
            this.setLeadSoftware(state.software);
            this.updateRange('salary', 1);
            this.updateRange('increment', 0);
            this.updateRange('interviews', 1);
            document.getElementById('ics-f-name').value = state.audience === 'working' ? 'Rohan Sharma' : 'Ananya Verma';
            document.getElementById('ics-f-consent').checked = true;
            if (jump) { state.currentAreaIdx = 0; this.showSelfStep(2); }
        },

        showSelfStep(num) {
            document.getElementById('ics-step-lead').classList.toggle('ics-hidden', num !== 1);
            document.getElementById('ics-step-questions').classList.toggle('ics-hidden', num !== 2);
            document.getElementById('ics-step-scorecard').classList.toggle('ics-hidden', num !== 3);
            const bar = document.getElementById('ics-wiz-progress');
            if (bar && num === 1) bar.style.width = '20%';
            if (num === 2) this.renderQuestions();
            if (num === 3) {
                if (bar) bar.style.width = '100%';
                this.renderScorecard();
            }
            const wiz = document.getElementById('ics-view-wizard');
            const banner = document.getElementById('ics-step1-banner');
            if (wiz && !wiz.classList.contains('ics-hidden') && banner) {
                window.scrollTo({ top: Math.max(0, banner.offsetTop), behavior: 'smooth' });
            }
        },

        handleLeadSubmit(e) {
            state.audience = state.leadRole;
            state.software = state.leadSoftware;
            updatePreview();

            if (LIVE_TESTS.length) {
                const selectedInput = document.querySelector('#ics-test-radio-grid input[name="ics_selected_test"]:checked');
                const selected = (selectedInput && LIVE_TESTS.find(t => t.slug === selectedInput.value)) || LIVE_TESTS[0];
                const form = document.getElementById('ics-step-lead');
                if (form && selected) {
                    form.action = selected.start_url;
                }
                return true;
            }

            e.preventDefault();
            state.currentAreaIdx = 0;
            this.showSelfStep(2);
            return false;
        },

        renderQuestions() {
            const idx = state.currentAreaIdx;
            const swLabel = state.software === 'SAP' ? 'SAP S/4HANA FICO' : state.software;
            const qKey = AUDIENCE_META[state.audience].qKey;
            const qList = QUESTIONS[qKey][idx].map(q => q.replace(/\{SW\}/g, swLabel));
            document.getElementById('ics-area-title').textContent = idx === 0 ? `${AREAS[idx].label} (${swLabel})` : AREAS[idx].label;
            document.getElementById('ics-area-error').classList.add('ics-hidden');
            document.getElementById('ics-next-btn').textContent = idx === 3 ? 'See My Career Score →' : 'Continue →';
            const bar = document.getElementById('ics-wiz-progress');
            if (bar) bar.style.width = `${35 + idx * 15}%`;
            document.getElementById('ics-questions-list').innerHTML = qList.map((txt, qIdx) => `
                <div class="ics-q-card">
                    <div style="font-size:13px;font-weight:700;"><span style="color:var(--ics-crimson);">Q${qIdx + 1}.</span> ${txt}</div>
                    <div class="ics-rate-grid">
                        ${RATINGS.map(opt => `
                            <button type="button" class="ics-rate-btn ${state.answers[idx][qIdx] === opt.marks ? 'active' : ''}" onclick="icsApp.rate(${idx}, ${qIdx}, ${opt.marks})">
                                ${opt.label}
                            </button>
                        `).join('')}
                    </div>
                </div>
            `).join('');
        },

        rate(areaIdx, qIdx, marks) {
            state.answers[areaIdx][qIdx] = marks;
            document.getElementById('ics-area-error').classList.add('ics-hidden');
            this.renderQuestions();
        },

        quickRateArea() {
            const pat = [[2, 2, 1, 2, 1], [1, 2, 0.5, 1, 0.5], [1, 0.5, 1, 0.5, 1], [2, 1, 2, 1, 1]];
            state.answers[state.currentAreaIdx] = [...pat[state.currentAreaIdx]];
            this.renderQuestions();
        },

        prevArea() {
            if (state.currentAreaIdx === 0) this.showSelfStep(1);
            else { state.currentAreaIdx--; this.renderQuestions(); }
        },

        nextArea() {
            if (state.answers[state.currentAreaIdx].some(v => v === null)) {
                document.getElementById('ics-area-error').classList.remove('ics-hidden');
                return;
            }
            if (state.currentAreaIdx < 3) { state.currentAreaIdx++; this.renderQuestions(); }
            else this.showSelfStep(3);
        },

        renderScorecard() {
            const scores = state.answers.map(a => a.reduce((s, v) => s + (v || 0), 0));
            const total = scores.reduce((a, b) => a + b, 0);
            const minVal = Math.min(...scores);
            const minIdx = scores.indexOf(minVal);
            const weakCount = scores.filter(s => s < 7).length;
            const meta = AUDIENCE_META[state.audience];
            const isWorking = meta.isWorking;
            const swLabel = state.software === 'SAP' ? 'SAP S/4HANA FICO' : state.software;
            const name = document.getElementById('ics-f-name').value.trim() || 'Candidate';

            document.getElementById('ics-sc-meta').textContent = `${name} · ${meta.label} · ${swLabel}`;
            document.getElementById('ics-sc-total').textContent = total.toFixed(1);
            document.getElementById('ics-sc-poly').setAttribute('points', scoresToPoints(scores));
            scores.forEach((s, i) => {
                const lbl = document.getElementById(`ics-sc-lbl-${i}`);
                lbl.textContent = `${s.toFixed(1)}/10${i === minIdx && s < 8 ? ' ★' : ''}`;
                lbl.setAttribute('fill', i === minIdx && s < 8 ? '#c41e3a' : '#0f2952');
            });

            const bench = document.getElementById('ics-sc-bench');
            bench.textContent = total >= 32 ? 'Meets ICA Standard (32+/40)' : `Gap of ${(32 - total).toFixed(1)} vs. ICA Standard (32/40)`;
            bench.style.color = total >= 32 ? '#0f8a5f' : '#b45309';

            document.getElementById('ics-sc-rec-title').textContent = minVal >= 8 ? 'Advanced Upskill Consultation' : (weakCount >= 2 ? `Combined Workshop + ${AREAS[minIdx].trackName}` : `${AREAS[minIdx].trackName} (Free · 5 Days)`);
            document.getElementById('ics-sc-rec-reason').textContent = minVal >= 8 ? 'Strong across all 4 areas! Ideal for SAP S/4HANA, MIS & Data Analytics, or Global Accounting.' : `Lowest pillar: ${AREAS[minIdx].label} (${minVal.toFixed(1)}/10). Join a free 5-day track or weekly online combined session.`;

            const areaNames = [swLabel, 'Excel & Power BI', 'GST, TDS & Tax Compliance', 'Workplace & Interview Communication'];
            document.getElementById('ics-sc-paragraphs').innerHTML = AREAS.map((area, i) => {
                const s = scores[i];
                const low = i === minIdx && s < 8;
                const areaTitle = areaNames[i];
                let copy = '';
                if (s >= 8) copy = `You handle core ${areaTitle} tasks independently and meet the ICA 8/10 benchmark. Only complex edge cases under tight audit pressure could challenge you. Staying sharp here supports ${isWorking ? 'strong appraisal leverage' : 'final-round hiring confidence'}.`;
                else if (s >= 5) copy = `You know the fundamentals of ${areaTitle} and execute routine tasks with some guidance. Complex reconciliations or edge cases still take extra effort. Closing this gap matters because ${isWorking ? 'increments reward autonomous ownership' : 'technical hiring tests filter partial skills'}.`;
                else copy = `You have foundational awareness in ${areaTitle}, but core workflows require guided practice. Without structured execution, errors happen under deadlines. Prioritizing this track gives the fastest boost to ${isWorking ? 'your salary and promotion case' : 'shortlisting and interview success'}.`;

                return `
                    <div class="ics-para-card ${low ? 'lowest' : ''}">
                        <div class="d-flex justify-content-between mb-1" style="font-size:12px;font-weight:800;">
                            <span>${i === 0 ? swLabel : area.label}</span>
                            <span style="color:${low ? '#c41e3a' : '#0f2952'};">${s.toFixed(1)}/10${low ? ' · Recommended' : ''}</span>
                        </div>
                        <p style="font-size:12px;margin:0;color:var(--ics-muted);">${copy}</p>
                    </div>
                `;
            }).join('');

            const waMsg = encodeURIComponent(`Hi ICA Team, I completed the ICA Career Score (${total.toFixed(1)}/40). Name: ${name}, Role: ${meta.label}, Software: ${swLabel}. Lowest area: ${AREAS[minIdx].label} (${minVal.toFixed(1)}/10). Please book my free workshop seat.`);
            document.getElementById('ics-wa-link').href = `https://wa.me/918450006000?text=${waMsg}`;
        }
    };

    window.addEventListener('load', adjustHeaderClearance);
    window.addEventListener('resize', adjustHeaderClearance);
    adjustHeaderClearance();
    if (LIVE_TESTS.length) {
        syncLiveTestCard(getSelectedLiveTest(), true);
    } else {
        updatePreview();
    }
})();
</script>
@endsection
