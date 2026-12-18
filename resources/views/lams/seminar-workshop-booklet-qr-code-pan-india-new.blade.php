@extends('layouts.ad-main')

@section('style')
<!-- Google Fonts: Outfit & Poppins -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<!-- Font Awesome 6 CDN fallback for all modern icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<style>
    /* ==========================================================
       GLOBAL DESIGN SYSTEM & RESETS
       ========================================================== */
    :root {
        --color-primary: #0b1f3a;
        --color-primary-light: #13335e;
        --color-accent: #1e5de3;
        --color-accent-gradient: linear-gradient(135deg, #1e5de3 0%, #0d42b3 100%);
        --color-gold: #f59e0b;
        --color-gold-gradient: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        --color-success: #10b981;
        --color-text-dark: #0f172a;
        --color-text-muted: #64748b;
        --color-bg-light: #f8fafc;
        --color-border: #e2e8f0;
        --radius-sm: 8px;
        --radius-md: 14px;
        --radius-lg: 20px;
        --radius-full: 9999px;
        --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.04);
        --shadow-md: 0 8px 24px rgba(11, 31, 58, 0.08);
        --shadow-lg: 0 16px 40px rgba(11, 31, 58, 0.12);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        font-family: 'Poppins', sans-serif;
        color: var(--color-text-dark);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Outfit', sans-serif;
        color: var(--color-primary);
        font-weight: 700;
        line-height: 1.25;
    }

    .sticky-footer {
        display: none !important;
    }

    /* Top Announcement Bar */
    .top-announcement-strip {
        background: linear-gradient(90deg, #071527 0%, #0b1f3a 50%, #071527 100%);
        color: #ffffff;
        padding: 9px 0;
        font-size: 13px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .top-announcement-strip a {
        color: #fbbf24;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
    }

    .top-announcement-strip a:hover {
        color: #ffffff;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
        animation: pulseAnimation 2s infinite;
    }

    @keyframes pulseAnimation {
        0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
        100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }

    /* Header Nav Enhancements */
    .header-style-2.main-menu-container {
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        background: #ffffff !important;
        border-bottom: 1px solid #f1f5f9;
    }

    .main-menu-container .navbar-brand img {
        height: 48px;
        width: auto;
    }

    .main-menu-container .nav-menu ul li a {
        font-family: 'Outfit', sans-serif;
        font-weight: 600;
        font-size: 14px;
        color: #0b1f3a !important;
        padding: 8px 14px;
        border-radius: var(--radius-full);
        transition: var(--transition);
    }

    .main-menu-container .nav-menu ul li a:hover {
        color: var(--color-accent) !important;
        background: rgba(30, 93, 227, 0.06);
    }

    .header-cta-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--color-gold-gradient);
        color: #0b1f3a !important;
        font-weight: 800;
        font-size: 13.5px;
        padding: 8px 20px;
        border-radius: var(--radius-full);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.35);
        text-decoration: none !important;
        margin-left: 14px;
        transition: var(--transition);
    }

    .header-cta-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(245, 158, 11, 0.45);
    }

    /* ==========================================================
       BANNER SECTION (NO DARK OVERLAY, BACKGROUND FULLY VISIBLE)
       ========================================================== */
    .ad-page-banner {
        background-size: cover !important;
        background-position: center right !important;
        background-repeat: no-repeat !important;
        background-color: #f8fafc;
        min-height: 560px !important;
        padding-top: 115px !important;
        padding-bottom: 50px !important;
        position: relative !important;
        overflow: visible !important;
    }

    .ad-banner-content {
        padding-top: 20px;
        padding-right: 15px;
    }

    .hero-tag-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(30, 93, 227, 0.1);
        border: 1px solid rgba(30, 93, 227, 0.2);
        color: var(--color-accent);
        padding: 6px 16px;
        border-radius: var(--radius-full);
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 16px;
    }

    .ad-banner-title h1 {
        font-size: 38px !important;
        font-weight: 800 !important;
        color: var(--color-primary) !important;
        line-height: 1.25 !important;
        margin-bottom: 14px !important;
        letter-spacing: -0.5px;
    }

    .ad-banner-title h1 span {
        color: var(--color-accent);
    }

    .ad-banner-sub-title h2 {
        font-size: 18px !important;
        font-weight: 600 !important;
        color: #334155 !important;
        line-height: 1.55 !important;
        margin-bottom: 18px !important;
    }

    .ad-banner-description {
        font-size: 14.5px !important;
        color: #64748b !important;
        line-height: 1.7 !important;
        margin-bottom: 24px !important;
    }

    /* Hero Key Perk Badges */
    .hero-perks-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .hero-perk-badge {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 10px 14px;
        border-radius: var(--radius-sm);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        transition: var(--transition);
    }

    .hero-perk-badge:hover {
        transform: translateY(-2px);
        border-color: var(--color-accent);
        box-shadow: 0 4px 12px rgba(30, 93, 227, 0.1);
    }

    .hero-perk-badge i {
        font-size: 16px;
        color: var(--color-accent);
        flex-shrink: 0;
    }

    .hero-perk-badge span {
        font-size: 13px;
        font-weight: 600;
        color: var(--color-primary);
        line-height: 1.3;
    }

    /* Social Proof Pill */
    .hero-rating-strip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-full);
        padding: 6px 16px;
        font-size: 12.5px;
        color: #475569;
        box-shadow: var(--shadow-sm);
    }

    .hero-rating-strip .stars {
        color: #f59e0b;
        font-size: 12px;
    }

    /* ==========================================================
       LEAD CAPTURE FORM (CRISP, ATTRACTIVE, UN-MESSY)
       ========================================================== */
    .highlighted-content-wrapper {
        position: relative;
        z-index: 5;
    }

    .ad_banner_form_wrapeer {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 16px !important;
        padding: 26px 22px !important;
        margin: 0 auto !important;
        box-shadow: 0 16px 40px rgba(11, 31, 58, 0.12), 0 4px 12px rgba(0, 0, 0, 0.04) !important;
        position: relative !important;
        overflow: hidden !important;
    }

    .ad_banner_form_wrapeer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #1e5de3 0%, #fbbf24 50%, #10b981 100%);
    }

    .register-fomr-title {
        margin-bottom: 16px !important;
    }

    .form-header-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(245, 158, 11, 0.15);
        color: #b45309;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        padding: 4px 12px;
        border-radius: var(--radius-full);
        margin-bottom: 6px;
    }

    .register-fomr-title h3 {
        font-size: 21px !important;
        font-weight: 800 !important;
        color: var(--color-primary) !important;
        margin: 0 0 4px 0 !important;
    }

    .register-fomr-title h3 span {
        color: var(--color-accent) !important;
    }

    .form-header-subtitle {
        font-size: 12.5px;
        color: var(--color-text-muted);
        margin: 0;
    }

    /* Form Fields Styling */
    .register-form-area .contact-info {
        position: relative !important;
        display: flex !important;
        align-items: center !important;
        margin-bottom: 11px !important;
        background: #ffffff !important;
        border: 1.5px solid #d1d5db !important;
        border-radius: 8px !important;
        overflow: hidden !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }

    .register-form-area .contact-info:focus-within {
        border-color: #1e5de3 !important;
        box-shadow: 0 0 0 3px rgba(30, 93, 227, 0.14) !important;
    }

    .register-form-area .contact-info .field-icon {
        width: 42px !important;
        height: 44px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: #1e5de3 !important;
        background: #f8fafc !important;
        border-right: 1px solid #e2e8f0 !important;
        font-size: 14px !important;
        flex-shrink: 0 !important;
    }

    .register-form-area .contact-info input,
    .register-form-area .contact-info select,
    .register-form-area select.center,
    .register-form-area select#formFielQualification {
        border: none !important;
        height: 44px !important;
        line-height: 44px !important;
        padding: 0 12px !important;
        font-size: 13.5px !important;
        color: #1f2937 !important;
        background: transparent !important;
        width: 100% !important;
        outline: none !important;
        box-shadow: none !important;
        margin: 0 !important;
        border-radius: 0 !important;
    }

    .register-form-area .contact-info select,
    .register-form-area select.center {
        appearance: none !important;
        -webkit-appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-position: right 12px center !important;
        padding-right: 32px !important;
        cursor: pointer !important;
    }

    /* Disclaimer & Checkbox Overrides */
    .register-form-area .form-group.disclaimer {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 8px !important;
        padding: 10px 12px !important;
        margin-top: 10px !important;
        margin-bottom: 12px !important;
    }

    .register-form-area .form-group.disclaimer p {
        margin: 0 0 6px 0 !important;
        display: flex !important;
        align-items: flex-start !important;
        gap: 8px !important;
        font-size: 11.5px !important;
        color: #475569 !important;
        line-height: 1.4 !important;
    }

    .register-form-area .form-group.disclaimer p:last-child {
        margin-bottom: 0 !important;
    }

    /* CRITICAL OVERRIDE: Prevent 51px/100% checkbox blowout */
    .register-form-area input[type="checkbox"],
    .register-form-area .disclaimer input[type="checkbox"] {
        width: 16px !important;
        height: 16px !important;
        min-height: 16px !important;
        max-height: 16px !important;
        padding: 0 !important;
        margin: 2px 0 0 0 !important;
        display: inline-block !important;
        vertical-align: middle !important;
        flex-shrink: 0 !important;
        cursor: pointer !important;
        accent-color: #1e5de3 !important;
    }

    /* OTP Step Styling */
    .lead_steps.step2 {
        display: none;
        padding: 8px 0 !important;
        text-align: center !important;
    }

    .otp-content .otp-heading {
        font-size: 17px !important;
        font-weight: 700 !important;
        color: var(--color-primary) !important;
        margin-bottom: 6px !important;
    }

    .otp-content .message {
        font-size: 12.5px !important;
        color: var(--color-text-muted) !important;
        margin-bottom: 12px !important;
    }

    .changeGivenNumber {
        color: #1e5de3 !important;
        cursor: pointer !important;
        font-weight: 600 !important;
    }

    .verify_otp {
        text-align: center !important;
        letter-spacing: 6px !important;
        font-size: 18px !important;
        font-weight: 700 !important;
    }

    /* Submit Button */
    .ad_banner_form_wrapeer .nws-button button.submit_classroom_lead_generation_form {
        width: 100% !important;
        height: 48px !important;
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%) !important;
        color: #0b1f3a !important;
        font-weight: 800 !important;
        font-size: 15.5px !important;
        font-family: 'Outfit', sans-serif !important;
        border-radius: 8px !important;
        border: none !important;
        box-shadow: 0 4px 14px rgba(245, 158, 11, 0.4) !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        transition: all 0.25s ease !important;
        margin-top: 4px !important;
    }

    .ad_banner_form_wrapeer .nws-button button.submit_classroom_lead_generation_form:hover:not(:disabled) {
        transform: translateY(-2px) !important;
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5) !important;
        color: #000000 !important;
    }

    .ad_banner_form_wrapeer .nws-button button.submit_classroom_lead_generation_form:disabled {
        opacity: 0.65 !important;
        cursor: not-allowed !important;
        box-shadow: none !important;
        background: #cbd5e1 !important;
        color: #64748b !important;
    }

    .form-trust-footnote {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-size: 11px;
        color: #94a3b8;
        margin-top: 12px;
        text-align: center;
    }

    .form-trust-footnote i {
        color: var(--color-success);
    }

    /* Error Labels */
    label.error {
        color: #ef4444 !important;
        font-size: 11.5px !important;
        font-weight: 500 !important;
        margin-top: -6px !important;
        margin-bottom: 8px !important;
        display: block !important;
        text-align: left !important;
    }

    /* Form Success */
    .form_success {
        padding: 24px 15px !important;
        text-align: center !important;
    }

    .form-success-content .success-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: #d1fae5;
        color: #10b981;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .form-success-content h4 {
        font-size: 19px;
        font-weight: 700;
        color: var(--color-primary);
    }

    /* ==========================================================
       SECTION HEADERS (REUSABLE)
       ========================================================== */
    .section-header-modern {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 45px auto;
    }

    .section-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 16px;
        border-radius: var(--radius-full);
        background: rgba(30, 93, 227, 0.08);
        color: var(--color-accent);
        font-size: 12.5px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .section-header-modern h2 {
        font-size: 32px;
        font-weight: 800;
        margin-bottom: 10px;
        color: var(--color-primary);
    }

    .section-header-modern h2 span {
        color: var(--color-accent);
    }

    .section-header-modern p {
        font-size: 15px;
        color: var(--color-text-muted);
        margin: 0;
    }

    /* ==========================================================
       MARKET DEMAND COUNTERS SECTION (#usp)
       ========================================================== */
    .market-stats-section {
        padding: 65px 0;
        background: #ffffff;
    }

    .stat-counter-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-md);
        padding: 24px 18px;
        text-align: center;
        transition: var(--transition);
        height: 100%;
        position: relative;
    }

    .stat-counter-card:hover {
        transform: translateY(-5px);
        background: #ffffff;
        border-color: var(--color-accent);
        box-shadow: var(--shadow-md);
    }

    .stat-icon-wrapper {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: rgba(30, 93, 227, 0.1);
        color: var(--color-accent);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 14px;
        transition: var(--transition);
    }

    .stat-counter-card:hover .stat-icon-wrapper {
        background: var(--color-accent);
        color: #ffffff;
    }

    .stat-counter-card .stat-number {
        font-size: 30px;
        font-weight: 800;
        color: var(--color-primary);
        font-family: 'Outfit', sans-serif;
        margin-bottom: 4px;
    }

    .stat-counter-card .stat-label {
        font-size: 13.5px;
        font-weight: 600;
        color: var(--color-text-muted);
        margin: 0;
    }

    .trust-metrics-strip {
        margin-top: 40px;
        background: linear-gradient(135deg, #0b1f3a 0%, #13335e 100%);
        border-radius: var(--radius-md);
        padding: 22px 28px;
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: space-around;
        flex-wrap: wrap;
        gap: 16px;
    }

    .trust-metric-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .trust-metric-icon {
        font-size: 26px;
        color: #fbbf24;
    }

    .trust-metric-box h4 {
        color: #ffffff;
        font-size: 17px;
        margin: 0;
    }

    .trust-metric-box p {
        color: #cbd5e1;
        font-size: 12px;
        margin: 0;
    }

    /* ==========================================================
       BOOKLET & QR CODE SECTION (#booklet)
       ========================================================== */
    .booklet-feature-section {
        padding: 75px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    }

    .booklet-container-card {
        background: #ffffff;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        border: 1px solid #e2e8f0;
        padding: 36px;
    }

    .booklet-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(245, 158, 11, 0.15);
        color: #b45309;
        font-weight: 700;
        font-size: 12.5px;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: var(--radius-full);
        margin-bottom: 14px;
    }

    .booklet-container-card h3 {
        font-size: 28px;
        font-weight: 800;
        color: var(--color-primary);
        margin-bottom: 14px;
    }

    .booklet-intro-p {
        font-size: 15px;
        color: var(--color-text-muted);
        margin-bottom: 22px;
    }

    .booklet-bullets {
        list-style: none;
        padding: 0;
        margin: 0 0 24px 0;
    }

    .booklet-bullet-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }

    .bullet-icon {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        background: rgba(30, 93, 227, 0.1);
        color: var(--color-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .bullet-content strong {
        display: block;
        color: var(--color-primary);
        font-size: 14px;
    }

    .bullet-content p {
        font-size: 12.5px;
        margin: 0;
        color: var(--color-text-muted);
    }

    .qr-showcase-box {
        background: linear-gradient(135deg, #0b1f3a 0%, #1e5de3 100%);
        border-radius: var(--radius-md);
        padding: 30px 24px;
        text-align: center;
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(11, 31, 58, 0.2);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
    }

    .qr-card-white {
        background: #ffffff;
        padding: 14px;
        border-radius: 12px;
        margin-bottom: 18px;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .qr-card-white i {
        font-size: 80px;
        color: #0b1f3a;
    }

    .qr-showcase-box h4 {
        color: #ffffff;
        font-size: 18px;
        margin-bottom: 6px;
    }

    .qr-showcase-box p {
        color: #cbd5e1;
        font-size: 13px;
        margin-bottom: 18px;
    }

    /* ==========================================================
       KEY HIGHLIGHTS & PREFERRED MODULES (#about)
       ========================================================== */
    .highlights-section-modern {
        padding: 75px 0;
        background: #ffffff;
    }

    .highlights-left-img {
        max-width: 100%;
        height: auto;
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
    }

    .key-highlight-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-md);
        padding: 20px 16px;
        height: 100%;
        transition: var(--transition);
        text-align: left;
    }

    .key-highlight-card:hover {
        transform: translateY(-4px);
        background: #ffffff;
        border-color: var(--color-accent);
        box-shadow: var(--shadow-md);
    }

    .highlight-icon-wrap {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: rgba(30, 93, 227, 0.08);
        color: var(--color-accent);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin-bottom: 12px;
        transition: var(--transition);
    }

    .key-highlight-card:hover .highlight-icon-wrap {
        background: var(--color-accent);
        color: #ffffff;
        transform: scale(1.05);
    }

    .key-highlight-card h5 {
        font-size: 15px;
        font-weight: 700;
        color: var(--color-primary);
        margin-bottom: 6px;
    }

    .key-highlight-card p {
        font-size: 12.5px;
        color: var(--color-text-muted);
        margin: 0;
        line-height: 1.5;
    }

    .tools-strip-pillbox {
        margin-top: 45px;
        padding: 24px 20px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: var(--radius-md);
        text-align: center;
    }

    .tools-strip-pillbox h4 {
        font-size: 17px;
        margin-bottom: 16px;
        color: var(--color-primary);
    }

    .tools-pills-row {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .tool-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 16px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-full);
        font-size: 13px;
        font-weight: 600;
        color: var(--color-primary);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.04);
        transition: var(--transition);
    }

    .tool-badge-pill i {
        color: var(--color-accent);
    }

    .tool-badge-pill:hover {
        border-color: var(--color-accent);
        color: var(--color-accent);
        transform: translateY(-2px);
    }

    /* ==========================================================
       RECRUITERS SECTION (#recruiters)
       ========================================================== */
    .recruiters-section-modern {
        padding: 75px 0;
        background: #f8fafc;
    }

    .placement-grid-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-sm);
        padding: 16px 10px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 85px;
        transition: var(--transition);
        margin-bottom: 20px;
    }

    .placement-grid-box:hover {
        transform: translateY(-4px);
        box-shadow: var(--shadow-md);
        border-color: var(--color-accent);
    }

    .placement-grid-box img {
        max-height: 45px;
        max-width: 100%;
        object-fit: contain;
        filter: grayscale(70%);
        transition: var(--transition);
    }

    .placement-grid-box:hover img {
        filter: grayscale(0%);
        transform: scale(1.05);
    }

    /* ==========================================================
       CERTIFICATES SECTION (#certificate)
       ========================================================== */
    .certification-section-modern {
        padding: 75px 0;
        background: #ffffff;
    }

    .certificate-card-frame {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-md);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        margin-bottom: 24px;
        text-align: center;
    }

    .certificate-card-frame:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
        border-color: var(--color-accent);
    }

    .cert-image-holder {
        background: #f1f5f9;
        padding: 16px;
        border-bottom: 1px solid #e2e8f0;
        position: relative;
    }

    .cert-image-holder img {
        width: 100%;
        height: 190px;
        object-fit: contain;
        border-radius: 6px;
        background: #ffffff;
        padding: 6px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    }

    .cert-zoom-btn {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(11, 31, 58, 0.65);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition);
    }

    .cert-zoom-btn a {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--color-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        text-decoration: none;
        transition: var(--transition);
    }

    .cert-zoom-btn a:hover {
        background: var(--color-accent);
        color: #ffffff;
    }

    .certificate-card-frame:hover .cert-zoom-btn {
        opacity: 1;
    }

    .cert-text-body {
        padding: 18px 14px;
    }

    .cert-tag-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--color-accent);
        background: rgba(30, 93, 227, 0.08);
        padding: 3px 10px;
        border-radius: var(--radius-full);
        margin-bottom: 6px;
    }

    .cert-text-body h5 {
        font-size: 15.5px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--color-primary);
    }

    .cert-text-body p {
        font-size: 12px;
        color: var(--color-text-muted);
        margin: 0;
    }

    /* ==========================================================
       GALLERY SECTION (#galleries)
       ========================================================== */
    .galleries-section-modern {
        padding: 75px 0;
        background: #f8fafc;
    }

    .gallery-masonry-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    .gallery-photo-card {
        position: relative;
        border-radius: var(--radius-md);
        overflow: hidden;
        aspect-ratio: 4/3;
        box-shadow: var(--shadow-sm);
        background: #0b1f3a;
    }

    .gallery-photo-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    .gallery-photo-card:hover img {
        transform: scale(1.08);
    }

    .gallery-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(11, 31, 58, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition);
    }

    .gallery-photo-card:hover .gallery-card-overlay {
        opacity: 1;
    }

    .gallery-card-overlay a {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--color-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        text-decoration: none !important;
        transition: var(--transition);
    }

    .gallery-card-overlay a:hover {
        background: var(--color-accent);
        color: #ffffff;
    }

    /* ==========================================================
       TESTIMONIALS SECTION (#alumni)
       ========================================================== */
    .testimonials-section-modern {
        padding: 75px 0;
        background: #ffffff;
    }

    .alumni-card-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-lg);
        padding: 26px 20px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: var(--transition);
        margin-bottom: 24px;
    }

    .alumni-card-box:hover {
        transform: translateY(-4px);
        background: #ffffff;
        border-color: var(--color-accent);
        box-shadow: var(--shadow-lg);
    }

    .alumni-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .alumni-stars {
        color: #f59e0b;
        font-size: 13px;
    }

    .alumni-quote-mark {
        font-size: 22px;
        color: rgba(30, 93, 227, 0.2);
    }

    .alumni-quote-text {
        font-size: 13.5px;
        color: #475569;
        font-style: italic;
        line-height: 1.6;
        margin-bottom: 18px;
        flex-grow: 1;
    }

    .alumni-footer-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-top: 14px;
        border-top: 1px solid #e2e8f0;
    }

    .alumni-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--color-accent);
        flex-shrink: 0;
    }

    .alumni-details h5 {
        font-size: 14.5px;
        font-weight: 700;
        margin: 0;
        color: var(--color-primary);
    }

    .alumni-details p {
        font-size: 12px;
        margin: 0;
        color: var(--color-text-muted);
    }

    .alumni-company-logo {
        margin-left: auto;
    }

    .alumni-company-logo img {
        max-height: 26px;
        max-width: 75px;
        object-fit: contain;
    }

    /* ==========================================================
       FAQ SECTION (#faq)
       ========================================================== */
    .faq-section-modern {
        padding: 75px 0;
        background: #f8fafc;
    }

    .faq-items-list {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-single-row {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: var(--radius-md);
        margin-bottom: 12px;
        overflow: hidden;
        transition: var(--transition);
    }

    .faq-single-row.active {
        border-color: var(--color-accent);
        box-shadow: var(--shadow-sm);
    }

    .faq-toggle-trigger {
        width: 100%;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: none;
        border: none;
        cursor: pointer;
        text-align: left;
        font-family: 'Outfit', sans-serif;
        font-size: 15.5px;
        font-weight: 700;
        color: var(--color-primary);
        transition: var(--transition);
    }

    .faq-toggle-trigger:hover {
        color: var(--color-accent);
    }

    .faq-arrow-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #f1f5f9;
        color: var(--color-primary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        transition: var(--transition);
        flex-shrink: 0;
    }

    .faq-single-row.active .faq-arrow-circle {
        background: var(--color-accent);
        color: #ffffff;
        transform: rotate(180deg);
    }

    .faq-expandable-content {
        padding: 0 20px 16px 20px;
        font-size: 13.5px;
        color: var(--color-text-muted);
        line-height: 1.6;
        display: none;
    }

    .faq-single-row.active .faq-expandable-content {
        display: block;
    }

    /* ==========================================================
       BOTTOM CTA & MOBILE STICKY BAR
       ========================================================== */
    .bottom-cta-banner {
        padding: 65px 0;
        background: linear-gradient(135deg, #071527 0%, #0b1f3a 50%, #13335e 100%);
        color: #ffffff;
        text-align: center;
    }

    .bottom-cta-box {
        max-width: 740px;
        margin: 0 auto;
    }

    .bottom-cta-box h2 {
        color: #ffffff;
        font-size: 34px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .bottom-cta-box p {
        color: #cbd5e1;
        font-size: 15px;
        margin-bottom: 24px;
    }

    .bottom-cta-btns {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 14px;
        flex-wrap: wrap;
    }

    .btn-gold-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--color-gold-gradient);
        color: #0b1f3a !important;
        font-weight: 800;
        font-size: 15px;
        padding: 12px 28px;
        border-radius: var(--radius-full);
        box-shadow: 0 4px 16px rgba(245, 158, 11, 0.4);
        text-decoration: none !important;
        transition: var(--transition);
    }

    .btn-gold-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 22px rgba(245, 158, 11, 0.5);
    }

    .btn-outline-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.1);
        color: #ffffff !important;
        border: 1px solid rgba(255, 255, 255, 0.3);
        font-weight: 700;
        font-size: 15px;
        padding: 12px 26px;
        border-radius: var(--radius-full);
        text-decoration: none !important;
        transition: var(--transition);
    }

    .btn-outline-action:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .mobile-bottom-fixed-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 999;
        background: #ffffff;
        box-shadow: 0 -4px 15px rgba(0, 0, 0, 0.1);
        padding: 8px 12px;
        display: none;
        border-top: 1px solid #e2e8f0;
    }

    .mobile-bottom-bar-inner {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-mob-quick {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #f1f5f9;
        color: var(--color-primary);
        font-weight: 700;
        font-size: 13px;
        padding: 10px 8px;
        border-radius: var(--radius-sm);
        text-decoration: none !important;
    }

    .btn-mob-apply {
        flex: 2;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: var(--color-gold-gradient);
        color: #0b1f3a;
        font-weight: 800;
        font-size: 13.5px;
        padding: 10px 12px;
        border-radius: var(--radius-sm);
        text-decoration: none !important;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .ad-banner-title h1 {
            font-size: 30px !important;
        }

        .ad-banner-content {
            padding-right: 0;
            margin-bottom: 30px;
            text-align: center;
        }

        .hero-perks-row {
            text-align: left;
        }

        .gallery-masonry-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .mobile-bottom-fixed-bar {
            display: block;
        }

        body {
            padding-bottom: 60px;
        }
    }

    @media (max-width: 575px) {
        .ad-banner-title h1 {
            font-size: 26px !important;
        }

        .hero-perks-row {
            grid-template-columns: 1fr;
        }

        .ad_banner_form_wrapeer {
            padding: 20px 16px !important;
        }

        .gallery-masonry-grid {
            grid-template-columns: 1fr;
        }

        .bottom-cta-box h2 {
            font-size: 25px;
        }
    }
    .lead_steps.active {
        display: block !important;
    }
</style>
@endsection

@section('content')
{{ $contentMain->sendBrochure = null }}

<!-- Determine High Quality Banner Background Image -->
@php
    $bannerImg = null;
    if (isset($contentMain->banner_image) && !empty($contentMain->banner_image)) {
        $tempImg = getSizedImage('', $contentMain->banner_image);
        if (!empty($tempImg) && $tempImg !== env('APP_URL') && $tempImg !== env('APP_URL') . '/') {
            $bannerImg = $tempImg;
        }
    }
    if (empty($bannerImg)) {
        $bannerImg = url('assets/img/banner/banner-classroom.webp');
    }
@endphp

<!-- ==========================================================
     TOP ANNOUNCEMENT BAR
     ========================================================== -->
<div class="top-announcement-strip">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-6 text-center text-md-left">
                <span>
                    <span class="pulse-dot"></span>
                    <strong>Pan-India Career Workshop:</strong> Free Entry &amp; Booklet with 100% Job Guarantee
                </span>
            </div>
            <div class="col-lg-5 col-md-6 text-center text-md-right mt-1 mt-md-0">
                <span class="mr-3">
                    <i class="fas fa-headset mr-1 text-warning"></i> Helpline:
                    <a href="tel:{{ get_theme_setting('mobile') }}">{{ get_theme_setting('mobile') ?? '1800-345-8000' }}</a>
                </span>
                <span>
                    <a href="https://api.whatsapp.com/send?phone=91{{ get_theme_setting('mobile') }}&text=Hi%20ICA,%20I%20want%20to%20register%20for%20the%20Seminar%20Workshop" target="_blank" style="color:#25D366; font-weight:700;">
                        <i class="fab fa-whatsapp mr-1"></i> WhatsApp
                    </a>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- ==========================================================
     HEADER NAVIGATION SECTION
     ========================================================== -->
<header>
    <div id="main-menu" class="main-menu-container header-style-2">
        <div class="main-menu">
            <div class="container">
                <div class="navbar-default">
                    <div class="navbar-header float-left">
                        <a class="navbar-brand text-uppercase" href="javascript:void(0)">
                            <img src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills">
                        </a>
                    </div>

                    <!-- Nav links with Font Awesome Icons -->
                    <nav class="navbar-menu float-right">
                        <div class="nav-menu ul-li">
                            <ul>
                                <li><a href="#about"><i class="fas fa-info-circle mr-1 text-primary"></i> Highlights</a></li>
                                <li><a href="#usp"><i class="fas fa-chart-line mr-1 text-primary"></i> Market Jobs</a></li>
                                <li><a href="#booklet"><i class="fas fa-book-open mr-1 text-primary"></i> Free Booklet</a></li>
                                <li><a href="#recruiters"><i class="fas fa-building mr-1 text-primary"></i> Recruiters</a></li>
                                <li><a href="#certificate"><i class="fas fa-award mr-1 text-primary"></i> Certificates</a></li>
                                <li><a href="#faq"><i class="fas fa-question-circle mr-1 text-primary"></i> FAQs</a></li>
                                <li>
                                    <a href="#banner_lead_capture_form" class="header-cta-pill">
                                        <i class="fas fa-ticket-alt"></i> Apply Now
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </nav>

                    <div class="mobile-menu">
                        <div class="logo">
                            <a href="javascript:void(0)"><img src="{{ url('assets/img/logo/logo.png') }}" alt="Logo"></a>
                        </div>
                        <nav>
                            <ul>
                                <li><a href="#about"><i class="fas fa-info-circle mr-1"></i> Highlights</a></li>
                                <li><a href="#usp"><i class="fas fa-chart-line mr-1"></i> Market Jobs</a></li>
                                <li><a href="#booklet"><i class="fas fa-book-open mr-1"></i> Free Booklet</a></li>
                                <li><a href="#recruiters"><i class="fas fa-building mr-1"></i> Recruiters</a></li>
                                <li><a href="#certificate"><i class="fas fa-award mr-1"></i> Certificates</a></li>
                                <li><a href="#galleries"><i class="fas fa-images mr-1"></i> Campus</a></li>
                                <li><a href="#alumni"><i class="fas fa-comment-dots mr-1"></i> Testimonial</a></li>
                                <li><a href="#faq"><i class="fas fa-question-circle mr-1"></i> FAQs</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- ==========================================================
     HERO BANNER & LEAD CAPTURE FORM SECTION
     ========================================================== -->
<section id="breadcrumb" class="ad-page-banner relative-position backgroud-style" style="background-image: url('{{ $bannerImg }}');">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Banner Content -->
            <div class="col-lg-7 col-md-7">
                <div class="ad-banner-content">
                    <span class="hero-tag-badge">
                        <i class="fas fa-graduation-cap"></i> India's #1 Vocational Training Institute • {{ $foundationAge }}+ Years
                    </span>

                    <div class="ad-banner-title">
                        <h1>Climb Straight to Your <span>Dream Accounts Job</span></h1>
                    </div>

                    <div class="ad-banner-sub-title">
                        <h2>Secure Your Career With India’s 1st &amp; Only 100% Job Guarantee Courses in Accounts, Finance, Banking &amp; Taxation</h2>
                    </div>

                    <div class="ad-banner-description">
                        {!! (isset($contentMain) && !empty($contentMain->description)) ? $contentMain->description : "Attend our nationwide seminar &amp; workshop. Master live accounting simulations on TallyPrime, SAP &amp; GST, and secure guaranteed corporate placement." !!}
                    </div>

                    <!-- 4 Perk Badges -->
                    <div class="hero-perks-row">
                        <div class="hero-perk-badge">
                            <i class="fas fa-shield-alt"></i>
                            <span>100% Job Guarantee</span>
                        </div>
                        <div class="hero-perk-badge">
                            <i class="fas fa-award"></i>
                            <span>4 Recognized Certification</span>
                        </div>
                        <div class="hero-perk-badge">
                            <i class="fas fa-laptop-code"></i>
                            <span>90% Practical Simulated Learning</span>
                        </div>
                        <div class="hero-perk-badge">
                            <i class="fas fa-id-card-alt"></i>
                            <span>Anytime Job Card</span>
                        </div>
                    </div>

                    <!-- Social Proof Rating -->
                    <div class="hero-rating-strip">
                        <span class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </span>
                        <span>Rated <strong>4.9 / 5</strong> by <strong>600,000+ Alumni</strong> Placed Across India</span>
                    </div>
                </div>
            </div>

            <!-- Right Lead Capture Form -->
            <div class="col-lg-5 col-md-5 mt-4 mt-md-0">
                <div class="highlighted-content-wrapper text-center">
                    <div class="ad_banner_form_wrapeer">
                        <div class="register-fomr-title text-center">
                            <span class="form-header-badge">
                                <i class="fas fa-bolt"></i> FREE WORKSHOP REGISTRATION
                            </span>
                            <h3 class="bold-font"><span>Know your</span> Career Opportunity</h3>
                            <p class="form-header-subtitle">Reserve your seat &amp; collect your free workshop booklet</p>
                        </div>

                        <div class="register-form-area text-left">
                            <form id="banner_lead_capture_form" class="lead_form" action="{{ route('lam-page-form-submit') }}" method="POST">
                                @csrf
                                <div class="form_process">
                                    <!-- Step 1: Input Fields -->
                                    <div class="lead_steps step1 active">
                                        @csrf
                                        <!-- Full Name -->
                                        <div class="contact-info formFieldName">
                                            <span class="field-icon"><i class="fas fa-user"></i></span>
                                            <input id="formFieldName" name="name" type="text" placeholder="Enter Your Name" autocomplete="name" required>
                                        </div>

                                        <!-- Email -->
                                        <div class="contact-info formFieldEmail">
                                            <span class="field-icon"><i class="fas fa-envelope"></i></span>
                                            <input id="formFieldEmail" name="email" type="email" placeholder="Enter Your Email" autocomplete="email" required>
                                        </div>

                                        <!-- Mobile -->
                                        <div class="contact-info formFieldMobile">
                                            <span class="field-icon"><i class="fas fa-phone-alt"></i></span>
                                            <input id="formFieldMobile" name="mobile" type="number" placeholder="Enter 10-Digit Mobile" autocomplete="tel" min="6000000000" max="9999999999" required>
                                        </div>

                                        <!-- Pincode -->
                                        <div class="contact-info formFieldPincode">
                                            <span class="field-icon"><i class="fas fa-map-pin"></i></span>
                                            <input id="formFieldPincode" name="pincode" type="number" placeholder="Enter Address Pincode" min="100000" max="999999" autocomplete="postal-code" required>
                                        </div>

                                        <!-- Dynamic Centers -->
                                        @if(isset($_GET['city']))
                                            <div class="contact-info formFieldCenter">
                                                <span class="field-icon"><i class="fas fa-building"></i></span>
                                                <select class="center" name="center" required>
                                                    <option value="">Select Nearest Center</option>
                                                    @foreach(getCenterByCityId($_GET['city']) as $value)
                                                        <option value="{{ $value->name }}" data-id="{{ $value->id }}">{{ $value->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        @if(isset($_GET['state']))
                                            <div class="contact-info formFieldCenter">
                                                <span class="field-icon"><i class="fas fa-building"></i></span>
                                                <select class="center" name="center" required>
                                                    <option value="">Select Nearest Center</option>
                                                    @foreach(getCenterByStateId($_GET['state']) as $value)
                                                        <option value="{{ $value->name }}" data-id="{{ $value->id }}">{{ $value->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        @if(isset($_GET['bucket']))
                                            <div class="contact-info formFieldCenter">
                                                <span class="field-icon"><i class="fas fa-building"></i></span>
                                                <select class="center" name="center" required>
                                                    <option value="">Select Nearest Center</option>
                                                    @foreach(getCenterByBucket($_GET['bucket']) as $value)
                                                        <option value="{{ $value->name }}">{{ $value->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif

                                        @if(isset($center))
                                            <input type="hidden" name="center" value="{{ (isset($center)) ? $center : '' }}">
                                        @endif

                                        <input type="hidden" name="course_id" value="">
                                        <input type="hidden" name="brochure_id" value="">

                                        <!-- School / College Name -->
                                        <div class="contact-info formFieldInstitute">
                                            <span class="field-icon"><i class="fas fa-university"></i></span>
                                            <input id="formFieldInstitute" name="institute" type="text" placeholder="Enter school / college name" autocomplete="organization">
                                        </div>

                                        <!-- Highest Qualification -->
                                        <div class="contact-info formFielQualification">
                                            <span class="field-icon"><i class="fas fa-graduation-cap"></i></span>
                                            <select name="qualification" id="formFielQualification" class="form-control">
                                                <option value="">Highest Qualification</option>
                                                <option class="form-select-option" value="Class XI">Class XI</option>
                                                <option class="form-select-option" value="Class XII">Class XII</option>
                                                <option class="form-select-option" value="B.Com">B.Com</option>
                                                <option class="form-select-option" value="B.Sc">B.Sc</option>
                                                <option class="form-select-option" value="BA">BA</option>
                                                <option class="form-select-option" value="BBA">BBA</option>
                                                <option class="form-select-option" value="M.Com">M.Com</option>
                                                <option class="form-select-option" value="M.Sc">M.Sc</option>
                                                <option class="form-select-option" value="MA">MA</option>
                                                <option class="form-select-option" value="MBA">MBA</option>
                                                <option class="form-select-option" value="Others">Others</option>
                                            </select>
                                        </div>

                                        <!-- Disclaimers (Non-distorting checkboxes) -->
                                        <div class="form-group disclaimer text-left">
                                            <p>
                                                <input type="checkbox" id="whatsapp_consent" checked>
                                                <label for="whatsapp_consent" style="margin:0; cursor:pointer;">
                                                    I agree to receive updates on <i class="fab fa-whatsapp text-success" style="font-size:13px;"></i> WhatsApp.
                                                </label>
                                            </p>
                                            <p>
                                                <input type="checkbox" id="policy_consent" checked>
                                                <label for="policy_consent" style="margin:0; cursor:pointer;">
                                                    I agree to <a href="/privacy-policy" target="_blank" style="color:#1e5de3; text-decoration:underline;">Privacy Policy</a> &amp; overriding DNC/NDNC request for Call/SMS.
                                                </label>
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Step 2: OTP Verification -->
                                    <div class="lead_steps step2">
                                        <div class="otp-content">
                                            <h4 class="otp-heading"><i class="fas fa-shield-alt text-primary mr-1"></i> OTP Verification</h4>
                                            <p class="message">
                                                Enter the OTP received at +91 XXXXXX<span class="lastDigit"></span>
                                                <span class="changeGivenNumber">(Change)</span>
                                            </p>
                                            <p class="response_status" style="color: #000; font-size:12.5px;"></p>
                                        </div>
                                        <div class="contact-info" style="border: 1.5px solid #d1d5db; border-radius: 8px;">
                                            <span class="field-icon"><i class="fas fa-key"></i></span>
                                            <input class="verify_otp" name="verify_otp" type="text" placeholder="• • • •" autocomplete="one-time-code" maxlength="6">
                                        </div>
                                        <div class="otp-content">
                                            <p class="message mt-2">
                                                Didn't receive OTP?
                                                <span class="countdown_label">Resend in <span class="countdown font-weight-bold text-primary">59</span> sec</span>
                                                <a class="resendOtp display-none font-weight-bold text-primary" href="javascript:void(0)">Resend OTP</a>
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="nws-button text-center white text-capitalize">
                                        <button class="submit_classroom_lead_generation_form form_step_1" type="submit" disabled>
                                            <span>Apply Now</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </button>
                                        <img src="{{ url('/assets/images/loader.gif') }}" style="width: 42px; display:none; margin: 10px auto;" class="checkout_loader" alt="Loading...">
                                    </div>

                                    <!-- Mandatory Hidden Tracking Fields -->
                                    <input type="hidden" class="formFieldOtpResponse" value="">
                                    <input type="hidden" class="lead_id" name="lead_id" value="">
                                    <input type="hidden" name="utm_campaign" value="{{ getUtmCampaign(isset($contentMain->utm_campaign) ? $contentMain->utm_campaign : null) }}">
                                    <input type="hidden" name="utm_source" value="Seminar">
                                    <input type="hidden" name="lead_type" value="{{ getCommunicationMedium(isset($contentMain->lead_type) ? $contentMain->lead_type : null) }}">
                                    <input type="hidden" name="utm_term" value="{{ (isset($_GET['utm_term'])) ? $_GET['utm_term'] : '' }}">
                                    <input type="hidden" name="utm_device" value="{{ (isset($_GET['utm_device'])) ? $_GET['utm_device'] : '' }}">
                                    <input type="hidden" name="utm_adgroup" value="{{ (isset($_GET['utm_adgroup'])) ? $_GET['utm_adgroup'] : '' }}">
                                    <input type="hidden" name="utm_content" value="{{ (isset($_GET['utm_content'])) ? $_GET['utm_content'] : '' }}">
                                    <input type="hidden" name="utm_creative" value="{{ (isset($_GET['utm_creative'])) ? $_GET['utm_creative'] : '' }}">
                                    <input type="hidden" name="utm_adset" value="{{ (isset($_GET['utm_adset'])) ? $_GET['utm_adset'] : '' }}">
                                    <input type="hidden" name="store_area" value="{{ isset($contentMain->store_area) ? $contentMain->store_area : '1' }}">
                                    <input type="hidden" name="ref_code" value="{{ (isset($_GET['ref'])) ? $_GET['ref'] : '' }}">
                                    <input type="hidden" name="gclid" value="{{ (isset($_GET['gclid'])) ? $_GET['gclid'] : '' }}">
                                    <input type="hidden" name="fbclid" value="{{ (isset($_GET['fbclid'])) ? $_GET['fbclid'] : '' }}">
                                    <input type="hidden" name="whatsapp_campaign_name" value="{{ isset($contentMain->whatsapp_campaign_name) ? $contentMain->whatsapp_campaign_name : null }}">
                                    <input type="hidden" name="whatsapp_batch_name" value="{{ isset($contentMain->whatsapp_batch_name) ? $contentMain->whatsapp_batch_name : null }}">
                                    <input type="hidden" name="whatsapp_template_name" value="{{ isset($contentMain->whatsapp_template_name) ? $contentMain->whatsapp_template_name : null }}">
                                    <input type="hidden" name="email_template" value="{{ isset($contentMain->email_template) ? $contentMain->email_template : null }}">
                                    <input type="hidden" name="source_url" value="{{ url()->current() }}">
                                    {{ csrf_field() }}

                                    <div class="form-trust-footnote">
                                        <i class="fas fa-lock"></i>
                                        <span>100% Privacy Protected • Official ICA Edu Skills Portal</span>
                                    </div>
                                </div>

                                <!-- Success Message -->
                                <div class="form_success" style="display:none">
                                    <div class="form-success-content">
                                        <span class="success-icon">
                                            <i class="fas fa-check"></i>
                                        </span>
                                        <h4>Thank You! Application Submitted Successfully</h4>
                                        <p class="text-muted mt-2" style="font-size:13px;">Our career advisor will get in touch with your workshop schedule &amp; booklet access shortly.</p>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     MARKET OPPORTUNITIES & STATS SECTION (#usp)
     ========================================================== -->
<section id="usp" class="market-stats-section">
    <div class="container">
        <div class="section-header-modern">
            <span class="section-badge-pill"><i class="fas fa-chart-line"></i> High Market Demand</span>
            <h2>Current Job Openings In <span>Accounts &amp; Finance</span></h2>
            <p>Every business, corporation, and institution requires trained accountants. Explore real-time career opportunities waiting for you.</p>
        </div>

        <div class="row">
            <!-- Stat 1: Naukri -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="stat-counter-card">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter-count bold-font">53260</span><span>+</span>
                    </div>
                    <p class="stat-label">Jobs on Naukri.com</p>
                </div>
            </div>

            <!-- Stat 2: LinkedIn -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="stat-counter-card">
                    <div class="stat-icon-wrapper">
                        <i class="fab fa-linkedin-in"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter-count bold-font">37642</span><span>+</span>
                    </div>
                    <p class="stat-label">Jobs on LinkedIn</p>
                </div>
            </div>

            <!-- Stat 3: TimesJobs -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="stat-counter-card">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-search-dollar"></i>
                    </div>
                    <div class="stat-number">
                        <span class="counter-count bold-font">13194</span><span>+</span>
                    </div>
                    <p class="stat-label">Jobs on TimesJobs</p>
                </div>
            </div>

            <!-- Stat 4: Average Salary -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="stat-counter-card">
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-number">
                        <span>₹</span><span class="counter-count bold-font">20000</span><span>/mo</span>
                    </div>
                    <p class="stat-label">Average Starting Salary</p>
                </div>
            </div>
        </div>

        <!-- Trust Metrics Banner -->
        <div class="trust-metrics-strip">
            <div class="trust-metric-box">
                <div class="trust-metric-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div>
                    <h4>600,000+</h4>
                    <p>Students Trained Across India</p>
                </div>
            </div>

            <div class="trust-metric-box">
                <div class="trust-metric-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <div>
                    <h4>70,000+</h4>
                    <p>Corporate Hiring Partners</p>
                </div>
            </div>

            <div class="trust-metric-box">
                <div class="trust-metric-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                    <h4>30+ Centers</h4>
                    <p>Pan-India Campus Network</p>
                </div>
            </div>

            <div class="trust-metric-box">
                <div class="trust-metric-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h4>100% Commitment</h4>
                    <p>Guaranteed Placement Agreement</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     BOOKLET & QR CODE SPECIAL SHOWCASE (#booklet)
     ========================================================== -->
<section id="booklet" class="booklet-feature-section">
    <div class="container">
        <div class="booklet-container-card">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <span class="booklet-badge">
                        <i class="fas fa-gift"></i> FLAGSHIP COURSE
                    </span>
                    <h3>Certified Industrial Accountant (CIA)</h3>
                    <p class="booklet-intro-p">
                        Our flagship NSDC-certified accounting course takes you from the basics to job-ready, backed by a <strong>100% job guarantee.</strong> Register for the seminar to get the CIA booklet and your QR code.
                    </p>

                    <ul class="booklet-bullets">
                        <li class="booklet-bullet-item">
                            <div class="bullet-icon">
                                <i class="fas fa-map-signs"></i>
                            </div>
                            <div class="bullet-content">
                                <strong>Job-Ready in 12 Months</strong>
                                <p>Modules on accounts, TallyPrime, GST, and Direct Tax, internship included.</p>
                            </div>
                        </li>

                        <li class="booklet-bullet-item">
                            <div class="bullet-icon">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="bullet-content">
                                <strong>No Experience Needed</strong>
                                <p>Open to 12th-pass students and graduates, with no accounting background required.</p>
                            </div>
                        </li>

                        <li class="booklet-bullet-item">
                            <div class="bullet-icon">
                                <i class="fas fa-file-invoice"></i>
                            </div>
                            <div class="bullet-content">
                                <strong>Practice on Simulation Software</strong>
                                <p>Real-life balance sheets, live GST portal simulations, and corporate TDS scenarios.</p>
                            </div>
                        </li>

                        <li class="booklet-bullet-item">
                            <div class="bullet-icon">
                                <i class="fas fa-tags"></i>
                            </div>
                            <div class="bullet-content">
                                <strong>Built for Placement</strong>
                                <p>Group discussions, mock interviews, resume design, and an Anytime Job Card for lifetime placement support.</p>
                            </div>
                        </li>
                    </ul>

                    <div>
                        <a href="#banner_lead_capture_form" class="btn-gold-action">
                            <i class="fas fa-check-circle"></i> Claim Your Free Booklet &amp; Seat
                        </a>
                    </div>
                </div>

                <div class="col-lg-5 mt-4 mt-lg-0">
                    <div class="qr-showcase-box">
                        <div class="qr-card-white">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h4>Instant QR Code Verification</h4>
                        <p>Scan to verify workshop entry pass, access LMS demo modules, and download the digital course curriculum.</p>
                        <a href="#banner_lead_capture_form" class="btn-outline-action" style="font-size:13px; padding:10px 22px;">
                            <i class="fas fa-download mr-1"></i> Register to Unlock
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     KEY HIGHLIGHTS & PREFERRED MODULES SECTION (#about)
     ========================================================== -->
<section id="about" class="highlights-section-modern">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left Side: Visual Image -->
            <div class="col-lg-5 mb-4 mb-lg-0 text-center">
                <img src="https://www.icajobguarantee.com/assets/img/left-image.png" alt="Key Highlights" class="highlights-left-img">
            </div>

            <!-- Right Side: 6 Best Preferred Modules -->
            <div class="col-lg-7">
                <div class="section-header-modern text-left mb-4">
                    <span class="section-badge-pill"><i class="fas fa-check-circle"></i> Key Highlights</span>
                    <h2>Best Preferred <span>Modules</span></h2>
                    <p>Curated by industry leaders to deliver the exact skill set corporate recruiters are looking for.</p>
                </div>

                <div class="row">
                    <!-- Highlight 1 -->
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="key-highlight-card">
                            <div class="highlight-icon-wrap">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h5>100% Job Guarantee</h5>
                            <p>Assured corporate placement on legal stamp agreement.</p>
                        </div>
                    </div>

                    <!-- Highlight 2 -->
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="key-highlight-card">
                            <div class="highlight-icon-wrap">
                                <i class="fas fa-award"></i>
                            </div>
                            <h5>4 Certification</h5>
                            <p>Recognized diplomas from ICA, SAP, and Microsoft.</p>
                        </div>
                    </div>

                    <!-- Highlight 3 -->
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="key-highlight-card">
                            <div class="highlight-icon-wrap">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h5>Interactive E-Classes</h5>
                            <p>Classroom learning combined with LMS digital modules.</p>
                        </div>
                    </div>

                    <!-- Highlight 4 -->
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="key-highlight-card">
                            <div class="highlight-icon-wrap">
                                <i class="fas fa-id-card-alt"></i>
                            </div>
                            <h5>Anytime Job Card</h5>
                            <p>Lifetime placement support for job switches or upgrades.</p>
                        </div>
                    </div>

                    <!-- Highlight 5 -->
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="key-highlight-card">
                            <div class="highlight-icon-wrap">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <h5>Mock Interviews</h5>
                            <p>Corporate grooming, resume building &amp; HR sessions.</p>
                        </div>
                    </div>

                    <!-- Highlight 6 -->
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="key-highlight-card">
                            <div class="highlight-icon-wrap">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <h5>90% Practical Training</h5>
                            <p>10% Theory + 90% real accounting books &amp; GST data.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Software Covered Strip -->
        <div class="tools-strip-pillbox">
            <h4><i class="fas fa-tools text-primary mr-2"></i> Leading Accounting &amp; Taxation Software Covered</h4>
            <div class="tools-pills-row">
                <span class="tool-badge-pill"><i class="fas fa-desktop"></i> TallyPrime 4.0</span>
                <span class="tool-badge-pill"><i class="fas fa-network-wired"></i> SAP S/4HANA (FICO)</span>
                <span class="tool-badge-pill"><i class="fas fa-table"></i> Advanced MS Excel &amp; MIS</span>
                <span class="tool-badge-pill"><i class="fas fa-percentage"></i> GST Return Filing (Online Portal)</span>
                <span class="tool-badge-pill"><i class="fas fa-receipt"></i> Direct Tax &amp; TDS</span>
                <span class="tool-badge-pill"><i class="fas fa-cloud"></i> Zoho Books &amp; Cloud ERP</span>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     RECRUITERS SECTION (#recruiters)
     ========================================================== -->
<section id="recruiters" class="recruiters-section-modern">
    <div class="container text-center">
        <div class="section-header-modern">
            <span class="section-badge-pill"><i class="fas fa-building"></i> Student Placement</span>
            <h2>Our Alumni <span>Work At</span></h2>
            <p>Our students are placed across leading multinational corporations, Big 4 audit firms, and thriving commercial enterprises.</p>
        </div>

        <div class="row">
            @foreach(getRecruiters() as $value)
                <div class="col-lg-2 col-md-3 col-6">
                    <div class="placement-grid-box">
                        <img src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : 'https://dummyimage.com/140x140' }}" alt="Recruiter">
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================
     CERTIFICATES SECTION (#certificate)
     ========================================================== -->
<section id="certificate" class="certification-section-modern">
    <div class="container">
        <div class="section-header-modern">
            <span class="section-badge-pill"><i class="fas fa-award"></i> Certification</span>
            <h2>Issued <span>Certificates</span></h2>
            <p>Earn industry-recognized certifications that validate your practical capabilities to top employers.</p>
        </div>

        <div class="row">
            <!-- Cert 1: CIA Plus -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="certificate-card-frame">
                    <div class="cert-image-holder">
                        <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/CIA-Plus-Certificate.webp" alt="Certified Industrial Accountant">
                        <div class="cert-zoom-btn">
                            <a href="https://www.icajobguarantee.com/public/upload/2023-08-23/CIA-Plus-Certificate.webp" data-lightbox="cert-gallery" title="CIA Plus Certification">
                                <i class="fas fa-search-plus"></i>
                            </a>
                        </div>
                    </div>
                    <div class="cert-text-body">
                        <span class="cert-tag-pill"><i class="fas fa-star"></i> Flagship</span>
                        <h5>CIA Plus Certification</h5>
                        <p>Certified Industrial Accountant comprehensive diploma.</p>
                    </div>
                </div>
            </div>

            <!-- Cert 2: SAP -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="certificate-card-frame">
                    <div class="cert-image-holder">
                        <img src="https://www.icajobguarantee.com/public/upload/2023-05-12/sap-certificate.png" alt="SAP S/4HANA Certificate">
                        <div class="cert-zoom-btn">
                            <a href="https://www.icajobguarantee.com/public/upload/2023-05-12/sap-certificate.png" data-lightbox="cert-gallery" title="SAP S/4HANA Certification">
                                <i class="fas fa-search-plus"></i>
                            </a>
                        </div>
                    </div>
                    <div class="cert-text-body">
                        <span class="cert-tag-pill"><i class="fas fa-network-wired"></i> Enterprise</span>
                        <h5>SAP S/4HANA Finance</h5>
                        <p>Official SAP module completion certificate.</p>
                    </div>
                </div>
            </div>

            <!-- Cert 3: Microsoft Office -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="certificate-card-frame">
                    <div class="cert-image-holder">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-05-24/ms-office-course-certification.webp" alt="Microsoft Office Specialist">
                        <div class="cert-zoom-btn">
                            <a href="https://www.icajobguarantee.com/public/upload/2024-05-24/ms-office-course-certification.webp" data-lightbox="cert-gallery" title="Microsoft Office Specialist">
                                <i class="fas fa-search-plus"></i>
                            </a>
                        </div>
                    </div>
                    <div class="cert-text-body">
                        <span class="cert-tag-pill"><i class="fas fa-table"></i> Analytics</span>
                        <h5>Microsoft Office Specialist</h5>
                        <p>Advanced Excel, VLOOKUP, Pivot Tables, and MIS analytics.</p>
                    </div>
                </div>
            </div>

            <!-- Cert 4: Zoho Books -->
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="certificate-card-frame">
                    <div class="cert-image-holder">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-09-23/zoho-books-certification.webp" alt="Zoho Books Certificate">
                        <div class="cert-zoom-btn">
                            <a href="https://www.icajobguarantee.com/public/upload/2024-09-23/zoho-books-certification.webp" data-lightbox="cert-gallery" title="Zoho Books Certification">
                                <i class="fas fa-search-plus"></i>
                            </a>
                        </div>
                    </div>
                    <div class="cert-text-body">
                        <span class="cert-tag-pill"><i class="fas fa-cloud"></i> Cloud ERP</span>
                        <h5>Zoho Books Partner</h5>
                        <p>Cloud accounting and automated invoice management.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     CLASSROOM VIEWS & GALLERY (#galleries)
     ========================================================== -->
<section id="galleries" class="galleries-section-modern">
    <div class="container">
        <div class="section-header-modern">
            <span class="section-badge-pill"><i class="fas fa-images"></i> Galleries</span>
            <h2>Classroom <span>Views</span></h2>
            <p>Experience our state-of-the-art computer labs, corporate mock-up rooms, and interactive learning infrastructure.</p>
        </div>

        <div class="gallery-masonry-grid">
            @foreach(getGallery() as $key => $gallery)
                <div class="gallery-photo-card">
                    <img src="{{ getSizedImage('', $gallery->image_id) }}" alt="Classroom View">
                    <div class="gallery-card-overlay">
                        <a href="{{ getSizedImage('', $gallery->image_id) }}" data-lightbox="roadtrip" title="Classroom View">
                            <i class="fas fa-search-plus"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================
     TESTIMONIALS SECTION (#alumni)
     ========================================================== -->
<section id="alumni" class="testimonials-section-modern">
    <div class="container">
        <div class="section-header-modern">
            <span class="section-badge-pill"><i class="fas fa-comment-dots"></i> Testimonial</span>
            <h2>Student <span>Speaks</span></h2>
            <p>Real stories of students who transformed their careers through ICA Edu Skills training and placement drives.</p>
        </div>

        <div class="row">
            @foreach(getTestimonials(null,null,9) as $testimonial)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="alumni-card-box">
                        <div class="alumni-card-header">
                            <div class="alumni-stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <i class="fas fa-quote-right alumni-quote-mark"></i>
                        </div>

                        <div class="alumni-quote-text">
                            {!! $testimonial->comment !!}
                        </div>

                        <div class="alumni-footer-profile">
                            <img src="{{ (($testimonial->featured_image)) ? getSizedImage('', $testimonial->featured_image) : 'https://dummyimage.com/140x140' }}" alt="{{ $testimonial->name }}" class="alumni-avatar">
                            <div class="alumni-details">
                                <h5>{{ $testimonial->name }}</h5>
                                <p>{{ $testimonial->dasignation }}</p>
                            </div>
                            @if(isset($testimonial->placed_at) && getRecruterById($testimonial->placed_at))
                                <div class="alumni-company-logo">
                                    <img src="{{ isset(getRecruterById($testimonial->placed_at)->featured_image) ? getSizedImage('', getRecruterById($testimonial->placed_at)->featured_image) : '' }}" alt="Placed at">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================================
     FREQUENTLY ASKED QUESTIONS SECTION (#faq)
     ========================================================== -->
<section id="faq" class="faq-section-modern">
    <div class="container">
        <div class="section-header-modern">
            <span class="section-badge-pill"><i class="fas fa-question-circle"></i> FAQs</span>
            <h2>Frequently Asked <span>Questions</span></h2>
            <p>Get quick answers to all your questions about the workshop, curriculum, and placement assurance.</p>
        </div>

        <div class="faq-items-list">
            <!-- FAQ 1 -->
            <div class="faq-single-row active">
                <button class="faq-toggle-trigger" type="button" onclick="toggleFaqRow(this)">
                    <span><i class="fas fa-question-circle text-primary mr-2"></i> Who is eligible to attend this seminar and workshop?</span>
                    <span class="faq-arrow-circle"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="faq-expandable-content" style="display:block;">
                    Students from Class 12th, B.Com, BBA, BA, B.Sc, M.Com, MBA, or fresh graduates looking for a job-ready career in Accounting, GST, and Finance are eligible. No prior advanced accounting experience is required.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="faq-single-row">
                <button class="faq-toggle-trigger" type="button" onclick="toggleFaqRow(this)">
                    <span><i class="fas fa-shield-alt text-primary mr-2"></i> How does the 100% Job Guarantee work?</span>
                    <span class="faq-arrow-circle"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="faq-expandable-content">
                    ICA provides written placement assurance. Upon completing your modules, live projects, and mock interviews, our dedicated placement cell arranges interviews with top recruiters until you receive an official offer letter.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="faq-single-row">
                <button class="faq-toggle-trigger" type="button" onclick="toggleFaqRow(this)">
                    <span><i class="fas fa-book-open text-primary mr-2"></i> How will I receive the Seminar Booklet and QR Code?</span>
                    <span class="faq-arrow-circle"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="faq-expandable-content">
                    After submitting the form, you will receive an instant WhatsApp confirmation. You can collect your physical booklet at the center seminar, and scan your QR code to unlock digital quizzes and video masterclasses.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="faq-single-row">
                <button class="faq-toggle-trigger" type="button" onclick="toggleFaqRow(this)">
                    <span><i class="fas fa-id-card-alt text-primary mr-2"></i> What is the Anytime Job Card facility?</span>
                    <span class="faq-arrow-circle"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="faq-expandable-content">
                    The Anytime Job Card is a lifetime placement pass. Whenever you want to switch companies, relocate to another city, or advance your career to a senior position, you can re-activate your job card for fresh interviews.
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="faq-single-row">
                <button class="faq-toggle-trigger" type="button" onclick="toggleFaqRow(this)">
                    <span><i class="fas fa-award text-primary mr-2"></i> Which certifications are awarded?</span>
                    <span class="faq-arrow-circle"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="faq-expandable-content">
                    You receive 4 Certification including ICA’s flagship CIA Plus Certificate, official SAP S/4HANA authorization, Microsoft Office Specialist certificate, and Zoho Books partner certification.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     BOTTOM CALL TO ACTION BANNER
     ========================================================== -->
<section class="bottom-cta-banner">
    <div class="container">
        <div class="bottom-cta-box">
            <span class="form-header-badge" style="background:rgba(251,191,36,0.18); color:#fbbf24; margin-bottom:12px;">
                <i class="fas fa-bolt"></i> LIMITED SEATS REMAINING
            </span>
            <h2>Take Your First Step Towards A Guaranteed Finance Career</h2>
            <p>Join 600,000+ graduates who built successful careers with ICA Edu Skills. Reserve your free seat and collect your seminar booklet today.</p>
            <div class="bottom-cta-btns">
                <a href="#banner_lead_capture_form" class="btn-gold-action">
                    <i class="fas fa-ticket-alt"></i> Reserve Your Free Seat Now
                </a>
                <a href="tel:{{ get_theme_setting('mobile') }}" class="btn-outline-action">
                    <i class="fas fa-phone-alt"></i> Call Career Advisor
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==========================================================
     MOBILE FIXED BOTTOM ACTION BAR
     ========================================================== -->
<div class="mobile-bottom-fixed-bar">
    <div class="mobile-bottom-bar-inner">
        <a href="tel:{{ get_theme_setting('mobile') }}" class="btn-mob-quick">
            <i class="fas fa-phone-alt text-primary"></i> Call
        </a>
        <a href="https://api.whatsapp.com/send?phone=91{{ get_theme_setting('mobile') }}&text=Hi%20ICA,%20I%20want%20to%20register%20for%20the%20Seminar%20Workshop" target="_blank" class="btn-mob-quick" style="color:#25D366;">
            <i class="fab fa-whatsapp"></i> Chat
        </a>
        <a href="#banner_lead_capture_form" class="btn-mob-apply">
            <i class="fas fa-bolt"></i> Register Now
        </a>
    </div>
</div>

<script>
    // FAQ Accordion Toggle
    function toggleFaqRow(btn) {
        var row = btn.closest('.faq-single-row');
        var wasActive = row.classList.contains('active');
        
        var allRows = document.querySelectorAll('.faq-single-row');
        allRows.forEach(function(r) {
            r.classList.remove('active');
            var content = r.querySelector('.faq-expandable-content');
            if (content) content.style.display = 'none';
        });

        if (!wasActive) {
            row.classList.add('active');
            var content = row.querySelector('.faq-expandable-content');
            if (content) content.style.display = 'block';
        }
    }

    // Smooth Anchor Scrolling
    document.addEventListener("DOMContentLoaded", function() {
        var anchorLinks = document.querySelectorAll('a[href^="#"]');
        anchorLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                var targetId = this.getAttribute('href');
                if (targetId && targetId !== '#') {
                    var targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        e.preventDefault();
                        var headerHeight = 75;
                        var elementPosition = targetElement.getBoundingClientRect().top;
                        var offsetPosition = elementPosition + window.pageYOffset - headerHeight;
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: "smooth"
                        });
                    }
                }
            });
        });
    });
</script>
@endsection