@php
    if (!isset($contentMain)) {
        $contentMain = (object)[
            'name' => 'Thank You',
            'title' => 'Thank You! Application Submitted | ICA Edu Skills',
            'meta_description' => 'Thank you for your application at ICA Edu Skills. Our academic counselor will connect with you within 24 hours to guide your career path.',
            'enable_otp' => 0,
            'robots' => 'noindex, follow'
        ];
    }

    // Retrieve active courses dynamically with safe fallback
    $featuredList = [];
    if (isset($courseTypes) && count($courseTypes) > 0) {
        foreach ($courseTypes as $cType) {
            if (isset($cType->courses) && count($cType->courses) > 0) {
                foreach ($cType->courses as $c) {
                    $featuredList[] = [
                        'name' => $c->name ?? 'Career Course',
                        'slug' => $c->slug ?? 'courses',
                        'duration' => !empty($c->duration) ? $c->duration : '12-18 Months',
                        'modules' => (!empty($c->no_of_module) ? $c->no_of_module : '10+') . ' Modules',
                        'category' => $cType->name ?? 'Professional Training',
                        'badge' => '100% Job Guarantee'
                    ];
                    if (count($featuredList) >= 4) break 2;
                }
            }
        }
    }

    // Graceful fallback if database returns fewer courses
    if (count($featuredList) < 4) {
        $fallbacks = [
            [
                'name' => 'Certified Industrial Accountant (CIA)',
                'slug' => 'certified-industrial-accountant',
                'duration' => '12-18 Months',
                'modules' => '12 Modules',
                'category' => 'Flagship Program',
                'badge' => '100% Job Guarantee'
            ],
            [
                'name' => 'Certified GST Practitioner',
                'slug' => 'certified-gst-practitioner',
                'duration' => '2-3 Months',
                'modules' => '6 Modules',
                'category' => 'Taxation & Returns',
                'badge' => 'Practical Training'
            ],
            [
                'name' => 'TallyPrime with GST & TDS',
                'slug' => 'tallyprime-course',
                'duration' => '2 Months',
                'modules' => '5 Modules',
                'category' => 'Accounting Software',
                'badge' => 'Industry Recognized'
            ],
            [
                'name' => 'SAP FICO Power User Program',
                'slug' => 'sap-fico-course',
                'duration' => '3-4 Months',
                'modules' => '8 Modules',
                'category' => 'ERP & Finance',
                'badge' => 'High Demand'
            ]
        ];
        foreach ($fallbacks as $fb) {
            if (count($featuredList) < 4) {
                $featuredList[] = $fb;
            }
        }
    }
@endphp

@extends('layouts.main')

@section('style')
<style>
    /* ----------------------------------------------------
       ICA THANK YOU PAGE - CRO OPTIMIZED STYLES
       ---------------------------------------------------- */
    .ica-ty-wrapper {
        font-family: 'Roboto', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: #1e293b;
        background-color: #f8fafc;
        padding-bottom: 70px;
    }

    /* Hero Section */
    .ica-ty-hero {
        position: relative;
        padding: 55px 0 45px;
        background: radial-gradient(120% 90% at 50% 0%, #ecfdf5 0%, #f8fafc 80%);
        border-bottom: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .ica-ty-hero::before {
        content: "";
        position: absolute;
        top: -120px;
        left: 50%;
        transform: translateX(-50%);
        width: 700px;
        height: 700px;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, rgba(62, 64, 149, 0.04) 50%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .ica-ty-hero-content {
        position: relative;
        z-index: 1;
        max-width: 820px;
        margin: 0 auto;
        text-align: center;
    }

    /* Breadcrumbs */
    .ica-ty-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 22px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    .ica-ty-breadcrumb a {
        color: #3e4095;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .ica-ty-breadcrumb a:hover {
        color: #f26522;
    }

    /* Celebration Icon */
    .ica-ty-check-circle {
        width: 84px;
        height: 84px;
        margin: 0 auto 18px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 38px;
        box-shadow: 0 12px 28px rgba(16, 185, 129, 0.35);
        animation: icaCheckPulse 2.5s infinite ease-in-out;
    }

    @keyframes icaCheckPulse {
        0%, 100% {
            transform: scale(1);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.35);
        }
        50% {
            transform: scale(1.06);
            box-shadow: 0 18px 36px rgba(16, 185, 129, 0.45);
        }
    }

    /* Status Pill */
    .ica-ty-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #d1fae5;
        color: #047857;
        font-size: 13px;
        font-weight: 700;
        padding: 5px 16px;
        border-radius: 50px;
        border: 1px solid #a7f3d0;
        margin-bottom: 14px;
    }

    /* Headline & Subtitle */
    .ica-ty-title {
        font-size: clamp(26px, 4vw, 36px);
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        margin-bottom: 12px;
        letter-spacing: -0.5px;
    }

    .ica-ty-desc {
        font-size: clamp(15px, 1.8vw, 17px);
        color: #475569;
        line-height: 1.6;
        max-width: 680px;
        margin: 0 auto 28px;
    }

    /* Notice Card */
    .ica-ty-notice-card {
        background: #ffffff;
        border: 1px solid #bbf7d0;
        border-left: 5px solid #10b981;
        border-radius: 12px;
        padding: 18px 24px;
        max-width: 700px;
        margin: 0 auto 24px;
        text-align: left;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        box-shadow: 0 4px 16px rgba(16, 185, 129, 0.08);
    }

    .ica-ty-notice-card i {
        font-size: 24px;
        color: #10b981;
        margin-top: 2px;
    }

    .ica-ty-notice-text h5 {
        font-size: 15px;
        font-weight: 700;
        color: #065f46;
        margin: 0 0 4px;
    }

    .ica-ty-notice-text p {
        font-size: 13px;
        color: #334155;
        margin: 0;
        line-height: 1.5;
    }

    /* ----------------------------------------------------
       Next Steps 3-Stage Timeline
       ---------------------------------------------------- */
    .ica-ty-timeline-section {
        padding: 40px 0 20px;
    }

    .ica-ty-step-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px 20px;
        height: 100%;
        position: relative;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
    }

    .ica-ty-step-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(62, 64, 149, 0.08);
    }

    .ica-ty-step-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .ica-ty-step-icon {
        width: 46px;
        height: 46px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .ica-ty-step-icon.step-done {
        background: #ecfdf5;
        color: #059669;
    }

    .ica-ty-step-icon.step-active {
        background: #fff7ed;
        color: #ea580c;
    }

    .ica-ty-step-icon.step-pending {
        background: #eef2ff;
        color: #3e4095;
    }

    .ica-ty-step-badge {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 3px 10px;
        border-radius: 4px;
    }

    .badge-done { background: #d1fae5; color: #065f46; }
    .badge-active { background: #ffedd5; color: #9a3412; }
    .badge-pending { background: #e0e7ff; color: #3730a3; }

    .ica-ty-step-card h4 {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 6px;
    }

    .ica-ty-step-card p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
        line-height: 1.5;
    }

    /* ----------------------------------------------------
       Fast-Track Callout Banner (WhatsApp & Call)
       ---------------------------------------------------- */
    .ica-ty-fasttrack-section {
        padding: 25px 0 45px;
    }

    .ica-ty-fasttrack-card {
        background: linear-gradient(135deg, #1b1e4b 0%, #2f2a78 60%, #3e4095 100%);
        border-radius: 16px;
        padding: 34px 38px;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(27, 30, 75, 0.22);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 22px;
        position: relative;
        overflow: hidden;
    }

    .ica-ty-fasttrack-card::after {
        content: "";
        position: absolute;
        right: -60px;
        bottom: -60px;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(37, 211, 102, 0.2) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ica-ty-fasttrack-info {
        max-width: 580px;
    }

    .ica-ty-fasttrack-tag {
        display: inline-block;
        background: #25d366;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 3px 12px;
        border-radius: 20px;
        margin-bottom: 10px;
    }

    .ica-ty-fasttrack-info h3 {
        font-size: clamp(20px, 2.6vw, 26px);
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 8px;
        line-height: 1.3;
    }

    .ica-ty-fasttrack-info p {
        color: #cbd5e1;
        font-size: 14px;
        margin: 0;
        line-height: 1.5;
    }

    .ica-ty-fasttrack-buttons {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .btn-wa-priority {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #25d366;
        color: #ffffff !important;
        font-size: 14px;
        font-weight: 700;
        padding: 13px 22px;
        border-radius: 8px;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(37, 211, 102, 0.35);
        transition: all 0.25s ease;
    }

    .btn-wa-priority:hover {
        background: #1eb855;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(37, 211, 102, 0.45);
    }

    .btn-call-priority {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.25);
        font-size: 14px;
        font-weight: 600;
        padding: 13px 22px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.25s ease;
        backdrop-filter: blur(8px);
    }

    .btn-call-priority:hover {
        background: rgba(255, 255, 255, 0.22);
        transform: translateY(-2px);
    }

    /* ----------------------------------------------------
       Trust Badges Strip
       ---------------------------------------------------- */
    .ica-ty-trust-strip {
        background: #ffffff;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        padding: 30px 0;
        margin-bottom: 45px;
    }

    .ica-trust-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 8px 12px;
    }

    .ica-trust-icon {
        width: 50px;
        height: 50px;
        min-width: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .ica-trust-icon.icon-blue { background: #eef2ff; color: #3e4095; }
    .ica-trust-icon.icon-orange { background: #fff7ed; color: #ea580c; }
    .ica-trust-icon.icon-green { background: #f0fdf4; color: #16a34a; }
    .ica-trust-icon.icon-purple { background: #faf5ff; color: #9333ea; }

    .ica-trust-content h4 {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 2px;
        line-height: 1.1;
    }

    .ica-trust-content p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
        line-height: 1.3;
    }

    /* ----------------------------------------------------
       Section Header
       ---------------------------------------------------- */
    .ica-section-header {
        text-align: center;
        max-width: 680px;
        margin: 0 auto 34px;
    }

    .ica-section-badge {
        display: inline-block;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #f26522;
        background: rgba(242, 101, 34, 0.1);
        padding: 4px 14px;
        border-radius: 20px;
        margin-bottom: 10px;
    }

    .ica-section-header h2 {
        font-size: clamp(24px, 3.2vw, 30px);
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.25;
    }

    .ica-section-header p {
        font-size: 15px;
        color: #64748b;
        margin: 0;
    }

    /* ----------------------------------------------------
       Course Cards Grid
       ---------------------------------------------------- */
    .ica-ty-courses-section {
        padding: 10px 0 50px;
    }

    .ica-course-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
    }

    .ica-course-card:hover {
        transform: translateY(-5px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 32px rgba(62, 64, 149, 0.1);
    }

    .ica-course-tag-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
    }

    .ica-course-badge {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 3px 10px;
        border-radius: 4px;
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .ica-course-rating {
        font-size: 12px;
        font-weight: 600;
        color: #f59e0b;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }

    .ica-course-title {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
        margin-bottom: 8px;
    }

    .ica-course-title a {
        color: #0f172a;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .ica-course-title a:hover {
        color: #3e4095;
    }

    .ica-course-category {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
    }

    .ica-course-meta {
        display: flex;
        align-items: center;
        gap: 14px;
        font-size: 12px;
        color: #475569;
        padding: 10px 0;
        border-top: 1px dashed #e2e8f0;
        border-bottom: 1px dashed #e2e8f0;
        margin-bottom: 16px;
    }

    .ica-course-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .ica-course-btn {
        width: 100%;
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        background: #3e4095;
        color: #ffffff;
        border-radius: 6px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
    }

    .ica-course-btn:hover {
        background: #2f2a78;
        color: #ffffff;
    }

    /* ----------------------------------------------------
       Next Actions Hub Cards
       ---------------------------------------------------- */
    .ica-ty-hub-section {
        padding: 10px 0 50px;
    }

    .ica-hub-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        text-decoration: none;
        color: inherit;
        transition: all 0.25s ease;
        height: 100%;
    }

    .ica-hub-card:hover {
        border-color: #3e4095;
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(62, 64, 149, 0.08);
        color: inherit;
    }

    .ica-hub-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        background: #eef2ff;
        color: #3e4095;
        transition: all 0.25s ease;
    }

    .ica-hub-card:hover .ica-hub-icon {
        background: #3e4095;
        color: #ffffff;
    }

    .ica-hub-text h4 {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ica-hub-text p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
        line-height: 1.4;
    }

    /* ----------------------------------------------------
       Social & Navigation Footer Strip
       ---------------------------------------------------- */
    .ica-ty-footer-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 24px 30px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.02);
    }

    .ica-ty-social-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ica-ty-social-group span {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
    }

    .ica-social-link {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f1f5f9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #475569;
        text-decoration: none;
        transition: all 0.2s ease;
        font-size: 15px;
    }

    .ica-social-link:hover {
        background: #3e4095;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .ica-ty-nav-links {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ica-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ica-btn-outline {
        background: #ffffff;
        color: #3e4095 !important;
        border: 1px solid #cbd5e1;
    }

    .ica-btn-outline:hover {
        border-color: #3e4095;
        background: #f8fafc;
    }

    .ica-btn-primary {
        background: #f26522;
        color: #ffffff !important;
        border: 1px solid #f26522;
    }

    .ica-btn-primary:hover {
        background: #d85416;
    }

    /* ----------------------------------------------------
       Responsive Breakpoints
       ---------------------------------------------------- */
    @media (max-width: 991px) {
        .ica-ty-hero {
            padding: 40px 0 35px;
        }

        .ica-ty-fasttrack-card {
            padding: 28px 24px;
        }

        .ica-trust-item {
            padding: 10px 0;
        }
    }

    @media (max-width: 767px) {
        .ica-ty-notice-card {
            flex-direction: column;
            gap: 10px;
        }

        .ica-ty-fasttrack-buttons {
            width: 100%;
            flex-direction: column;
        }

        .ica-ty-fasttrack-buttons a {
            width: 100%;
            justify-content: center;
        }

        .ica-ty-footer-bar {
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
        }

        .ica-ty-nav-links {
            width: 100%;
            flex-direction: column;
        }

        .ica-ty-nav-links .ica-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<script>
    popUp = 0;
</script>

<main class="ica-ty-wrapper">

    <!-- 1. Celebratory Hero Confirmation Section -->
    <section class="ica-ty-hero">
        <div class="container">
            <div class="ica-ty-hero-content">

                <!-- Breadcrumb -->
                <div class="ica-ty-breadcrumb">
                    <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                    <span><i class="fas fa-chevron-right" style="font-size: 10px;"></i></span>
                    <span>Application Submitted</span>
                </div>

                <!-- Animated Check Circle -->
                <div class="ica-ty-check-circle">
                    <i class="fas fa-check"></i>
                </div>

                <!-- Status Pill -->
                <div>
                    <span class="ica-ty-pill">
                        <i class="fas fa-check-circle"></i> Application Received Successfully
                    </span>
                </div>

                <!-- Headline -->
                <h1 class="ica-ty-title">
                    Thank You for Choosing ICA Edu Skills!
                </h1>

                <!-- Subtitle / Personalized Confirmation -->
                <p class="ica-ty-desc">
                    {{ isset($thankYouMsg) ? $thankYouMsg : 'Congratulations on taking the first step toward building a job-guaranteed career in Accounts, GST, Tally & Finance. We have received your inquiry and our team is preparing your personalized career roadmap.' }}
                </p>

                <!-- Priority Counselor Callback Notice -->
                <div class="ica-ty-notice-card">
                    <i class="fas fa-headset"></i>
                    <div class="ica-ty-notice-text">
                        <h5>What To Expect Next: 1-on-1 Academic Counseling Call</h5>
                        <p>
                            A Senior Academic Counselor from your nearest regional admissions office will call you within <strong>24 business hours</strong> to guide you through curriculum details, eligibility criteria, fees, EMI plans, and placement records.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. What Happens Next: 3-Stage Progress Timeline -->
    <section class="ica-ty-timeline-section">
        <div class="container">
            <div class="ica-section-header">
                <span class="ica-section-badge">Admissions Journey</span>
                <h2>Your 3-Step Path to Enrollment</h2>
                <p>Here is what happens between your application and your first day in class.</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-4 mb-4">
                    <div class="ica-ty-step-card">
                        <div class="ica-ty-step-header">
                            <div class="ica-ty-step-icon step-done">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="ica-ty-step-badge badge-done">Step 1 • Completed</span>
                        </div>
                        <h4>Application Received</h4>
                        <p>Your details have been registered and routed to our nearest training center team.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 mb-4">
                    <div class="ica-ty-step-card">
                        <div class="ica-ty-step-header">
                            <div class="ica-ty-step-icon step-active">
                                <i class="fas fa-phone-volume"></i>
                            </div>
                            <span class="ica-ty-step-badge badge-active">Step 2 • Up Next</span>
                        </div>
                        <h4>1-on-1 Counselor Call</h4>
                        <p>Our academic advisor will call you for a 10-minute profile evaluation & course recommendation.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 mb-4">
                    <div class="ica-ty-step-card">
                        <div class="ica-ty-step-header">
                            <div class="ica-ty-step-icon step-pending">
                                <i class="fas fa-user-graduate"></i>
                            </div>
                            <span class="ica-ty-step-badge badge-pending">Step 3 • Enrollment</span>
                        </div>
                        <h4>Free Demo & Batch Allotment</h4>
                        <p>Experience a live practical simulation demo, verify job guarantee eligibility, and start learning.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Fast-Track Conversion Box (WhatsApp & Hotline) -->
    <section class="ica-ty-fasttrack-section">
        <div class="container">
            <div class="ica-ty-fasttrack-card">
                <div class="ica-ty-fasttrack-info">
                    <span class="ica-ty-fasttrack-tag"><i class="fab fa-whatsapp"></i> Priority Fast-Track</span>
                    <h3>Don't Want to Wait for a Callback? Chat With Us Now!</h3>
                    <p>
                        Have urgent questions about upcoming batch dates, fees, or your nearest center location? Connect directly with our counselor right now on WhatsApp.
                    </p>
                </div>

                <div class="ica-ty-fasttrack-buttons">
                    <a href="https://api.whatsapp.com/send?phone=9831318675&text=Hi%20ICA,%20I%20have%20submitted%20my%20enquiry%20and%20would%20like%20to%20connect%20with%20a%20counselor." target="_blank" class="btn-wa-priority">
                        <i class="fab fa-whatsapp"></i> Connect on WhatsApp
                    </a>
                    @if(get_theme_setting('mobile') && get_theme_setting('mobile') !== 'null')
                    <a href="tel:{{ get_theme_setting('mobile') }}" class="btn-call-priority">
                        <i class="fas fa-phone-alt"></i> Call: {{ get_theme_setting('mobile') }}
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Trust Badges & Social Proof Bar -->
    <section class="ica-ty-trust-strip">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="ica-trust-item">
                        <div class="ica-trust-icon icon-blue">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="ica-trust-content">
                            <h4>600K+</h4>
                            <p>Satisfied Alumni</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="ica-trust-item">
                        <div class="ica-trust-icon icon-orange">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="ica-trust-content">
                            <h4>100%</h4>
                            <p>Placement Support</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="ica-trust-item">
                        <div class="ica-trust-icon icon-green">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="ica-trust-content">
                            <h4>70K+</h4>
                            <p>Hiring Partners</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="ica-trust-item">
                        <div class="ica-trust-icon icon-purple">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="ica-trust-content">
                            <h4>100+</h4>
                            <p>Pan-India Centers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. While You Wait: Flagship Courses Overview -->
    <section class="ica-ty-courses-section">
        <div class="container">
            <div class="ica-section-header">
                <span class="ica-section-badge">Explore Curriculum</span>
                <h2>Discover What You'll Learn at ICA</h2>
                <p>Browse through the modules, practical software simulations, and job roles of our flagship programs.</p>
            </div>

            <div class="row">
                @foreach ($featuredList as $course)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="ica-course-card">
                        <div>
                            <div class="ica-course-tag-row">
                                <span class="ica-course-badge">{{ $course['badge'] }}</span>
                                <div class="ica-course-rating">
                                    <i class="fas fa-star"></i>
                                    <span>4.8</span>
                                </div>
                            </div>
                            <h3 class="ica-course-title">
                                <a href="{{ url('/courses/' . $course['slug']) }}">
                                    {{ $course['name'] }}
                                </a>
                            </h3>
                            <div class="ica-course-category">
                                <i class="fas fa-graduation-cap"></i> {{ $course['category'] }}
                            </div>
                            <div class="ica-course-meta">
                                <span><i class="fas fa-clock text-muted"></i> {{ $course['duration'] }}</span>
                                <span><i class="fas fa-book-reader text-muted"></i> {{ $course['modules'] }}</span>
                            </div>
                        </div>

                        <a href="{{ url('/courses/' . $course['slug']) }}" class="ica-course-btn">
                            Explore Syllabus <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 6. Next Actions Hub (Center locator, Placements, Test) -->
    <section class="ica-ty-hub-section">
        <div class="container">
            <div class="ica-section-header">
                <span class="ica-section-badge">Helpful Resources</span>
                <h2>Explore More While You Wait</h2>
                <p>Visit your nearest center, review our recruiter network, or assess your employability.</p>
            </div>

            <div class="row">
                <div class="col-lg-4 col-md-6 mb-3">
                    <a href="{{ url('/centers') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Find Training Center <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>Locate your nearest center across 100+ locations in India for a campus visit.</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-3">
                    <a href="{{ url('/placements') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Placement Records <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>See recent campus drives, hiring partners (EY, PwC, Deloitte), and salary packages.</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-4 col-md-6 mb-3">
                    <a href="{{ url('/employability-tests') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Take Employability Test <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>Assess your accounting, taxation, and analytical skills online in 10 minutes.</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- 7. Social Links & Return Navigation Bar -->
            <div class="ica-ty-footer-bar mt-4">
                <div class="ica-ty-social-group">
                    <span>Follow ICA for Career Tips & Free Webinars:</span>
                    <a href="{{ get_theme_setting('youtube') ?? 'https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A' }}" target="_blank" class="ica-social-link" title="YouTube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <a href="{{ get_theme_setting('linkedin') ?? 'https://www.linkedin.com/company/icaeduskills' }}" target="_blank" class="ica-social-link" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="{{ get_theme_setting('instagram') ?? 'https://www.instagram.com/icaeduskills' }}" target="_blank" class="ica-social-link" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="{{ get_theme_setting('facebook') ?? 'https://www.facebook.com/ICAEduSkills' }}" target="_blank" class="ica-social-link" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                </div>

                <div class="ica-ty-nav-links">
                    <a href="{{ url('/courses') }}" class="ica-btn ica-btn-outline">
                        <i class="fas fa-book-open"></i> Browse All Courses
                    </a>
                    <a href="{{ url('/') }}" class="ica-btn ica-btn-primary">
                        <i class="fas fa-home"></i> Back to Homepage
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>
@endsection