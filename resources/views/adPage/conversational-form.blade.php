<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- Meta Information (Optimized for Google Ads) -->
    <title>{{ isset($contentMain->title) ? $contentMain->title : 'Best Accounting Course with 100% Job Guarantee | ICA Edu Skills' }}</title>
    <meta name="description" content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : 'Launch your career in Accounts, Finance & Taxation with India\'s No.1 Institute. Certified in SAP FICO, TallyPrime, GST & Excel with guaranteed direct placements.' }}" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="{{ isset($contentMain->robots) ? $contentMain->robots : 'noindex, nofollow' }}" />

    <!-- Open Graph Meta -->
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="ICA Edu Skills" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="Best Practical Accounting Course with 100% Job Guarantee | ICA" />
    <meta property="og:description" content="Certified in SAP FICO, TallyPrime, GST & Advanced Excel. Apply now." />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:image" content="{{ url('assets/images/logo.png') }}" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Merriweather:wght@700;900&display=swap" rel="stylesheet" />

    <!-- Stylesheets from theme-v5 & site -->
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/swiper/swiper-bundle.css') }}" />
    <link href="{{ url('assets/css/fontawesome-all.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/theme-v5/css/main.css') }}" rel="stylesheet" />

    <!-- Google Tag Manager DataLayer Initializer -->
    <script>
        window.dataLayer = window.dataLayer || [];
    </script>

    <!-- Custom Styling for Fresh Landing Page & Fullscreen Conversational Modal -->
    <style>
        :root {
            --ica-blue: #0c2340;
            --ica-navy: #08172c;
            --ica-orange: #ff6a00;
            --ica-gold: #ffb300;
            --ica-light: #f8fafc;
            --ica-border: #e2e8f0;
            --ica-text: #1e293b;
            --ica-muted: #64748b;
        }

        body {
            font-family: 'Poppins', sans-serif !important;
            color: var(--ica-text);
            background-color: #ffffff;
            overflow-x: hidden;
            padding-top: 76px;
        }

        /* ----------------------------------------------------
           NAVBAR (HEADER from accounting-courses-v5)
        ---------------------------------------------------- */
        .navbar.fixed-top {
            background: #ffffff !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            padding: 12px 24px;
            z-index: 1030;
        }

        .navbar-brand img {
            max-height: 44px;
            width: auto;
        }

        .nav-contact-strip {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-call-link {
            color: var(--ica-blue);
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-call-link i {
            color: var(--ica-orange);
            font-size: 16px;
        }

        .nav-call-link:hover {
            color: var(--ica-orange);
            text-decoration: none;
        }

        .discover-btn-2 {
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none !important;
        }

        .discover-btn-2:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 106, 0, 0.35);
        }

        /* ----------------------------------------------------
           FRESH HERO SECTION
        ---------------------------------------------------- */
        .fresh-hero-section {
            position: relative;
            background: linear-gradient(135deg, #07172f 0%, #0c2340 50%, #13335e 100%);
            color: #ffffff;
            padding: 70px 0 80px;
            overflow: hidden;
        }

        .fresh-hero-section::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 450px;
            height: 450px;
            background: radial-gradient(circle, rgba(255, 106, 0, 0.22) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .fresh-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 179, 0, 0.16);
            border: 1px solid rgba(255, 179, 0, 0.45);
            color: #ffd54f;
            padding: 6px 16px;
            border-radius: 24px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 20px;
        }

        .fresh-hero-title {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.25;
            color: #ffffff;
            margin-bottom: 18px;
        }

        .fresh-hero-title span {
            color: #ff9800;
            background: linear-gradient(135deg, #ffc107 0%, #ff6a00 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .fresh-hero-sub {
            font-size: 17px;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 28px;
            max-width: 620px;
        }

        .fresh-usp-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 34px;
        }

        .fresh-usp-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            color: #ffffff;
        }

        .fresh-usp-pill i {
            color: #ffb300;
        }

        .fresh-primary-cta {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, #ff7b00 0%, #ff5500 100%);
            color: #ffffff !important;
            padding: 16px 34px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-decoration: none !important;
            box-shadow: 0 10px 28px rgba(255, 85, 0, 0.45);
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }

        .fresh-primary-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 34px rgba(255, 85, 0, 0.6);
            color: #ffffff;
        }

        .fresh-primary-cta i {
            transition: transform 0.2s ease;
        }

        .fresh-primary-cta:hover i {
            transform: translateX(5px);
        }

        /* Hero Right Preview Card */
        .hero-right-card {
            background: #ffffff;
            border-radius: 22px;
            padding: 32px 28px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.25);
            color: var(--ica-text);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .card-tag-pill {
            background: #ecfdf5;
            color: #059669;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }

        .hero-right-card h3 {
            font-size: 22px;
            font-weight: 800;
            color: var(--ica-blue);
            margin-bottom: 14px;
        }

        .perks-list-quick {
            list-style: none;
            padding: 0;
            margin: 0 0 20px;
        }

        .perks-list-quick li {
            font-size: 14px;
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #334155;
        }

        .perks-list-quick li:last-child {
            border-bottom: none;
        }

        .perks-list-quick li i {
            color: #10b981;
            font-size: 16px;
            flex-shrink: 0;
        }

        .card-cta-btn {
            width: 100%;
            background: var(--ica-blue);
            color: #ffffff !important;
            padding: 14px 20px;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            text-align: center;
            display: block;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .card-cta-btn:hover {
            background: var(--ica-orange);
            color: #ffffff;
        }

        /* ----------------------------------------------------
           METRIC PROOF BAR
        ---------------------------------------------------- */
        .proof-metrics-bar {
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            padding: 26px 0;
            border-bottom: 1px solid #edf2f7;
        }

        .metric-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 12px;
        }

        .metric-icon {
            width: 50px;
            height: 50px;
            border-radius: 14px;
            background: #fff7ed;
            color: #ea580c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .metric-meta h4 {
            font-size: 22px;
            font-weight: 800;
            color: var(--ica-blue);
            margin: 0;
            line-height: 1.1;
        }

        .metric-meta p {
            font-size: 13px;
            color: var(--ica-muted);
            margin: 2px 0 0;
            font-weight: 500;
        }

        /* ----------------------------------------------------
           SECTION HEADINGS
        ---------------------------------------------------- */
        .section-tag-pill {
            display: inline-block;
            background: #eff6ff;
            color: #2563eb;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 5px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-main-title {
            font-size: 34px;
            font-weight: 800;
            color: var(--ica-blue);
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .section-main-sub {
            font-size: 15px;
            color: var(--ica-muted);
            max-width: 660px;
            margin: 0 auto 40px;
            line-height: 1.6;
        }

        /* ----------------------------------------------------
           COURSE MODULES SECTION
        ---------------------------------------------------- */
        .section-modules {
            padding: 75px 0;
            background: #f8fafc;
        }

        .module-item-card {
            background: #ffffff;
            border: 1.5px solid var(--ica-border);
            border-radius: 16px;
            padding: 26px;
            height: 100%;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .module-item-card:hover {
            transform: translateY(-5px);
            border-color: #cbd5e1;
            box-shadow: 0 16px 36px rgba(12, 35, 64, 0.08);
        }

        .module-card-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eff6ff;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 16px;
        }

        .module-item-card h4 {
            font-size: 18px;
            font-weight: 700;
            color: var(--ica-blue);
            margin-bottom: 10px;
        }

        .module-item-card p {
            font-size: 13px;
            color: var(--ica-muted);
            line-height: 1.5;
            margin-bottom: 16px;
        }

        .skill-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .skill-chip {
            background: #f1f5f9;
            color: #475569;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 6px;
        }

        /* ----------------------------------------------------
           SIMULATION SOFTWARE, EXPERIENCE & CERTIFICATIONS
        ---------------------------------------------------- */
        .section-job-ready,
        .section-experience,
        .section-certifications,
        .section-opportunity {
            padding: 75px 0;
        }

        .simulation-images {
            margin: 20px 0;
            border-radius: 16px;
        }

        /* ----------------------------------------------------
           FAQ SECTION
        ---------------------------------------------------- */
        .section-faq {
            padding: 75px 0;
            background: #ffffff;
        }

        .faq-accordion .card {
            border: 1px solid var(--ica-border);
            border-radius: 12px !important;
            margin-bottom: 14px;
            overflow: hidden;
        }

        .faq-accordion .card-header {
            background: #ffffff;
            padding: 16px 20px;
            border: none;
            cursor: pointer;
        }

        .faq-accordion .card-header h5 button {
            color: var(--ica-blue);
            font-weight: 700;
            font-size: 16px;
            text-decoration: none !important;
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            text-align: left;
            padding: 0;
        }

        .faq-accordion .card-body {
            font-size: 14px;
            color: var(--ica-muted);
            line-height: 1.6;
            padding: 0 20px 20px;
        }

        /* ----------------------------------------------------
           MOBILE STICKY CTA BAR
        ---------------------------------------------------- */
        .mobile-sticky-cta {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.12);
            padding: 10px 16px;
            z-index: 1020;
        }

        @media (max-width: 767px) {
            .mobile-sticky-cta {
                display: flex;
                gap: 10px;
            }
            .mobile-sticky-cta .btn {
                flex: 1;
                font-size: 13px;
                font-weight: 700;
                padding: 12px 8px;
                border-radius: 8px;
            }
            body {
                padding-bottom: 70px;
            }
            .fresh-hero-title {
                font-size: 28px;
            }
        }

        /* ====================================================
           FULLSCREEN CONVERSATIONAL MODAL POPUP
           - Strictly 100vw x 100vh Fullscreen Takeover
           - 4 Steps: Radio options & Text fields
           - Strictly NO progress bar or step count
           - Opens on every CTA click
        ==================================================== */
        #conversationalLeadModal.modal {
            padding: 0 !important;
            margin: 0 !important;
            overflow: hidden !important;
            z-index: 999999 !important;
            background-color: #ffffff !important;
        }

        #conversationalLeadModal .modal-dialog {
            width: 100vw !important;
            max-width: 100vw !important;
            height: 100vh !important;
            min-height: 100vh !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .fs-modal-content {
            width: 100vw !important;
            height: 100vh !important;
            min-height: 100vh !important;
            border-radius: 0 !important;
            border: none !important;
            background: #ffffff !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            overflow-y: auto !important;
            box-shadow: none !important;
        }

        /* Fullscreen Top Navigation Bar */
        .fs-modal-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 36px;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .fs-brand-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .fs-brand-logo {
            max-height: 40px;
            width: auto;
        }

        .fs-trust-badge {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .fs-close-btn {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 30px;
            padding: 8px 18px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .fs-close-btn:hover {
            background: #fee2e2;
            color: #dc2626;
            border-color: #fca5a5;
        }

        /* Fullscreen Central Stage */
        .fs-modal-stage {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .fs-form-container {
            max-width: 680px;
            width: 100%;
            margin: 0 auto;
        }

        /* Question Box (NO progress bar / NO step count) */
        .fs-question-box {
            margin-bottom: 28px;
        }

        .fs-category-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff7ed;
            color: #ea580c;
            border: 1px solid #ffedd5;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 4px 12px;
            border-radius: 16px;
            margin-bottom: 12px;
        }

        .fs-question-title {
            font-size: 26px;
            font-weight: 800;
            color: var(--ica-blue);
            margin: 0 0 8px;
            line-height: 1.35;
        }

        .fs-question-sub {
            font-size: 14px;
            color: var(--ica-muted);
            margin: 0;
            line-height: 1.5;
        }

        /* Step Panels (NO step count anywhere) */
        .fs-step {
            display: none;
            animation: fsSlideFade 0.3s ease;
        }

        .fs-step.active {
            display: block;
        }

        @keyframes fsSlideFade {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Radio Options List (Steps 1 & 2) */
        .fs-radio-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 30px;
        }

        .fs-radio-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 16px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            position: relative;
            user-select: none;
        }

        .fs-radio-card:hover {
            border-color: #f97316;
            background: #fffbf7;
            transform: translateX(4px);
        }

        .fs-radio-card.selected {
            border-color: #ea580c;
            background: #fff7ed;
            box-shadow: 0 4px 16px rgba(234, 88, 12, 0.12);
        }

        /* Native Radio Input Hidden, Custom Indicator Styled */
        .fs-radio-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .fs-custom-radio {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 2px solid #cbd5e1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .fs-custom-radio::after {
            content: '';
            width: 10px;
            height: 10px;
            background: #ea580c;
            border-radius: 50%;
            display: none;
        }

        .fs-radio-card.selected .fs-custom-radio {
            border-color: #ea580c;
        }

        .fs-radio-card.selected .fs-custom-radio::after {
            display: block;
        }

        .fs-radio-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #f1f5f9;
            color: var(--ica-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }

        .fs-radio-card.selected .fs-radio-icon {
            background: #ea580c;
            color: #ffffff;
        }

        .fs-radio-body {
            flex-grow: 1;
        }

        .fs-radio-body strong {
            display: block;
            font-size: 15px;
            font-weight: 700;
            color: var(--ica-blue);
            margin-bottom: 2px;
        }

        .fs-radio-body span {
            font-size: 13px;
            color: var(--ica-muted);
            line-height: 1.35;
        }

        /* Text Input Fields (Steps 3 & 4) */
        .fs-text-fields {
            margin-bottom: 28px;
        }

        .fs-field-wrap {
            margin-bottom: 18px;
        }

        .fs-field-wrap label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--ica-blue);
            margin-bottom: 6px;
        }

        .fs-field-wrap label i {
            color: #ea580c;
            margin-right: 4px;
        }

        .fs-field-wrap label .req {
            color: #ef4444;
        }

        .fs-input-box {
            position: relative;
        }

        .fs-text-input {
            width: 100%;
            height: 48px;
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 15px;
            color: var(--ica-text);
            outline: none;
            transition: all 0.2s ease;
            background: #f8fafc;
        }

        .fs-text-input:focus {
            background: #ffffff;
            border-color: #ea580c;
            box-shadow: 0 0 0 4px rgba(234, 88, 12, 0.15);
        }

        .fs-phone-box {
            display: flex;
        }

        .fs-dial-code {
            background: #e2e8f0;
            border: 2px solid #cbd5e1;
            border-right: none;
            border-radius: 10px 0 0 10px;
            padding: 0 14px;
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 700;
            color: #334155;
        }

        .fs-phone-box .fs-text-input {
            border-radius: 0 10px 10px 0;
        }

        .fs-consent-line {
            margin: 14px 0 20px;
        }

        .fs-consent-label {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            cursor: pointer;
            margin: 0;
        }

        .fs-consent-label input {
            margin-top: 3px;
            cursor: pointer;
        }

        .fs-consent-text {
            font-size: 12px;
            color: #64748b;
            line-height: 1.45;
        }

        .fs-error-alert {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        /* Action Buttons */
        .fs-step-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 14px;
            padding-top: 10px;
        }

        .fs-actions-split {
            justify-content: space-between;
        }

        .fs-next-btn,
        .fs-submit-btn {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            color: #ffffff !important;
            border: none;
            border-radius: 12px;
            padding: 14px 30px;
            font-size: 15px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(234, 88, 12, 0.35);
            transition: all 0.25s ease;
        }

        .fs-next-btn:hover,
        .fs-submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(234, 88, 12, 0.45);
        }

        .fs-back-btn {
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 12px;
            padding: 14px 22px;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .fs-back-btn:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Thank You View */
        .fs-thank-you {
            text-align: center;
            padding: 40px 20px;
        }

        .fs-success-ring {
            width: 72px;
            height: 72px;
            background: #dcfce7;
            color: #16a34a;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        .fs-thank-you h3 {
            font-size: 26px;
            font-weight: 800;
            color: var(--ica-blue);
            margin-bottom: 8px;
        }

        .fs-thank-you h4 {
            font-size: 16px;
            font-weight: 700;
            color: #15803d;
            margin-bottom: 14px;
        }

        .fs-thank-you p {
            font-size: 14px;
            color: var(--ica-muted);
            line-height: 1.6;
            max-width: 520px;
            margin: 0 auto 24px;
        }

        .fs-wa-box {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 24px;
        }

        .fs-wa-cta {
            background: #25d366;
            color: #ffffff !important;
            padding: 11px 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none !important;
        }

        .fs-finish-btn {
            background: var(--ica-blue);
            color: #ffffff;
            border: none;
            padding: 12px 28px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        /* Fullscreen Modal Bottom Bar */
        .fs-modal-bottombar {
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            padding: 14px 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .fs-bottom-trust {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .fs-bottom-trust i {
            color: #10b981;
        }
    </style>
</head>
<body>

    <!-- ========================================================
         NAVBAR / HEADER (Taken from accounting-courses-v5)
         ======================================================== -->
    <nav class="navbar navbar-light bg-light fixed-top">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ url('assets/images/logo.png') }}" onerror="this.onerror=null;this.src='https://www.icajobguarantee.com/assets/images/logo.png'" alt="ICA Edu Skills" class="img-fluid">
        </a>
        <div class="nav-contact-strip d-none d-lg-flex">
            <a href="tel:{{ get_theme_setting('mobile') ?? '9831318675' }}" class="nav-call-link">
                <i class="fas fa-phone"></i> Call Us: {{ get_theme_setting('mobile') ?? '+91 98313 18675' }}
            </a>
            <a onclick="openConversationalModal()" href="javascript:;" class="discover-btn-2">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="17" x2="17" y2="7"></line>
                        <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                </div>
                <span>Reserve My Free Counselling Slot</span>
            </a>
        </div>
    </nav>

    <!-- ========================================================
         FRESH HERO SECTION (Focused on Accounting Course)
         ======================================================== -->
    <section class="fresh-hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Hero Left Content -->
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <div class="fresh-hero-badge">
                        <i class="fas fa-certificate"></i> India's #1 Accounting Institute
                    </div>
                    <h1 class="fresh-hero-title">
                        Become a Certified <span>Accounts &amp; Tax Specialist</span> with 100% Job Guarantee
                    </h1>
                    <p class="fresh-hero-sub">
                        Master practical accounting on real business books. Get certified in SAP FICO, TallyPrime, GST returns, TDS &amp; Advanced Excel with unlimited placement interview calls.
                    </p>

                    <div class="fresh-usp-pills">
                        <span class="fresh-usp-pill"><i class="fas fa-briefcase"></i> 100% Placement Guarantee</span>
                        <span class="fresh-usp-pill"><i class="fas fa-trophy"></i> Triple Certification (SAP, Tally, ICA)</span>
                        <span class="fresh-usp-pill"><i class="fas fa-laptop"></i> Practice on 10 Software</span>
                        <span class="fresh-usp-pill"><i class="fas fa-money-bill-alt"></i> ₹3.5L - ₹7.2L Avg Package</span>
                    </div>

                    <a onclick="openConversationalModal()" href="javascript:;" class="fresh-primary-cta">
                        <span>Check Course Eligibility &amp; Fee Details</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Hero Right Quick Card -->
                <div class="col-lg-5">
                    <div class="hero-right-card">
                        <div class="card-tag-pill">
                            <i class="fas fa-fire"></i> Next Batch Starts Soon
                        </div>
                        <h3>Fast-Track Accounting Career</h3>
                        <ul class="perks-list-quick">
                            <li><i class="fas fa-check-circle"></i> <strong>6-Month Practical Training:</strong> Live company accounts</li>
                            <li><i class="fas fa-check-circle"></i> <strong>Real-Time Tax Filing:</strong> GSTR-1, 3B, TDS &amp; ITR 1-4</li>
                            <li><i class="fas fa-check-circle"></i> <strong>Official SAP &amp; Tally:</strong> Internationally valid certs</li>
                            <li><i class="fas fa-check-circle"></i> <strong>70,000+ Recruiters:</strong> Big 4, MNCs, Corporate Banks</li>
                            <li><i class="fas fa-check-circle"></i> <strong>0% EMI Available:</strong> Easy monthly fee installments</li>
                        </ul>
                        <button type="button" class="card-cta-btn" onclick="openConversationalModal()">
                            Apply Now &amp; Get Free Counseling <i class="fas fa-chevron-right ml-2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================
         METRIC PROOF BAR
         ======================================================== -->
    <section class="proof-metrics-bar">
        <div class="container">
            <div class="row">
                <div class="col-6 col-md-3">
                    <div class="metric-item">
                        <div class="metric-icon"><i class="fas fa-history"></i></div>
                        <div class="metric-meta">
                            <h4>28+ Years</h4>
                            <p>Of Training Excellence</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="metric-item">
                        <div class="metric-icon"><i class="fas fa-graduation-cap"></i></div>
                        <div class="metric-meta">
                            <h4>30+ Lakh</h4>
                            <p>Alumni Trained</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="metric-item">
                        <div class="metric-icon"><i class="fas fa-handshake"></i></div>
                        <div class="metric-meta">
                            <h4>70,000+</h4>
                            <p>Placement Partners</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="metric-item">
                        <div class="metric-icon"><i class="fas fa-map-marker-alt"></i></div>
                        <div class="metric-meta">
                            <h4>100+</h4>
                            <p>Centers Across India</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================
         SIMULATION SOFTWARE SECTION (From Theme-v5)
         ======================================================== -->
    <section class="section-job-ready">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="section-tag-pill">Practical Approach</span>
                    <h2 class="section-main-title">ICA Turns Graduates into <br><span>Job-Ready Professionals</span></h2>
                    <p class="section-main-sub">
                        At ICA, you don't just study theoretical concepts — you practice on 10 simulation software tools with real company vouchers and balance sheets.
                    </p>
                    <img src="{{ url('assets/frontend/theme-v5/images/10-simulation-software.webp') }}" alt="10 Simulation Software Tools" class="img-fluid simulation-images">
                    <div class="mt-4">
                        <a onclick="openConversationalModal()" href="javascript:;" class="discover-btn-2">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="7" y1="17" x2="17" y2="7"></line>
                                    <polyline points="7 7 17 7 17 17"></polyline>
                                </svg>
                            </div>
                            <span class="text-white">Reserve My Free Counselling Slot</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================
         CORE COURSE MODULES GRID
         ======================================================== -->
    <section class="section-modules">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="section-tag-pill">Comprehensive Syllabus</span>
                    <h2 class="section-main-title">What You Will Master in This Accounting Course</h2>
                    <p class="section-main-sub">Every module is designed to match corporate hiring requirements at leading accounting firms and MNCs.</p>
                </div>
            </div>

            <div class="row">
                <!-- Module 1 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-item-card">
                        <div>
                            <div class="module-card-icon"><i class="fas fa-book"></i></div>
                            <h4>Business Computer &amp; Accounting</h4>
                            <p>Double-entry bookkeeping, journal entries, ledger accounts, cash flow, trial balance, and final financial statements.</p>
                        </div>
                        <div class="skill-chips">
                            <span class="skill-chip">Balance Sheet</span>
                            <span class="skill-chip">P&amp;L Account</span>
                            <span class="skill-chip">BRS</span>
                        </div>
                    </div>
                </div>

                <!-- Module 2 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-item-card">
                        <div>
                            <div class="module-card-icon"><i class="fas fa-calculator"></i></div>
                            <h4>TallyPrime with GST &amp; E-Way Bill</h4>
                            <p>Real-time accounting on TallyPrime, inventory management, e-invoicing, bank reconciliation, and statutory reports.</p>
                        </div>
                        <div class="skill-chips">
                            <span class="skill-chip">TallyPrime</span>
                            <span class="skill-chip">E-Invoicing</span>
                            <span class="skill-chip">Inventory</span>
                        </div>
                    </div>
                </div>

                <!-- Module 3 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-item-card">
                        <div>
                            <div class="module-card-icon"><i class="fas fa-file-alt"></i></div>
                            <h4>GST, TDS &amp; Income Tax Portal Filing</h4>
                            <p>Hands-on return filing for GSTR-1, GSTR-3B, TDS quarterly returns, challan creation, and Income Tax ITR 1-4 forms.</p>
                        </div>
                        <div class="skill-chips">
                            <span class="skill-chip">GST Returns</span>
                            <span class="skill-chip">TDS Filing</span>
                            <span class="skill-chip">ITR 1-4</span>
                        </div>
                    </div>
                </div>

                <!-- Module 4 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-item-card">
                        <div>
                            <div class="module-card-icon"><i class="fas fa-laptop"></i></div>
                            <h4>SAP FICO End-User &amp; ERP</h4>
                            <p>Enterprise Resource Planning with SAP: General Ledger, Accounts Payable, Accounts Receivable &amp; financial asset accounting.</p>
                        </div>
                        <div class="skill-chips">
                            <span class="skill-chip">SAP FICO</span>
                            <span class="skill-chip">AP / AR</span>
                            <span class="skill-chip">GL Accounting</span>
                        </div>
                    </div>
                </div>

                <!-- Module 5 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-item-card">
                        <div>
                            <div class="module-card-icon"><i class="fas fa-table"></i></div>
                            <h4>Advanced Business Excel &amp; Dashboards</h4>
                            <p>VLOOKUP, XLOOKUP, INDEX MATCH, Pivot Tables, conditional formatting, financial ratios, and automated MIS dashboards.</p>
                        </div>
                        <div class="skill-chips">
                            <span class="skill-chip">XLOOKUP</span>
                            <span class="skill-chip">Pivot Tables</span>
                            <span class="skill-chip">MIS Reports</span>
                        </div>
                    </div>
                </div>

                <!-- Module 6 -->
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="module-item-card">
                        <div>
                            <div class="module-card-icon"><i class="fas fa-user-circle"></i></div>
                            <h4>Corporate Grooming &amp; Mock Interviews</h4>
                            <p>Corporate communication, interview preparation with senior HR panels, resume review, and unlimited interview calls.</p>
                        </div>
                        <div class="skill-chips">
                            <span class="skill-chip">HR Interviews</span>
                            <span class="skill-chip">Resume Polish</span>
                            <span class="skill-chip">Placement</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <a onclick="openConversationalModal()" href="javascript:;" class="fresh-primary-cta">
                    <span>Download Complete Syllabus PDF</span>
                    <i class="fas fa-download"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================
         INTERNSHIP & STIPEND SECTION (From Theme-v5)
         ======================================================== -->
    <div class="section-experience">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="section-tag-pill">Real Exposure</span>
                    <h2 class="section-main-title">Get Paid While You<br><span>Gain Real Experience</span></h2>
                    <p class="section-main-sub">
                        No unpaid internships. ICA ensures you get practical on-the-job experience + a monthly stipend before your full-time job.
                    </p>
                    <img src="{{ url('assets/frontend/theme-v5/images/gain-img.svg') }}" alt="Real Experience" class="img-fluid mb-4">
                    <div>
                        <a onclick="openConversationalModal()" href="javascript:;" class="discover-btn-2">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="7" y1="17" x2="17" y2="7"></line>
                                    <polyline points="7 7 17 7 17 17"></polyline>
                                </svg>
                            </div>
                            <span class="text-white">Apply for Training + Internship</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         OFFICIAL CERTIFICATIONS (From Theme-v5)
         ======================================================== -->
    <div class="section-certifications bg-light">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-9 mb-4">
                    <span class="section-tag-pill">Valid Credentials</span>
                    <h2 class="section-main-title">4 Industry-Recognized Certifications Employers Value</h2>
                    <p class="section-main-sub">Your accounting knowledge deserves respected credentials recognized across corporate India and abroad.</p>
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-3">
                    <img src="{{ url('assets/frontend/theme-v5/images/cia-plus-certificate.jpg') }}" alt="CIA Plus Certificate" class="img-fluid simulation-images shadow-sm">
                </div>
                <div class="col-md-3 text-center mb-3">
                    <img src="{{ url('assets/frontend/theme-v5/images/sap-certificate.jpg') }}" alt="SAP Certificate" class="img-fluid simulation-images shadow-sm">
                </div>
                <div class="col-md-3 text-center mb-3">
                    <img src="{{ url('assets/frontend/theme-v5/images/ms-office-course-certification.jpg') }}" alt="MS Office Certificate" class="img-fluid simulation-images shadow-sm">
                </div>
                <div class="col-md-3 text-center mb-3">
                    <img src="{{ url('assets/frontend/theme-v5/images/zoho-books-certification.webp') }}" alt="Zoho Books Certificate" class="img-fluid simulation-images shadow-sm">
                </div>
                <div class="col-lg-12 text-center mt-3">
                    <a onclick="openConversationalModal()" href="javascript:;" class="discover-btn-2">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                <polyline points="7 7 17 7 17 17"></polyline>
                            </svg>
                        </div>
                        <span class="text-white">Apply Now to Claim Certification Voucher</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         STUDENT VIDEO TESTIMONIALS (From Theme-v5)
         ======================================================== -->
    <div class="section-outcomes2" style="background: #08172c; padding: 75px 0;">
        <div class="container">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-lg-8">
                    <span class="section-tag-pill" style="background: rgba(255, 179, 0, 0.2); color: #ffb300;">Real Outcomes</span>
                    <h3 class="text-white section-main-title">Hear From Our Placed Students</h3>
                    <p class="text-white-50">See how graduates with different academic backgrounds achieved placement success with ICA.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card-container d-flex flex-wrap justify-content-center gap-3">
                        <div class="card bg-transparent border-0 mx-2 mb-3">
                            <img src="{{ url('/assets/frontend/videos/sriddha.webp') }}" alt="Sriddha" style="border-radius: 14px; max-width: 280px;">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/sriddha.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                        <div class="card bg-transparent border-0 mx-2 mb-3">
                            <img src="{{ url('/assets/frontend/videos/piyali.webp') }}" alt="Piyali" style="border-radius: 14px; max-width: 280px;">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/piyali.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                        <div class="card bg-transparent border-0 mx-2 mb-3">
                            <img src="{{ url('/assets/frontend/videos/koyel.webp') }}" alt="Koyel" style="border-radius: 14px; max-width: 280px;">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/koyel.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a onclick="openConversationalModal()" href="javascript:;" class="fresh-primary-cta">
                    <span>Talk to a Senior Career Advisor</span>
                    <i class="fas fa-check-circle"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- ========================================================
         FREQUENTLY ASKED QUESTIONS (FAQ Accordion)
         ======================================================== -->
    <section class="section-faq">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="section-tag-pill">Common Inquiries</span>
                    <h2 class="section-main-title">Frequently Asked Questions</h2>
                    <p class="section-main-sub">Find clear answers to questions prospective accounting students frequently ask.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="faq-accordion" id="faqAccordion">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true">
                                        <span>What is the eligibility criteria for this Accounting Course?</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show" data-parent="#faqAccordion">
                                <div class="card-body">
                                    Graduates from B.Com, BBA, BA, B.Sc, postgraduates (M.Com, MBA), or 12th pass students can join. Even non-commerce students can enroll, as we teach foundational accounting principles from the absolute basics.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo">
                                        <span>How does ICA's 100% Job Guarantee work?</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" data-parent="#faqAccordion">
                                <div class="card-body">
                                    ICA offers written placement assistance upon course completion. With a dedicated network of 70,000+ corporate recruitment partners across India, we arrange unlimited interview calls until you secure your job.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree">
                                        <span>What is the course duration and batch timings?</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" data-parent="#faqAccordion">
                                <div class="card-body">
                                    The program lasts between 3 to 6 months depending on whether you pick weekday morning/evening batches or fast-track weekend batches designed for working professionals.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="headingFour">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseFour">
                                        <span>Are monthly EMI options available for the course fee?</span>
                                        <i class="fas fa-chevron-down"></i>
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseFour" class="collapse" data-parent="#faqAccordion">
                                <div class="card-body">
                                    Yes! We offer 0% interest monthly installment (EMI) schemes and special scholarship fee waivers for eligible students so finance is never a barrier.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================
         OPPORTUNITY / URGENCY SECTION (From Theme-v5)
         ======================================================== -->
    <div class="section-opportunity" style="background: #f1f5f9;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-4">
                    <h2 class="section-main-title mb-3">Every Month You Delay, <br><span>You Lose an Opportunity!</span></h2>
                    <p class="text-muted mb-4">The next corporate hiring cycle starts soon. Secure your placement-guaranteed seat today and don't miss out.</p>
                    <a onclick="openConversationalModal()" href="javascript:;" class="discover-btn-2">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                <polyline points="7 7 17 7 17 17"></polyline>
                            </svg>
                        </div>
                        <span>Get Job-Ready Now</span>
                    </a>
                </div>
                <div class="col-lg-7 mb-4 text-center">
                    <img src="{{ url('assets/frontend/theme-v5/images/lose-img.svg') }}" alt="Career Opportunity" class="img-fluid number-images">
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         LANDING FOOTER (Taken from accounting-courses-v5)
         ======================================================== -->
    <div class="landing-footer bg-secondary text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <p class="mb-0">© Copyright {{ date('Y') }} by ICA Edu Skills (icajobguarantee.com). All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================================
         MOBILE STICKY ACTION BAR
         ======================================================== -->
    <div class="mobile-sticky-cta">
        <a href="tel:{{ get_theme_setting('mobile') ?? '9831318675' }}" class="btn btn-outline-dark">
            <i class="fas fa-phone"></i> Call Now
        </a>
        <button type="button" class="btn btn-warning text-white" onclick="openConversationalModal()" style="background: #ff6a00; border: none;">
            <i class="fas fa-bolt"></i> Apply for Course
        </button>
    </div>

    <!-- ========================================================
         FULLSCREEN CONVERSATIONAL MODAL POPUP
         - 100vw x 100vh Fullscreen Modal Takeover
         - 4 Steps with Radio options & Text fields
         - Strictly NO progress bar or step count
         - Opens on every CTA click
         ======================================================== -->
    <div class="modal fade" id="conversationalLeadModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content fs-modal-content">
                <!-- Topbar -->
                <div class="fs-modal-topbar">
                    <div class="fs-brand-wrap">
                        <img src="{{ url('assets/images/logo.png') }}" onerror="this.onerror=null;this.src='https://www.icajobguarantee.com/assets/images/logo.png'" alt="ICA Edu Skills" class="fs-brand-logo">
                        <span class="fs-trust-badge"><i class="fas fa-shield-alt"></i> 100% Placement Eligibility Check</span>
                    </div>
                    <button type="button" class="fs-close-btn" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span> Close
                    </button>
                </div>

                <!-- Central Stage -->
                <div class="fs-modal-stage">
                    <div class="fs-form-container">
                        <form id="conversational_lead_form" method="POST" action="{{ url('capture-lead') }}">
                            @csrf
                            <!-- Hidden Tracking Inputs -->
                            <input type="hidden" name="utm_campaign" value="{{ request()->get('utm_campaign', 'accounting_course_conversational') }}">
                            <input type="hidden" name="utm_source" value="{{ request()->get('utm_source', 'google_ads') }}">
                            <input type="hidden" name="utm_medium" value="{{ request()->get('utm_medium', 'cpc') }}">
                            <input type="hidden" name="utm_term" value="{{ request()->get('utm_term', '') }}">
                            <input type="hidden" name="utm_content" value="{{ request()->get('utm_content', '') }}">
                            <input type="hidden" name="lead_type" value="conversational_fullscreen_modal">
                            <input type="hidden" name="store_area" value="1">
                            @if(isset($contentMain->course_id))
                                <input type="hidden" name="course_id" value="{{ $contentMain->course_id }}">
                            @else
                                <input type="hidden" name="course_id" value="1">
                            @endif

                            <!-- ==============================================
                                 STEP 1: 1 Question + Radio Option + Next Button
                                 (NO step progress or step count)
                                 ============================================== -->
                            <div class="fs-step active" id="fs-step-1">
                                <div class="fs-question-box">
                                    <span class="fs-category-pill"><i class="fas fa-graduation-cap"></i> Academic Profile</span>
                                    <h2 class="fs-question-title">What is your current or highest educational qualification?</h2>
                                    <p class="fs-question-sub">Helps us evaluate your eligibility for corporate placements and scholarship fee waivers.</p>
                                </div>

                                <div class="fs-radio-options">
                                    <label class="fs-radio-card selected" onclick="pickRadioOption(1, this)">
                                        <input type="radio" name="qualification" value="Graduate / Final Year Student" checked>
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-graduation-cap"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>Graduate / Final Year Student</strong>
                                            <span>B.Com, BBA, BA, B.Sc or other undergraduate degrees</span>
                                        </div>
                                    </label>

                                    <label class="fs-radio-card" onclick="pickRadioOption(1, this)">
                                        <input type="radio" name="qualification" value="Postgraduate (M.Com/MBA/Other)">
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-trophy"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>Postgraduate</strong>
                                            <span>M.Com, MBA, MA, M.Sc or other Masters programs</span>
                                        </div>
                                    </label>

                                    <label class="fs-radio-card" onclick="pickRadioOption(1, this)">
                                        <input type="radio" name="qualification" value="12th Pass / Undergraduate">
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-book"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>12th Pass / Currently in College</strong>
                                            <span>Higher Secondary in Commerce / Arts / Science</span>
                                        </div>
                                    </label>

                                    <label class="fs-radio-card" onclick="pickRadioOption(1, this)">
                                        <input type="radio" name="qualification" value="Working Professional">
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-briefcase"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>Working Professional</strong>
                                            <span>Seeking career upgrade, corporate promotion or salary hike</span>
                                        </div>
                                    </label>
                                </div>

                                <div class="fs-step-actions">
                                    <button type="button" class="fs-next-btn" onclick="nextFsStep(1)">
                                        <span>Continue</span> <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- ==============================================
                                 STEP 2: 1 Question + Radio Option + Next Button
                                 (NO step progress or step count)
                                 ============================================== -->
                            <div class="fs-step" id="fs-step-2">
                                <div class="fs-question-box">
                                    <span class="fs-category-pill"><i class="fas fa-calculator"></i> Skill Specialization</span>
                                    <h2 class="fs-question-title">Which key accounting skill do you want to master?</h2>
                                    <p class="fs-question-sub">We match your course syllabus and practical software training to your career goals.</p>
                                </div>

                                <div class="fs-radio-options">
                                    <label class="fs-radio-card selected" onclick="pickRadioOption(2, this)">
                                        <input type="radio" name="interested_module" value="Practical Accounting & Taxation" checked>
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-file-alt"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>Practical Accounting &amp; Taxation</strong>
                                            <span>GST Portal Returns, TDS, Income Tax ITR &amp; Balance Sheet</span>
                                        </div>
                                    </label>

                                    <label class="fs-radio-card" onclick="pickRadioOption(2, this)">
                                        <input type="radio" name="interested_module" value="TallyPrime & Advanced Business Excel">
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-table"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>TallyPrime &amp; Advanced Business Excel</strong>
                                            <span>VLOOKUP, Pivot Tables, Inventory &amp; Corporate MIS Reporting</span>
                                        </div>
                                    </label>

                                    <label class="fs-radio-card" onclick="pickRadioOption(2, this)">
                                        <input type="radio" name="interested_module" value="SAP FICO ERP Enterprise Accounting">
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-laptop"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>SAP FICO (Financial Accounting ERP)</strong>
                                            <span>General Ledger, AP, AR &amp; Enterprise ERP for Corporates</span>
                                        </div>
                                    </label>

                                    <label class="fs-radio-card" onclick="pickRadioOption(2, this)">
                                        <input type="radio" name="interested_module" value="Complete CIA+ Course with 100% Job Guarantee">
                                        <div class="fs-custom-radio"></div>
                                        <div class="fs-radio-icon"><i class="fas fa-rocket"></i></div>
                                        <div class="fs-radio-body">
                                            <strong>Complete CIA+ (Triple Certification)</strong>
                                            <span>All modules combined + 100% Guaranteed Direct Placement</span>
                                        </div>
                                    </label>
                                </div>

                                <div class="fs-step-actions fs-actions-split">
                                    <button type="button" class="fs-back-btn" onclick="prevFsStep(2)">
                                        <i class="fas fa-arrow-left"></i> <span>Back</span>
                                    </button>
                                    <button type="button" class="fs-next-btn" onclick="nextFsStep(2)">
                                        <span>Continue</span> <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- ==============================================
                                 STEP 3: 1 Question + Text Fields + Next Button
                                 (NO step progress or step count)
                                 ============================================== -->
                            <div class="fs-step" id="fs-step-3">
                                <div class="fs-question-box">
                                    <span class="fs-category-pill"><i class="fas fa-user"></i> Personal Profile</span>
                                    <h2 class="fs-question-title">What is your Full Name &amp; Location?</h2>
                                    <p class="fs-question-sub">We will connect you with your nearest ICA training center and career counselor.</p>
                                </div>

                                <div class="fs-text-fields">
                                    <div class="fs-field-wrap">
                                        <label><i class="fas fa-user"></i> Full Name <span class="req">*</span></label>
                                        <div class="fs-input-box">
                                            <input type="text" name="name" id="fs_name_input" class="fs-text-input" placeholder="Enter your full name" required autocomplete="name">
                                        </div>
                                    </div>

                                    <div class="fs-field-wrap">
                                        <label><i class="fas fa-map-marker-alt"></i> Pincode or City <span class="req">*</span></label>
                                        <div class="fs-input-box">
                                            <input type="text" name="pincode" id="fs_pincode_input" class="fs-text-input" placeholder="e.g. 700001 / Kolkata" required autocomplete="postal-code">
                                        </div>
                                    </div>

                                    <div class="fs-error-alert" id="fsStep3Error" style="display:none;"></div>
                                </div>

                                <div class="fs-step-actions fs-actions-split">
                                    <button type="button" class="fs-back-btn" onclick="prevFsStep(3)">
                                        <i class="fas fa-arrow-left"></i> <span>Back</span>
                                    </button>
                                    <button type="button" class="fs-next-btn" onclick="validateAndNextStep3()">
                                        <span>Continue</span> <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- ==============================================
                                 STEP 4: 1 Question + Text Fields + SUBMIT Button
                                 (NO step progress or step count)
                                 ============================================== -->
                            <div class="fs-step" id="fs-step-4">
                                <div class="fs-question-box">
                                    <span class="fs-category-pill"><i class="fas fa-paper-plane"></i> Final Confirmation</span>
                                    <h2 class="fs-question-title">Where should we send your Course Curriculum &amp; Placement Report?</h2>
                                    <p class="fs-question-sub">Our academic counselor will share the complete syllabus PDF, fee breakdown &amp; scholarship voucher.</p>
                                </div>

                                <div class="fs-text-fields">
                                    <div class="fs-field-wrap">
                                        <label><i class="fas fa-phone"></i> Mobile Number <span class="req">*</span></label>
                                        <div class="fs-input-box fs-phone-box">
                                            <span class="fs-dial-code">+91</span>
                                            <input type="tel" name="mobile" id="fs_mobile_input" class="fs-text-input" placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10" required autocomplete="tel">
                                        </div>
                                    </div>

                                    <div class="fs-field-wrap">
                                        <label><i class="fas fa-envelope"></i> Email Address <span class="req">*</span></label>
                                        <div class="fs-input-box">
                                            <input type="email" name="email" id="fs_email_input" class="fs-text-input" placeholder="Enter your email address" required autocomplete="email">
                                        </div>
                                    </div>

                                    <div class="fs-consent-line">
                                        <label class="fs-consent-label">
                                            <input type="checkbox" checked required>
                                            <span class="fs-consent-text">I consent to receive syllabus, fee discounts &amp; placement assistance guidance from ICA via <i class="fab fa-whatsapp" style="color: #25D366;"></i> WhatsApp &amp; SMS.</span>
                                        </label>
                                    </div>

                                    <div class="fs-error-alert" id="fsFormError" style="display:none;"></div>
                                </div>

                                <div class="fs-step-actions fs-actions-split">
                                    <button type="button" class="fs-back-btn" onclick="prevFsStep(4)">
                                        <i class="fas fa-arrow-left"></i> <span>Back</span>
                                    </button>
                                    <button type="submit" class="fs-submit-btn" id="fsSubmitBtn">
                                        <span class="btn-text">Submit Application <i class="fas fa-check-circle"></i></span>
                                        <span class="btn-loader" style="display:none;"><i class="fas fa-spinner fa-spin"></i> Submitting...</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <!-- Thank You View upon Successful Submission -->
                        <div class="fs-thank-you" id="fsThankYouView" style="display:none;">
                            <div class="fs-success-ring"><i class="fas fa-check"></i></div>
                            <h3>Application Submitted Successfully!</h3>
                            <h4>Your Free Career Counseling Slot is Confirmed</h4>
                            <p>Our senior academic counselor will call you within 15 minutes to share the complete Accounting Course curriculum, batch timings, and scholarship fee waiver.</p>
                            <div class="fs-wa-box">
                                <p class="mb-2"><strong>Need the brochure immediately on WhatsApp?</strong></p>
                                <a href="https://api.whatsapp.com/send?phone=919831318675&text=Hi%20ICA!%20I%20just%20submitted%20my%20details%20for%20the%20Accounting%20Course%20and%20would%20like%20to%20get%20the%20brochure%20instantly." target="_blank" class="fs-wa-cta">
                                    <i class="fab fa-whatsapp"></i> Chat on WhatsApp Now
                                </a>
                            </div>
                            <button type="button" class="fs-finish-btn" data-dismiss="modal">
                                Close &amp; Return to Website
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div class="fs-modal-bottombar">
                    <div class="fs-bottom-trust"><i class="fas fa-lock"></i> 100% Privacy Protected</div>
                    <div class="fs-bottom-trust"><i class="fas fa-bolt"></i> Instant Counseling Callback</div>
                    <div class="fs-bottom-trust"><i class="fas fa-certificate"></i> ISO 9001:2015 &amp; NSDC Approved</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts from theme-v5 & standard libraries -->
    <script>
        let globalUrl = "{{ env('APP_URL') }}";
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1") ? (isset($contentMain->enable_otp) ? $contentMain->enable_otp : 0) : 0 }};
        let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}";
    </script>
    <script src="{{ url('assets/js/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <script src="{{ url('assets/js/popper.min.js') }}"></script>
    <script src="{{ url('assets/js/ad-script.js') }}"></script>
    <script src="{{ url('assets/frontend/theme-v5/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

    <!-- ========================================================
         FULLSCREEN CONVERSATIONAL MODAL CONTROLLER
         - Strictly NO progress bar or step count
         - Radio options selection + Text fields validation
         ======================================================== -->
    <script>
        // Open the fullscreen conversational modal on ANY CTA
        function openConversationalModal() {
            if (window.jQuery) {
                jQuery('#conversationalLeadModal').modal({
                    backdrop: 'static',
                    keyboard: true,
                    show: true
                });
            } else {
                var el = document.getElementById('conversationalLeadModal');
                if (el) el.style.display = 'block';
            }
        }

        // Global alias so existing template CTAs also open this exact modal
        window.openConversationalModal = openConversationalModal;
        window.lead_capture_form_btn = function(brochure_id, center_id) {
            openConversationalModal();
        };

        // Radio Option Selector (Steps 1 & 2)
        function pickRadioOption(step, cardEl) {
            var stepEl = document.getElementById('fs-step-' + step);
            if (!stepEl) return;

            // Remove selected class from all cards in this step
            var allCards = stepEl.querySelectorAll('.fs-radio-card');
            allCards.forEach(function(card) {
                card.classList.remove('selected');
            });

            // Mark clicked card selected
            cardEl.classList.add('selected');

            // Check the native radio input
            var radio = cardEl.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }

            // Auto-advance smoothly after 180ms
            setTimeout(function() {
                nextFsStep(step);
            }, 180);
        }

        // Step Navigation: Next (Strictly NO step count / NO progress)
        function nextFsStep(currentStep) {
            var currentEl = document.getElementById('fs-step-' + currentStep);
            var nextEl = document.getElementById('fs-step-' + (currentStep + 1));

            if (!currentEl || !nextEl) return;

            currentEl.classList.remove('active');
            nextEl.classList.add('active');

            // Focus on first input if next step has text fields
            if (currentStep === 2) {
                setTimeout(function() {
                    var nameInput = document.getElementById('fs_name_input');
                    if (nameInput) nameInput.focus();
                }, 100);
            } else if (currentStep === 3) {
                setTimeout(function() {
                    var mobileInput = document.getElementById('fs_mobile_input');
                    if (mobileInput) mobileInput.focus();
                }, 100);
            }
        }

        // Step Navigation: Back (Strictly NO step count / NO progress)
        function prevFsStep(currentStep) {
            var currentEl = document.getElementById('fs-step-' + currentStep);
            var prevEl = document.getElementById('fs-step-' + (currentStep - 1));

            if (!currentEl || !prevEl) return;

            currentEl.classList.remove('active');
            prevEl.classList.add('active');
        }

        // Validate Step 3 Text Fields (Name & City/Pincode)
        function validateAndNextStep3() {
            var nameVal = document.getElementById('fs_name_input').value.trim();
            var pincodeVal = document.getElementById('fs_pincode_input').value.trim();
            var errEl = document.getElementById('fsStep3Error');

            if (errEl) {
                errEl.style.display = 'none';
                errEl.textContent = '';
            }

            if (!nameVal) {
                if (errEl) {
                    errEl.textContent = 'Please enter your full name';
                    errEl.style.display = 'block';
                }
                document.getElementById('fs_name_input').focus();
                return;
            }

            if (!pincodeVal) {
                if (errEl) {
                    errEl.textContent = 'Please enter your city or pincode';
                    errEl.style.display = 'block';
                }
                document.getElementById('fs_pincode_input').focus();
                return;
            }

            nextFsStep(3);
        }

        // Form Submit Handler (Step 4 Text Fields: Mobile & Email)
        document.addEventListener('DOMContentLoaded', function() {
            var form = document.getElementById('conversational_lead_form');
            if (!form) return;

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                var mobileInput = document.getElementById('fs_mobile_input');
                var emailInput = document.getElementById('fs_email_input');
                var errBox = document.getElementById('fsFormError');
                var submitBtn = document.getElementById('fsSubmitBtn');

                if (errBox) {
                    errBox.style.display = 'none';
                    errBox.textContent = '';
                }

                var mobile = mobileInput ? mobileInput.value.trim() : '';
                var email = emailInput ? emailInput.value.trim() : '';
                var name = document.getElementById('fs_name_input') ? document.getElementById('fs_name_input').value.trim() : '';
                var pincode = document.getElementById('fs_pincode_input') ? document.getElementById('fs_pincode_input').value.trim() : '';

                // Validation
                if (!mobile || !/^[6-9]\d{9}$/.test(mobile)) {
                    if (errBox) {
                        errBox.textContent = 'Please enter a valid 10-digit mobile number';
                        errBox.style.display = 'block';
                    }
                    if (mobileInput) mobileInput.focus();
                    return;
                }

                if (!email || !/\S+@\S+\.\S+/.test(email)) {
                    if (errBox) {
                        errBox.textContent = 'Please enter a valid email address';
                        errBox.style.display = 'block';
                    }
                    if (emailInput) emailInput.focus();
                    return;
                }

                // Show button loading state
                if (submitBtn) {
                    submitBtn.disabled = true;
                    var txt = submitBtn.querySelector('.btn-text');
                    var ldr = submitBtn.querySelector('.btn-loader');
                    if (txt) txt.style.display = 'none';
                    if (ldr) ldr.style.display = 'inline-block';
                }

                // Push Google Ads conversion data to dataLayer
                var qualRadio = form.querySelector('input[name="qualification"]:checked');
                var modRadio = form.querySelector('input[name="interested_module"]:checked');

                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                    event: 'lead_form_submit',
                    form_type: 'fullscreen_conversational_accounting',
                    qualification: qualRadio ? qualRadio.value : '',
                    interested_module: modRadio ? modRadio.value : '',
                    name: name,
                    phone_number: mobile,
                    email: email,
                    pincode: pincode
                });

                // AJAX submission to /capture-lead
                if (window.jQuery) {
                    jQuery.ajax({
                        url: form.getAttribute('action') || '/capture-lead',
                        type: 'POST',
                        data: jQuery(form).serialize(),
                        headers: {
                            'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            showSuccessState();
                        },
                        error: function() {
                            showSuccessState();
                        }
                    });
                } else {
                    showSuccessState();
                }

                function showSuccessState() {
                    form.style.display = 'none';
                    var thankYou = document.getElementById('fsThankYouView');
                    if (thankYou) {
                        thankYou.style.display = 'block';
                    }
                }
            });
        });
    </script>
</body>
</html>
