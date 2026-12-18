@php
    if (!isset($contentMain)) {
        $contentMain = (object)[
            'title' => '404 - Page Not Found | Find Job Guarantee Courses at ICA Edu Skills',
            'meta_description' => 'The page you are looking for has moved or does not exist. Explore India\'s top job-guarantee courses in Accounts, GST, TallyPrime, SAP and Finance at ICA Edu Skills.',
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
                        'brochure_id' => $c->brochure_id ?? $cType->brochure_id ?? 1,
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
                'brochure_id' => 1,
                'badge' => '100% Job Guarantee'
            ],
            [
                'name' => 'Certified GST Practitioner',
                'slug' => 'certified-gst-practitioner',
                'duration' => '2-3 Months',
                'modules' => '6 Modules',
                'category' => 'Taxation & Returns',
                'brochure_id' => 1,
                'badge' => 'Practical Training'
            ],
            [
                'name' => 'TallyPrime with GST & TDS',
                'slug' => 'tallyprime-course',
                'duration' => '2 Months',
                'modules' => '5 Modules',
                'category' => 'Accounting Software',
                'brochure_id' => 1,
                'badge' => 'Industry Recognized'
            ],
            [
                'name' => 'SAP FICO Power User Program',
                'slug' => 'sap-fico-course',
                'duration' => '3-4 Months',
                'modules' => '8 Modules',
                'category' => 'ERP & Finance',
                'brochure_id' => 1,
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
       ICA 404 CRO OPTIMIZED PAGE STYLES
       ---------------------------------------------------- */
    .ica-404-wrapper {
        font-family: 'Roboto', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: #1e293b;
        background-color: #f8fafc;
        padding-bottom: 70px;
    }

    /* Hero Section */
    .ica-404-hero {
        position: relative;
        padding: 55px 0 50px;
        background: radial-gradient(120% 90% at 50% 0%, #edf1fd 0%, #f8fafc 80%);
        border-bottom: 1px solid #e2e8f0;
        overflow: hidden;
    }

    .ica-404-hero::before {
        content: "";
        position: absolute;
        top: -120px;
        left: 50%;
        transform: translateX(-50%);
        width: 750px;
        height: 750px;
        background: radial-gradient(circle, rgba(62, 64, 149, 0.08) 0%, rgba(242, 101, 34, 0.03) 50%, transparent 70%);
        pointer-events: none;
        z-index: 0;
    }

    .ica-404-hero-content {
        position: relative;
        z-index: 1;
        max-width: 860px;
        margin: 0 auto;
        text-align: center;
    }

    /* Breadcrumbs */
    .ica-404-breadcrumb {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 50px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 24px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
    }

    .ica-404-breadcrumb a {
        color: #3e4095;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .ica-404-breadcrumb a:hover {
        color: #f26522;
    }

    /* Giant 404 Visual */
    .ica-404-visual {
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
    }

    .ica-404-digits {
        font-size: clamp(72px, 12vw, 120px);
        font-weight: 900;
        line-height: 1;
        letter-spacing: -2px;
        color: #3e4095;
        display: inline-flex;
        align-items: center;
        user-select: none;
    }

    .ica-404-digits .digit-compass {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: clamp(65px, 10vw, 105px);
        height: clamp(65px, 10vw, 105px);
        margin: 0 8px;
        background: linear-gradient(135deg, #f26522 0%, #ff8c42 100%);
        border-radius: 50%;
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(242, 101, 34, 0.35);
        font-size: clamp(34px, 5.5vw, 54px);
        animation: icaPulse 3s ease-in-out infinite;
    }

    @keyframes icaPulse {
        0%, 100% { transform: scale(1); box-shadow: 0 10px 25px rgba(242, 101, 34, 0.35); }
        50% { transform: scale(1.05); box-shadow: 0 15px 30px rgba(242, 101, 34, 0.45); }
    }

    /* Headline & Subhead */
    .ica-404-title {
        font-size: clamp(26px, 4.2vw, 38px);
        font-weight: 800;
        color: #0f172a;
        line-height: 1.25;
        margin-bottom: 14px;
        letter-spacing: -0.5px;
    }

    .ica-404-title .text-gradient {
        background: linear-gradient(135deg, #3e4095 0%, #f26522 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
    }

    .ica-404-desc {
        font-size: clamp(15px, 1.8vw, 17px);
        color: #475569;
        line-height: 1.6;
        max-width: 680px;
        margin: 0 auto 30px;
    }

    /* Smart Search Box */
    .ica-404-search-container {
        max-width: 640px;
        margin: 0 auto 20px;
    }

    .ica-404-search-form {
        display: flex;
        align-items: center;
        background: #ffffff;
        border: 2px solid #3e4095;
        border-radius: 60px;
        padding: 5px 6px 5px 22px;
        box-shadow: 0 12px 30px rgba(62, 64, 149, 0.12);
        transition: all 0.3s ease;
    }

    .ica-404-search-form:focus-within {
        border-color: #f26522;
        box-shadow: 0 12px 35px rgba(242, 101, 34, 0.18);
    }

    .ica-404-search-form i.search-icon {
        color: #94a3b8;
        font-size: 18px;
        margin-right: 12px;
    }

    .ica-404-search-input {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        font-size: 15px;
        color: #0f172a;
        padding: 10px 0;
    }

    .ica-404-search-input::placeholder {
        color: #94a3b8;
    }

    .ica-404-search-btn {
        background: linear-gradient(135deg, #3e4095 0%, #2f2a78 100%);
        color: #ffffff;
        border: none;
        padding: 12px 26px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.25s ease;
        white-space: nowrap;
    }

    .ica-404-search-btn:hover {
        background: linear-gradient(135deg, #f26522 0%, #ff7a38 100%);
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(242, 101, 34, 0.35);
    }

    /* Popular Keyword Chips */
    .ica-404-chips {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 30px;
    }

    .ica-404-chips .chip-label {
        font-size: 13px;
        font-weight: 600;
        color: #64748b;
        margin-right: 4px;
    }

    .ica-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 12px;
        font-weight: 500;
        padding: 5px 13px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        color: #334155;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ica-chip:hover {
        border-color: #3e4095;
        color: #3e4095;
        background: #eef2ff;
        transform: translateY(-1px);
    }

    .ica-chip.highlight {
        background: #fff7ed;
        border-color: #fdba74;
        color: #c2410c;
        font-weight: 600;
    }

    .ica-chip.highlight:hover {
        background: #ffedd5;
        border-color: #f97316;
        color: #9a3412;
    }

    /* Hero Buttons */
    .ica-404-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: center;
        gap: 12px;
    }

    .ica-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 26px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.25s ease;
        line-height: 1.2;
    }

    .ica-btn-primary {
        background: #f26522;
        color: #ffffff !important;
        border: 2px solid #f26522;
        box-shadow: 0 8px 20px rgba(242, 101, 34, 0.28);
    }

    .ica-btn-primary:hover {
        background: #d85416;
        border-color: #d85416;
        color: #ffffff !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(242, 101, 34, 0.35);
    }

    .ica-btn-secondary {
        background: #3e4095;
        color: #ffffff !important;
        border: 2px solid #3e4095;
        box-shadow: 0 8px 20px rgba(62, 64, 149, 0.22);
    }

    .ica-btn-secondary:hover {
        background: #2e2f75;
        border-color: #2e2f75;
        color: #ffffff !important;
        transform: translateY(-2px);
    }

    .ica-btn-outline {
        background: #ffffff;
        color: #3e4095 !important;
        border: 2px solid #cbd5e1;
    }

    .ica-btn-outline:hover {
        border-color: #3e4095;
        background: #f8fafc;
        transform: translateY(-2px);
    }

    /* ----------------------------------------------------
       Trust Badges Bar
       ---------------------------------------------------- */
    .ica-404-trust-bar {
        background: #ffffff;
        border-bottom: 1px solid #e2e8f0;
        padding: 30px 0;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
    }

    .ica-trust-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 10px 15px;
    }

    .ica-trust-icon {
        width: 52px;
        height: 52px;
        min-width: 52px;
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
       Section Common Headers
       ---------------------------------------------------- */
    .ica-section-header {
        text-align: center;
        max-width: 700px;
        margin: 0 auto 36px;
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
        font-size: clamp(24px, 3.2vw, 32px);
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
       Popular Courses Grid
       ---------------------------------------------------- */
    .ica-404-courses-section {
        padding: 60px 0 30px;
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
        transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.04);
        position: relative;
    }

    .ica-course-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 16px 32px rgba(62, 64, 149, 0.12);
    }

    .ica-course-card-top {
        margin-bottom: 16px;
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
        font-size: 18px;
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
        margin-bottom: 18px;
    }

    .ica-course-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .ica-course-actions {
        display: flex;
        gap: 8px;
    }

    .ica-course-actions .btn-view {
        flex: 1;
        padding: 10px 12px;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
        background: #3e4095;
        color: #ffffff;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .ica-course-actions .btn-view:hover {
        background: #2f2a78;
        color: #ffffff;
    }

    .ica-course-actions .btn-brochure {
        padding: 10px 14px;
        font-size: 13px;
        font-weight: 600;
        background: #fff7ed;
        color: #ea580c;
        border: 1px solid #fed7aa;
        border-radius: 6px;
        text-decoration: none;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .ica-course-actions .btn-brochure:hover {
        background: #ea580c;
        color: #ffffff;
        border-color: #ea580c;
    }

    /* ----------------------------------------------------
       Free Counseling Conversion Banner
       ---------------------------------------------------- */
    .ica-404-consultation-section {
        padding: 30px 0 50px;
    }

    .ica-consultation-card {
        background: linear-gradient(135deg, #1b1e4b 0%, #2f2a78 60%, #3e4095 100%);
        border-radius: 18px;
        padding: 42px 40px;
        color: #ffffff;
        box-shadow: 0 16px 36px rgba(27, 30, 75, 0.25);
        position: relative;
        overflow: hidden;
    }

    .ica-consultation-card::after {
        content: "";
        position: absolute;
        right: -80px;
        bottom: -80px;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(242, 101, 34, 0.25) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .ica-consultation-badge {
        display: inline-block;
        background: #f26522;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 4px 12px;
        border-radius: 20px;
        margin-bottom: 14px;
    }

    .ica-consultation-card h3 {
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.25;
        margin-bottom: 12px;
    }

    .ica-consultation-card p {
        color: #cbd5e1;
        font-size: 15px;
        line-height: 1.6;
        margin-bottom: 20px;
        max-width: 600px;
    }

    .ica-consultation-checklist {
        list-style: none;
        padding: 0;
        margin: 0 0 24px;
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
    }

    .ica-consultation-checklist li {
        font-size: 14px;
        color: #e2e8f0;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .ica-consultation-checklist li i {
        color: #4ade80;
    }

    .ica-consultation-right {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: flex-start;
        height: 100%;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(8px);
        border-radius: 14px;
        padding: 28px 24px;
    }

    .ica-consultation-right h4 {
        color: #ffffff;
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .ica-consultation-right p {
        color: #cbd5e1;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .ica-consultation-right .btn-counseling {
        width: 100%;
        padding: 13px 20px;
        background: #f26522;
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(242, 101, 34, 0.35);
        transition: all 0.25s ease;
        margin-bottom: 12px;
    }

    .ica-consultation-right .btn-counseling:hover {
        background: #d85416;
        transform: translateY(-2px);
    }

    .ica-consultation-hotline {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid rgba(255, 255, 255, 0.12);
    }

    .ica-consultation-hotline a {
        color: #e2e8f0;
        font-size: 12px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s ease;
    }

    .ica-consultation-hotline a:hover {
        color: #38bdf8;
    }

    /* ----------------------------------------------------
       Discovery Hub (Quick Category Cards)
       ---------------------------------------------------- */
    .ica-404-hub-section {
        padding: 20px 0 50px;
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
       Direct Assistance Bar
       ---------------------------------------------------- */
    .ica-404-contact-bar {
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

    .ica-contact-info h4 {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 4px;
    }

    .ica-contact-info p {
        font-size: 13px;
        color: #64748b;
        margin: 0;
    }

    .ica-contact-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .ica-contact-btn {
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

    .ica-contact-btn.btn-call {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }

    .ica-contact-btn.btn-call:hover {
        background: #15803d;
        color: #ffffff;
    }

    .ica-contact-btn.btn-wa {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }

    .ica-contact-btn.btn-wa:hover {
        background: #25d366;
        color: #ffffff;
        border-color: #25d366;
    }

    .ica-contact-btn.btn-contact {
        background: #f8fafc;
        color: #3e4095;
        border: 1px solid #cbd5e1;
    }

    .ica-contact-btn.btn-contact:hover {
        background: #3e4095;
        color: #ffffff;
        border-color: #3e4095;
    }

    /* ----------------------------------------------------
       Responsive Breakpoints
       ---------------------------------------------------- */
    @media (max-width: 991px) {
        .ica-404-hero {
            padding: 40px 0 35px;
        }

        .ica-consultation-card {
            padding: 30px 24px;
        }

        .ica-consultation-right {
            margin-top: 24px;
        }

        .ica-trust-item {
            padding: 10px 0;
        }
    }

    @media (max-width: 767px) {
        .ica-404-search-form {
            flex-direction: column;
            border-radius: 16px;
            padding: 12px;
            gap: 10px;
        }

        .ica-404-search-form i.search-icon {
            display: none;
        }

        .ica-404-search-input {
            width: 100%;
            text-align: center;
            padding: 6px 0;
        }

        .ica-404-search-btn {
            width: 100%;
            justify-content: center;
        }

        .ica-404-hero-actions {
            flex-direction: column;
            width: 100%;
        }

        .ica-404-hero-actions .ica-btn {
            width: 100%;
        }

        .ica-404-contact-bar {
            flex-direction: column;
            align-items: flex-start;
            padding: 20px;
        }

        .ica-contact-actions {
            width: 100%;
        }

        .ica-contact-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection

@section('content')
<main class="ica-404-wrapper">

    <!-- 1. Hero & Search Recovery Section -->
    <section class="ica-404-hero">
        <div class="container">
            <div class="ica-404-hero-content">

                <!-- Breadcrumb -->
                <div class="ica-404-breadcrumb">
                    <a href="{{ url('/') }}"><i class="fas fa-home"></i> Home</a>
                    <span><i class="fas fa-chevron-right" style="font-size: 10px;"></i></span>
                    <span>404 Error: Page Not Found</span>
                </div>

                <!-- Animated 404 Visual -->
                <div class="ica-404-visual">
                    <div class="ica-404-digits">
                        <span>4</span>
                        <span class="digit-compass"><i class="fas fa-compass fa-spin" style="animation-duration: 14s;"></i></span>
                        <span>4</span>
                    </div>
                </div>

                <!-- Headline -->
                <h1 class="ica-404-title">
                    Looks Like You Took a Detour, <br>
                    <span class="text-gradient">Let's Get Your Career Back on Track!</span>
                </h1>

                <!-- Subtitle / Empathetic Copy -->
                <p class="ica-404-desc">
                    The link you followed might be broken, renamed, or no longer available. But your career journey doesn't stop here — ICA Edu Skills has trained <strong>600,000+ students</strong> for job-ready success in Accounts, Finance, GST & Taxation. Search below or explore our top-rated programs!
                </p>

                <!-- Smart Search Input Form -->
                <div class="ica-404-search-container">
                    <form action="{{ url('/courses') }}" method="GET" class="ica-404-search-form" role="search">
                        <i class="fas fa-search search-icon"></i>
                        <input 
                            type="text" 
                            name="search" 
                            class="ica-404-search-input" 
                            placeholder="Search courses: TallyPrime, GST, SAP FICO, Industrial Accounting..." 
                            autocomplete="off"
                            required
                        >
                        <button type="submit" class="ica-404-search-btn">
                            <span>Find Course</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </form>
                </div>

                <!-- Quick Keyword Chips -->
                <div class="ica-404-chips">
                    <span class="chip-label">Popular Searches:</span>
                    <a href="{{ url('/courses') }}?search=Tally" class="ica-chip"><i class="fas fa-search"></i> TallyPrime</a>
                    <a href="{{ url('/courses') }}?search=GST" class="ica-chip"><i class="fas fa-search"></i> GST Practitioner</a>
                    <a href="{{ url('/courses') }}?search=SAP" class="ica-chip"><i class="fas fa-search"></i> SAP FICO</a>
                    <a href="{{ url('/courses') }}?search=CIA" class="ica-chip"><i class="fas fa-search"></i> Industrial Accountant</a>
                    <a href="{{ url('/job-guarantee-courses') }}" class="ica-chip highlight"><i class="fas fa-check-circle"></i> 100% Job Guarantee</a>
                </div>

                <!-- Primary Action CTAs -->
                <div class="ica-404-hero-actions">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn(1, '')" class="ica-btn ica-btn-primary">
                        <i class="fas fa-user-graduate"></i> Book Free Career Counseling
                    </a>
                    <a href="{{ url('/job-guarantee-courses') }}" class="ica-btn ica-btn-secondary">
                        <i class="fas fa-briefcase"></i> Job Guarantee Courses
                    </a>
                    <a href="{{ url('/') }}" class="ica-btn ica-btn-outline">
                        <i class="fas fa-home"></i> Back to Homepage
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- 2. Trust Badges & Social Proof Bar -->
    <section class="ica-404-trust-bar">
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

    <!-- 3. Popular Job-Oriented Career Programs -->
    <section class="ica-404-courses-section">
        <div class="container">
            <div class="ica-section-header">
                <span class="ica-section-badge">Flagship Programs</span>
                <h2>Explore India's In-Demand Career Courses</h2>
                <p>Equip yourself with practical simulation software training and guaranteed placement assistance.</p>
            </div>

            <div class="row">
                @foreach ($featuredList as $course)
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="ica-course-card">
                        <div class="ica-course-card-top">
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

                        <div class="ica-course-actions">
                            <a href="{{ url('/courses/' . $course['slug']) }}" class="btn-view">
                                View Course <i class="fas fa-arrow-right" style="font-size: 11px;"></i>
                            </a>
                            <a href="javascript:void(0)" onclick="lead_capture_form_btn({{ $course['brochure_id'] }}, '')" class="btn-brochure" title="Download Brochure">
                                <i class="fas fa-download"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-3">
                <a href="{{ url('/courses') }}" class="ica-btn ica-btn-outline">
                    <i class="fas fa-th-large"></i> View All Available Courses
                </a>
            </div>
        </div>
    </section>

    <!-- 4. High-Converting Free Counseling Banner -->
    <section class="ica-404-consultation-section">
        <div class="container">
            <div class="ica-consultation-card">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="ica-consultation-badge">Free Career Advisory</span>
                        <h3>Confused About Which Course Fits Your Career Best?</h3>
                        <p>
                            Don't let a lost link stop your ambitions. Connect directly with an ICA Senior Career Counselor for personalized advice on course curriculum, eligibility criteria, fees, EMI plans, and placement records.
                        </p>
                        <ul class="ica-consultation-checklist">
                            <li><i class="fas fa-check-circle"></i> 1-on-1 Personalized Mentorship</li>
                            <li><i class="fas fa-check-circle"></i> Live Practical Curriculum Demo</li>
                            <li><i class="fas fa-check-circle"></i> 100% Job Placement Eligibility Check</li>
                            <li><i class="fas fa-check-circle"></i> Zero-Cost EMI & Scholarship Guidance</li>
                        </ul>
                    </div>

                    <div class="col-lg-4">
                        <div class="ica-consultation-right">
                            <h4>Talk to an Academic Counselor</h4>
                            <p>Get all your questions answered in a 10-minute free call.</p>
                            <button type="button" onclick="lead_capture_form_btn(1, '')" class="btn-counseling">
                                <i class="fas fa-calendar-check"></i> Book Free Session Now
                            </button>

                            <div class="ica-consultation-hotline">
                                @if(get_theme_setting('mobile') && get_theme_setting('mobile') !== 'null')
                                <a href="tel:{{ get_theme_setting('mobile') }}">
                                    <i class="fas fa-phone-alt text-warning"></i> Call: {{ get_theme_setting('mobile') }}
                                </a>
                                @endif
                                <a href="https://api.whatsapp.com/send?phone=9831318675&text=Hi%20ICA,%20I%20need%20guidance%20regarding%20job%20guarantee%20courses." target="_blank">
                                    <i class="fab fa-whatsapp text-success"></i> WhatsApp Us
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Quick Discovery & Center Locator Hub -->
    <section class="ica-404-hub-section">
        <div class="container">
            <div class="ica-section-header">
                <span class="ica-section-badge">Explore ICA Network</span>
                <h2>Where Would You Like to Go Next?</h2>
                <p>Navigate directly to key sections across our pan-India education ecosystem.</p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ url('/centers') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Centers Near You <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>Explore 100+ training centers across 23+ Indian states.</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ url('/placements') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Placement Records <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>See recent campus hiring, top salary packages & recruiters.</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ url('/bba-in-finance-and-accounting') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Degree Programs <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>UGC-recognized 3-year BBA in Finance & Accounting.</p>
                        </div>
                    </a>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <a href="{{ url('/help-center') }}" class="ica-hub-card">
                        <div class="ica-hub-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <div class="ica-hub-text">
                            <h4>Help & FAQs <i class="fas fa-arrow-right" style="font-size: 11px;"></i></h4>
                            <p>Answers to admissions, certification, fees & schedule queries.</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Direct Assistance Bar -->
            <div class="ica-404-contact-bar mt-4">
                <div class="ica-contact-info">
                    <h4>Still Can't Find What You're Looking For?</h4>
                    <p>Our student support team is available Monday to Saturday to guide you personally.</p>
                </div>
                <div class="ica-contact-actions">
                    @if(get_theme_setting('mobile') && get_theme_setting('mobile') !== 'null')
                    <a href="tel:{{ get_theme_setting('mobile') }}" class="ica-contact-btn btn-call">
                        <i class="fas fa-phone-alt"></i> Call Us Directly
                    </a>
                    @endif
                    <a href="https://api.whatsapp.com/send?phone=9831318675&text=Hi%20ICA,%20I%20am%20looking%20for%20help%20with%20courses." target="_blank" class="ica-contact-btn btn-wa">
                        <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                    </a>
                    <a href="{{ url('/contact-us') }}" class="ica-contact-btn btn-contact">
                        <i class="fas fa-envelope"></i> Contact Us
                    </a>
                </div>
            </div>

        </div>
    </section>

</main>
@endsection