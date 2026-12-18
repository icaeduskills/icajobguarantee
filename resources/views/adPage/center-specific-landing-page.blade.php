<!DOCTYPE html>
<html lang="zxx">
<head>
    <!-- favicon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <!-- theme meta -->
    <title>
        {{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}
    </title>
    <meta name="description" content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
    <link rel="canonical" href="{{url()->current()}}" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}">
    <meta name="robots" content="{{ isset($contentMain->robots) ? $contentMain->robots : '' }}" />
    <meta name="google-site-verification" content="_Is7-guFC312LQs0E9yYfc90B7NW6Dx--HQZrLtBeLs" />
    <!-- Google Tag Manager -->
    <script>
		(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-MS3B79K');
	</script>
    <!-- End Google Tag Manager -->

    <!-- google font css -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&display=swap" rel="stylesheet" />

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/font-awesome/v6/brands.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/font-awesome/v6/solid.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/font-awesome/v6/fontawesome.css') }}" />

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/css/lightgallery-bundle.min.css" />
    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="https://www.icajobguarantee.com/assets/css/responsive.css" rel="stylesheet">
    <link href="{{ url('assets/frontend/tallyprime-course/css/main.css') }}" rel="stylesheet" />
    @php $centerObj = getCenter('name', $center); @endphp
</head>
<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript>
	<iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MS3B79K" height="0" width="0" style="display:none;visibility:hidden"></iframe>
	</noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- Top Header Ribbon -->
    <div class="top-header-ribbon">
        <style>
            .top-header-ribbon {
                background: linear-gradient(90deg, #060058 0%, #0056b3 100%);
                color: #ffffff;
                padding: 8px 0;
                font-size: 13.5px;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            }
            .top-header-ribbon a {
                color: #ffffff;
                text-decoration: none;
                transition: opacity 0.2s ease;
            }
            .top-header-ribbon a:hover {
                color: #ffd700;
                text-decoration: none;
            }
            .top-header-ribbon .top-ribbon-item {
                display: inline-flex;
                align-items: center;
                margin-right: 24px;
            }
            .top-header-ribbon .top-ribbon-item:last-child {
                margin-right: 0;
            }
            .top-header-ribbon .top-ribbon-item i {
                font-size: 13px;
                color: #ffd700;
                margin-right: 6px;
            }
            @media (max-width: 767px) {
                .top-header-ribbon .top-right-info {
                    display: none;
                }
                .top-header-ribbon .top-left-info {
                    width: 100%;
                    text-align: center;
                    justify-content: center;
                }
            }
        </style>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8 col-12">
                    <div class="top-left-info d-flex align-items-center flex-wrap">
                        <div class="top-ribbon-item">
                            
                        </div>
                        <div class="top-ribbon-item">
                           
                        </div>
                    </div>
                </div>
                <div class="col-md-4 d-none d-md-block text-end">
                    <div class="top-right-info">
                        @if(isset($centerObj->name) && $centerObj->name)
                            <span class="fw-bold text-white"><i class="fas fa-map-marker-alt" style="color: #ffd700; margin-right: 4px;"></i> ICA EDU SKILLS | {{ $centerObj->name }}</span>
                        @else
                            <span class="fw-bold text-white"><i class="fas fa-award" style="color: #ffd700; margin-right: 4px;"></i> India's #1 Training Institute</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Work By Soumen -->
    <header class="custom-header-style shadow-sm">
        <div id="main-menu" class="main-menu-container header-style-2 landing-menu">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container">
                    <a class="navbar-brand" href="#"><img src="{{ url('assets/images/logo.png') }}"
                            alt="ICA Edu Skills"></a>
                    <button class="navbar-toggler" type="button" data-toggle="collapse"
                        data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                        <div class="navbar-nav ml-auto">
                            <a class="nav-link active" href="#home">Home</a>
                            <a class="nav-link" href="#placements">Placements</a>
                            <a class="nav-link" href="#syllabus">Syllabus</a>
                            <a class="nav-link" href="#certification">Certification</a>
                            <a class="nav-link" href="#contact">Contact</a>
                            <a class="nav-link" href="#faq">FAQs</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>
    
    <div class="main-banner" id="home"
        style="background-image: url({{ url('assets/frontend/tallyprime-course/img/landing-img-wrapper.png') }});">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-xl-7">
                    <h1 class="mb-4 banner-heading">Accounting Course With<br><span>100% Job Guarantee</span></h1>
                    <p class="banner-sub-heading">10 Simulation Software · 4 Certifications · Paid Internship · Any Time
                        Job Card</p>

                    <div class="info-banner mt-4">
                        <div class="info-item">6–18 Months</div>
                        <div class="info-item">10+2 / Graduate</div>
                        <div class="info-item">100+ Centres</div>
                        <div class="info-item">Beginner Friendly</div>
                    </div>

                </div>
                <div class="col-md-5">
                    <div class="highlighted-content-wrapper text-center">
                        <div class="ad_banner_form_wrapeer bg-white">
                            <div class="register-fomr-title text-center">
                                <h3 class="bold-font" style="font-size: 23px!important;"><span> Start Your </span><br />
                                    Accounting Career Today </h3>
                                <p style="color: #222!important;" class="bold-font">Learn from experts, gain practical
                                    industry knowledge, and prepare yourself for rewarding career in Accounts &
                                    Taxation.</p>
                            </div>
                            <div class="register-form-area text-left">
                                <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}"
                                    method="POST">
                                    <div class="form_process">
                                        <div class="lead_steps step1 active">
                                            @include('common.leadCaptureFormField')
                                            <div class="form-group disclaimer text-left">
                                                <p style="margin:0">
                                                    <input
                                                        style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                        type="checkbox" class="" checked=""> I agree to receive updates
                                                    on <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp.
                                                </p>
                                                <p>
                                                    <input
                                                        style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                        type="checkbox" class="" checked=""> I agree to <a
                                                        href="/privacy-policy" target="_blank">Privacy Policy</a> &amp;
                                                    overriding DNC/NDNC request for Call/SMS.
                                                </p>
                                            </div>
                                        </div>
                                        @include('common.leadCaptureFormOtpField')
                                    </div>
                                    <div class="form_success" style="display:none">
                                        <div class="form-success-content">
                                            <span class="success-icon"> <i class="fas fa-check"></i> </span>
                                            <h4> Thank You! Your Application Submitted Successfully </h4>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="section-number">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="number-bar"
                        style="background-image: url({{ url('assets/frontend/yuva-pratibha-scholarship/images/number-bg.png') }});">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <h2>27 Years</h2>
                                <h6>Academic Excellence</h6>
                            </div>
                            <div class="stat-item">
                                <h2>600K+</h2>
                                <h6>Students Trained</h6>
                            </div>
                            <div class="stat-item">
                                <h2>70K+</h2>
                                <h6>Registered Employers</h6>
                            </div>
                            <div class="stat-item">
                                <h2>100+</h2>
                                <h6>Centers</h6>
                            </div>
                            <div class="stat-item">
                                <h2>30</h2>
                                <h6>Placement Offices</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@if(isset($centerObj))
    <section class="section-lectures-wrapper center_insights" id="syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="{{ url('assets/frontend/tallyprime-course/img/accounting-courses.png') }}" alt=""
                        class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>ICA EDU SKILLS | {{ $centerObj->name }}</h2>
                    <h4>{{ $centerObj->excerpt }}</h4>
                    <ul>
                        <li>Eligibility: 10+2/Graduate</li>
                        <li>Course Type: Job Guarantee</li>
                        <li>Delivery Mode: Classroom Training</li>
                        <li>Modules: 18</li>
                        <li>Duration: 6-18 Months</li>
                        <li>Doubt Clearing Session: Yes</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>
@endif
    <section class="section-career-wrapper" id="placements">
        <div class="container">
            <div class="row justify-content-center text-center mb-4">
                <div class="col-lg-8">
                    <h2 class="mb-5">Our Students. Real Jobs. Real Companies.</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/sulekha-pilodiya.png')}}" alt="" class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Sulekha Pilodiya</h4>
                            <h5>Placed At: HDB Financial Services</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/susmita-biswal.png')}}" alt="" class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Susmita Biswal</h4>
                            <h5>Placed At: MIMSYS Technologies Pvt. Ltd.</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/ankan-bandyopadhyay.png')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Ankan Bandyopadhyay</h4>
                            <h5>Placed At: EMC Ltd.</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/priya-kadam.png')}}" alt="" class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Priya Kadam</h4>
                            <h5>Placed At: Sureprep India Pvt. Ltd.</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/divya-tiwari.png')}}" alt="" class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Divya Tiwari</h4>
                            <h5>Placed At: Concentrix Daksh India Services Pvt. Ltd.</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/vivek-kumar-singh.png')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Vivek Kumar Singh</h4>
                            <h5>Placed At: Lupin Ltd.</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/dipali-andure.png')}}" alt="" class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Dipali Andure</h4>
                            <h5>Placed At: Reval Analytics Pvt. Ltd.</h5>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="careers-wrapper">
                        <div class="career-icon">
                            <img src="{{ url('/assets/img/placements/sujit-kumar-routh.png')}}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="career-content">
                            <h4>Sujit Kumar Routh</h4>
                            <h5>Placed At: Bandhan Bank</h5>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="section-lectures-wrapper" id="syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="{{ url('assets/frontend/tallyprime-course/img/accounting-courses.png') }}" alt=""
                        class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>Certified Industrial Accountant Plus (CIA+)</h2>
                    <h4>The Certified Industrial Accountant Plus (CIA+) is ICA's flagship accounts training program —
                        designed for the candidates who want job-ready accounting & taxation skills from Day 1.</h4>

                    <ul>
                        <li>Eligibility: 10+2/Graduate</li>
                        <li>Course Type: Job Guarantee</li>
                        <li>Delivery Mode: Classroom Training</li>
                        <li>Modules: 18</li>
                        <li>Duration: 6-18 Months</li>
                        <li>Doubt Clearing Session: Yes</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>

    <section class="section-payroll-reports">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2>What You'll Learn</h2>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            01
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Business Computer Application </h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            02
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Business Accounting</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            03
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>TallyPrime</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            04
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Business Communication</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            05
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Direct Tax & Income Tax</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            06
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>GST</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            07
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Advanced Accounts</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            08
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>SAP FICO</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            09
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Advanced MS Excel</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            10
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Banking & Auditing</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            11
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Power BI</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            12
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>TDS</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-contact-location py-5" id="contact">
        <style>
            .center_insights h2 {
                font-size: 36px;
                font-weight: 800;
                color: #060058;
                line-height: 1.3;
                margin-bottom: 0px;
                position: relative;
                display: inline-block;
            }
            .section-title h2 {
                font-size: 44px;
                font-weight: 800;
                color: #060058;
                text-align: center;
                line-height: 1.4;
            }
            .section-title h2::after {
                content: "";
                position: absolute;
                width: 90px;
                height: 5px;
                background: linear-gradient(90deg, #060058, #272685);
                left: 50%;
                bottom: -15px;
                transform: translateX(-50%);
                border-radius: 20px;
            }
            .section-contact-location {
                background-color: #f8f9fa;
                padding: 60px 0;
            }
            .section-contact-location .contact-details-card {
                background: #ffffff;
                border-radius: 12px;
                padding: 35px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                border: 1px solid #eef2f6;
                height: 100%;
            }
            .section-contact-location .contact-info-item {
                display: flex;
                align-items: flex-start;
                margin-bottom: 25px;
            }
            .section-contact-location .contact-info-item:last-child {
                margin-bottom: 0;
            }
            .section-contact-location .contact-icon-box {
                width: 48px;
                height: 48px;
                min-width: 48px;
                background: #0056b3;
                color: #ffffff;
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 18px;
                margin-right: 18px;
            }
            .section-contact-location .contact-text h5 {
                font-size: 13px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: #6c757d;
                margin-bottom: 4px;
                font-weight: 600;
            }
            .section-contact-location .contact-text p, 
            .section-contact-location .contact-text a {
                font-size: 16px;
                color: #212529;
                font-weight: 600;
                margin-bottom: 0;
                text-decoration: none;
                line-height: 1.5;
            }
            .section-contact-location .contact-text a:hover {
                color: #0056b3;
            }
            .section-contact-location .gmap-location-card {
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
                border: 1px solid #eef2f6;
                height: 100%;
                min-height: 380px;
            }
            .section-contact-location .gmap-location-card iframe {
                width: 100%;
                height: 100%;
                min-height: 380px;
                border: 0;
            }
        </style>
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <div class="section-title">
                        <h2>Contact & Location</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <!-- Left Grid: Contact, Email, Address -->
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="contact-details-card">
                        <div class="contact-info-item">
                            <div class="contact-icon-box">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h5>Contact Number</h5>
                                <p>
                                    @if(isset($centerObj->mobile) && $centerObj->mobile)
                                        <a href="tel:{{ $centerObj->mobile }}">{{ $centerObj->mobile }}</a>
                                    @elseif(isset($contentMain->mobile) && $contentMain->mobile)
                                        <a href="tel:{{ $contentMain->mobile }}">{{ $contentMain->mobile }}</a>
                                    @else
                                        <a href="tel:8450006000">+91 84500 06000</a>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-icon-box">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-text">
                                <h5>Email Address</h5>
                                <p>
                                    @if(isset($centerObj->email) && $centerObj->email)
                                        <a href="mailto:{{ $centerObj->email }}">{{ $centerObj->email }}</a>
                                    @elseif(isset($contentMain->email) && $contentMain->email)
                                        <a href="mailto:{{ $contentMain->email }}">{{ $contentMain->email }}</a>
                                    @else
                                        <a href="mailto:crm@icaedu.co.in">crm@icaedu.co.in</a>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="contact-info-item">
                            <div class="contact-icon-box">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-text">
                                <h5>Address</h5>
                                <p>
                                    @if(isset($centerObj->address) && $centerObj->address)
                                        {{ $centerObj->address }}
                                    @elseif(isset($contentMain->address) && $contentMain->address)
                                        {{ $contentMain->address }}
                                    @else
                                        ICA Edu Skills Training Center, Corporate Office, Kolkata, India
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Grid: GMap Location -->
                <div class="col-lg-6">
                    <div class="gmap-location-card">
                        @if(isset($centerObj->gmap_location) && $centerObj->gmap_location)
                            @if(str_contains($centerObj->gmap_location, '<iframe'))
                                {!! $centerObj->gmap_location !!}
                            @else
                                <iframe src="{{ $centerObj->gmap_location }}" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            @endif
                        @else
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3684.512683072235!2d88.347275!3d22.540285!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a027715f3792d11%3A0x5edfe766291f4911!2sICA%20Edu%20Skills%20%7C%20Accounting%20%26%20Taxation%20Training%20Institute%20%7C%20Chowringhee%20%7C%20Exide%20More!5e0!3m2!1sen!2sin!4v1783663139793!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-activities-wrapper2" id="certification">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>4 Industry-Recognised Certifications</h2>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('/assets/img/ica-plus.webp') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4 class="mb-2">Certified Industrial Accountant Plus</h4>
                            <p>NSDC Accredited ICA's flagship credential — recognised across India.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('/assets/frontend/yuva-pratibha-scholarship/images/sap-certificate.jpg') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4 class="mb-2">SAP Certification</h4>
                            <p>Global ERP certification — valued by IT, BFSI, and manufacturing employers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('/assets/frontend/yuva-pratibha-scholarship/images/ms-office.jpg') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4 class="mb-2">MS Office Certification</h4>
                            <p>Microsoft backed digital skills certificate — accepted across all industries globally.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('/assets/frontend/yuva-pratibha-scholarship/images/zoho-books.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4 class="mb-2">Zoho Books Certification</h4>
                            <p>Cloud accounting certification from India's leading business software brand.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-certificate-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="/assets/img/atj-front.png" alt="" class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>Any Time Job (ATJ) Card</h2>
                    <p>Every CIA Plus student gets an ATJ Card. Even after course completion, if you are ever between
                        jobs, ICA's placement cell will assist you to find a new one — no time limit, no expiry.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-activities-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>More Than Just an Accounting Institute — We Build Careers</h2>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/mmi.jpg') }}" class="card-img-top"
                            alt="...">
                        <div class="card-body">
                            <h4>Mock Interviews</h4>
                            <p>Face mock interview panels before the actual one</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/journal-entry-test.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4>Journal Entry Test</h4>
                            <p>Timed journal entries to sharpen your speed and accuracy</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/speak-out-bowled-out.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4>Speak Out Bowled Out</h4>
                            <p>Build the confidence to speak up in any room</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/personality-development.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4>Personality Development</h4>
                            <p>Professional grooming, body language, and communication training</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/img/ekd.jpg') }}" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4>Microsoft Excel Test</h4>
                            <p>Live Excel challenge that proves your skills to employers</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/tkb.png') }}" class="card-img-top"
                            alt="...">
                        <div class="card-body">
                            <h4>Tally Ka Boss</h4>
                            <p>Competitive Tally speed test — be the fastest in your batch</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/industry-visit.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4>Industry Visit</h4>
                            <p>Step inside corporate offices before you join one</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="card activities-card">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/more-activities.webp') }}"
                            class="card-img-top" alt="...">
                        <div class="card-body">
                            <h4>+ More Activities</h4>
                            <p>Regular contests, events, and workshops at every ICA centre</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-certificates">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row row-cols-2 row-cols-md-5 g-4">
                        <div class="slider-container">
                            <div class="slider-track" id="logo-track">

                                @foreach(getRecruiters() as $key => $value)
                                    <img src="{{ getSizedImage('', $value->featured_image) }}" alt="logo">
                                    @if($key == count(getRecruiters()) / 2) @break; @endif
                                @endforeach

                            </div>
                        </div>
                        <div class="slider-left">
                            <div class="slider-track-left" id="logo-track">
                                @foreach(getRecruiters() as $key => $value)
                                    @if($key >= count(getRecruiters()) / 2)
                                        <img src="{{ getSizedImage('', $value->featured_image) }}" alt="logo">
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-awards-recognition">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 text-center mb-5">
                    <h2>India's Most Recognised Accounting Training Institute</h2>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="awards-bar">
                        <img src="{{ url('/assets/images/nks-profile-img/awards6.webp')}}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="awards-bar">
                        <img src="{{ url('/assets/images/nks-profile-img/awards7.webp')}}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="awards-bar">
                        <img src="{{ url('/assets/images/nks-profile-img/awards5.webp')}}" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-3 px-2">
                    <div class="awards-bar">
                        <img src="{{ url('/assets/images/nks-profile-img/awards8.webp')}}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-outcomes2">
        <div class="container">
            <div class="row justified-content-center">
                <div class="col-lg-11">
                    <div class="text-center mb-5">
                        <h6>From classroom to career — in their own words</h6>
                        <h3 class="text-highlight fw-bold">Hear It from Our Students</span></h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card-container">

                        <!-- Card 1 -->
                        <div class="card">
                            <img src="{{ url('/assets/frontend/videos/sriddha.webp') }}" alt="Sriddha">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/sriddha.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>

                        <!-- Card 2 -->
                        <div class="card">
                            <img src="{{ url('/assets/frontend/videos/piyali.webp') }}" alt="Piyali">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/piyali.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>

                        <!-- Card 3 -->
                        <div class="card">
                            <img src="{{ url('/assets/frontend/videos/koyel.webp') }}" alt="Koyel">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/koyel.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>

                        <!-- Card 4 -->
                        <div class="card">
                            <img src="{{ url('/assets/frontend/videos/sonali.webp') }}" alt="Sonali">
                            <a data-fancybox href="{{ url('/assets/frontend/videos/sonali.mp4') }}" class="play-btn">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section-faq-wrapper" id="faq">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="faq-wrapper-heading mb-5">Common Questions About ICA's Accounting Course</h2>
                </div>
                <div class="col-lg-12">
                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left" type="button"
                                        data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        What accounting certifications do I earn after this course?
                                    </button>
                                </h2>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    You earn 4 industry-recognised accounting certifications: CIA Plus (ICA + NSDC), SAP
                                    FICO Certification, MS Office Certification, and Zoho Books Certification. These are
                                    accepted by all hiring partners globally.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                        aria-controls="collapseTwo">
                                        Is this accounting course suitable for beginners with no prior experience?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. The CIA Plus course starts from Business Accounting basics and is open to
                                    anyone who has passed Class 12 — from any stream, with zero commerce knowledge or
                                    prior experience. The programme builds up progressively over 6–18 months in a
                                    beginner-friendly format.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading3">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse3" aria-expanded="false"
                                        aria-controls="collapse3">
                                        Can I join if I'm from a non-commerce background?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse3" class="collapse" aria-labelledby="heading3"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. The CIA Plus course is designed to be beginner-friendly regardless of your
                                    stream. Whether you're from Arts, Science, or Commerce — if you've passed Class 10+2
                                    or hold a graduation degree, you're eligible. The programme starts from accounting
                                    fundamentals.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading4">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse4" aria-expanded="false"
                                        aria-controls="collapse4">
                                        How practical is the training at ICA? Do I just learn theory?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse4" class="collapse" aria-labelledby="heading4"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    No — 90% of ICA's training is hands-on. Every student practises on 10 simulation
                                    software tools that are built as exact replicas of real accounting software and live
                                    government portals: Tally, GSTN, ITR, TDS, PAN, Net Banking, P.F, E.S.I, VO-BAP, and
                                    JET.
                                    These aren't demo versions or videos — they work just like the actual portals. So
                                    when you file a GST return on GSTN for the first time at your job, you've already
                                    done it dozens of times in the classroom. When your employer asks you to process TDS
                                    or PF, you've already navigated the real interface. The simulation training
                                    eliminates the learning curve on Day 1 of your job — you walk in already knowing
                                    what to do.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading5">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse5" aria-expanded="false"
                                        aria-controls="collapse5">
                                        How do I find the nearest ICA accounting institute?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse5" class="collapse" aria-labelledby="heading5"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    ICA has 100+ training centres across India. Fill in your details in the form above
                                    and our team will connect you with the nearest ICA accounting center in your city —
                                    usually within 24 hours.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

   

    <div class="landing-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>© Copyright 2025 by icajobguarantee</p>
                </div>
            </div>
        </div>
    </div>

    @if(get_theme_setting('ajax_submit') == 1)
        @include('common.formSubmitByAjax')
    @else
        @include('common.formSubmitByPageLoad')
    @endif
    <script>
        let globalUrl = "{{ env("APP_URL") }}"
        let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1") ? $contentMain->enable_otp : get_theme_setting('enable_otp') }}
            let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
    </script>

    <script src="{{ url('assets/js/jquery-2.1.4.min.js') }}"></script>
    <script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <script src="{{ url('assets/js/popper.min.js') }}"></script>
    <script src="{{ url('assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ url('assets/js/jarallax.js') }}"></script>
    <script src="{{ url('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ url('assets/js/lightbox.js') }}"></script>
    <script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ url('assets/js/jquery-ui.js') }}"></script>
    <script src="{{ url('assets/js/ad-script.js') }}"></script>
</body>

</html>