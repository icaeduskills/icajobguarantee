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
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="ICA Edu Skills" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}" />
    <meta property="og:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
    <meta property="og:url" content="https://www.icajobguarantee.com/" />
    <meta property="og:image" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:image:secure_url" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:video" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta property="og:video:secure_url" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@IcaSkills" />
    <meta name="twitter:title" content="{{ isset($contentMain->title) ? $contentMain->title : '' }}" />
    <meta name="twitter:description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
    <meta name="twitter:creator" content="@IcaSkills" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="ica-admin" />
    <meta name="twitter:label2" content="Est. reading time" />
    <meta name="twitter:data2" content="1 minute" />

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
    <style>
                .section-center-bucket {
                    background-color: #f8f9fa;
                    padding: 60px 0;
                }
                .section-center-bucket .center-list {
                    background: #ffffff;
                    border-radius: 16px;
                    transition: all 0.3s ease-in-out;
                    border: 1px solid #eef2f6;
                    overflow: hidden;
                    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
                    display: flex;
                    flex-direction: column;
                    height: 100%;
                }
                .section-center-bucket .center-list:hover {
                    transform: translateY(-6px);
                    box-shadow: 0 15px 35px rgba(6, 0, 88, 0.12) !important;
                }
                .section-center-bucket .center-card-img-wrapper {
                    position: relative;
                    overflow: hidden;
                    height: 190px;
                    background: #f4f6f9;
                }
                .section-center-bucket .center-card-img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                    transition: transform 0.4s ease;
                }
                .section-center-bucket .center-list:hover .center-card-img {
                    transform: scale(1.06);
                }
                .section-center-bucket .center-card-body {
                    padding: 22px;
                    display: flex;
                    flex-direction: column;
                    flex-grow: 1;
                }
                .section-center-bucket .center-title {
                    font-size: 18px;
                    font-weight: 700;
                    color: #060058;
                    margin-bottom: 10px;
                    line-height: 1.4;
                }
                .section-center-bucket .center-excerpt {
                    font-size: 13.5px;
                    color: #6c757d;
                    line-height: 1.55;
                    margin-bottom: 14px;
                    display: -webkit-box;
                    -webkit-line-clamp: 3;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                }
                .section-center-bucket .center-location-info {
                    display: flex;
                    align-items: center;
                    font-size: 13.5px;
                    color: #495057;
                    margin-bottom: 16px;
                    font-weight: 500;
                }
                .section-center-bucket .center-location-info i {
                    color: #dc3545;
                    margin-right: 8px;
                    font-size: 14px;
                    flex-shrink: 0;
                }
                .section-center-bucket .center-location-info a {
                    color: #060058;
                    text-decoration: none;
                    font-weight: 600;
                    transition: color 0.2s ease;
                }
                .section-center-bucket .center-location-info a:hover {
                    color: #0056b3;
                    text-decoration: underline;
                }
                .section-center-bucket .center-card-footer {
                    margin-top: auto;
                    padding-top: 15px;
                    border-top: 1px solid #f0f0f0;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    gap: 8px;
                }
                .section-center-bucket .btn-center-action {
                    font-size: 13px;
                    font-weight: 600;
                    padding: 8px 16px;
                    border-radius: 25px;
                    text-decoration: none;
                    transition: all 0.2s ease;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    white-space: nowrap;
                }
                .section-center-bucket .btn-center-primary {
                    background: #060058;
                    color: #ffffff;
                }
                .section-center-bucket .btn-center-primary:hover {
                    background: #0056b3;
                    color: #ffffff;
                    box-shadow: 0 4px 12px rgba(0, 86, 179, 0.3);
                }
                .section-center-bucket .btn-center-outline {
                    border: 1px solid #060058;
                    color: #060058;
                    background: transparent;
                }
                .section-center-bucket .btn-center-outline:hover {
                    background: #060058;
                    color: #ffffff;
                }
            </style>

</head>

<body>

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
                    <h1 class="mb-4 banner-heading">Best Tally Course <br><span>with Prcatical Training &
                            Certification</span></h1>
                    <p class="banner-sub-heading">Learn TallyPrime v3.0, GST, Payroll, TDS, Inventory & Financial
                        Accounting through practical training. Get NSDC accredited certification and career support.</p>

                    <div class="info-banner mt-4">
                        <div class="info-item">3 Months</div>
                        <div class="info-item">10+2 / Any Graduate</div>
                        <div class="info-item">NSDC Certification</div>
                    </div>

                </div>
                <div class="col-md-5">
                    <div class="highlighted-content-wrapper text-center">
                        <div class="ad_banner_form_wrapeer bg-white">
                            <div class="register-fomr-title text-center">
                                <h3 class="bold-font" style="font-size: 23px!important;"><span> Become a </span><br />
                                    Certified Tally Professional </h3>
                                <p style="color: #222!important;" class="bold-font">Our experts will guide you through
                                    the right Training program for a lucrative career ahead of you.</p>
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

    <section class="section-lectures-wrapper" id="syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="{{ url('assets/frontend/tallyprime-course/img/tallyprime-gst-course-img.webp') }}" alt=""
                        class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>TallyPrime + GST Course</h2>
                    <h4>Learn Tally GST with Tally Prime GST course which covers the all Tally Prime modules together
                        with GST, TDS, Returns Filing, PF, ESI, Payroll, Bill of Materials, Purchase and Sales Cycles,
                        Backup/Restore and Security etc</h4>

                    <ul>
                        <li>Eligibility: 10+2/Graduate</li>
                        <li>Course Type: Short Term</li>
                        <li>Delivery Mode: Classroom</li>
                        <li>Category: Skill Development</li>
                        <li>Difficulty Level: Beginner</li>
                        <li>Duration: 3 Months</li>
                        <li>Doubt Clearing Session: Yes</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>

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

    @if(isset($_GET['bucket']))
        <section class="section-center-bucket py-5 section-payroll-reports" id="centers">
            
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 text-center mb-5">
                        <div class="section-title">
                            <h2>Our Training Centers</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach(getCenterByBucket($_GET['bucket']) as $value)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="center-list h-100">
                                <div class="center-card-img-wrapper">
                                    @if(isset($value->featured_image) && $value->featured_image)
                                        <img src="{{ url('/assets/img/center/' . $value->featured_image) }}" alt="{{ $value->name }}" class="center-card-img" onerror="this.src='{{ url('assets/images/logo.png') }}'; this.style.objectFit='contain'; this.style.padding='25px';">
                                    @else
                                        <img src="{{ url('assets/frontend/tallyprime-course/img/accounting-courses.png') }}" alt="{{ $value->name }}" class="center-card-img">
                                    @endif
                                </div>
                                <div class="center-card-body">
                                    <h3 class="center-title">ICA EDU SKILLS | {{ $value->name }}</h3>             
                                    
                                    @if(isset($value->excerpt) && $value->excerpt)
                                        <div class="center-excerpt">
                                            <span>{{ substr(strip_tags($value->excerpt), 0, 150) }}...</span>
                                        </div>
                                    @endif

                                    @if(isset($value->state_id) || isset($value->city_id))
                                        <div class="center-location-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            <span>
                                                @if(isset($value->state_id) && getStateById($value->state_id))
                                                    <a href="{{ url('/state/'.getStateById($value->state_id)->slug) }}">{{ getStateById($value->state_id)->name }}</a>
                                                @endif
                                                @if(isset($value->state_id) && isset($value->city_id) && getCityById($value->city_id)), @endif
                                                @if(isset($value->city_id) && getCityById($value->city_id))
                                                    <a href="{{ url('/city/'.getCityById($value->city_id)->slug) }}">{{ getCityById($value->city_id)->name }}</a> 
                                                @endif
                                            </span>
                                        </div>
                                    @endif

                                    <div class="center-card-footer">
                                        <a href="javascript:void(0)" onclick="lead_capture_form_btn('',{{ $contentMain->id ?? '' }})" class="btn-center-action btn-center-outline">Enquire Now</a>
                                        <a href="tel:8450006000" class="btn-center-action btn-center-primary"><i class="fas fa-phone-alt me-1"></i> Get In Touch</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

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
                            <h4>Company Creation & Setup</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            02
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Cost Centre & Category</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            03
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Accounting & Inventory</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            04
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Purchase & Sales Cycle</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            05
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>GST Concepts & TallyPrime</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            06
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>GST Return Filing</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            07
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>TDS · PF · ESI</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            08
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Payroll & Reports</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-certificate-wrapper" id="certification">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="/assets/frontend/tallyprime-course/img/tally-certificate.webp" alt="" class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>Industry-Recognised Tally Certification</h2>
                    <p>Jointly certified by ICA Edu Skills and National Skill Development Corporation (NSDC).
                        Industry-recognised credential that validates your TallyPrime + GST expertise.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-activities-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>More Than Just an Accounting Institute We Build Careers</h2>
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
                    <h2 class="faq-wrapper-heading mb-5">Common Questions About ICA's TallyPrime Course</h2>
                </div>
                <div class="col-lg-12">
                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left" type="button"
                                        data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        What is covered in ICA's TallyPrime course?
                                    </button>
                                </h2>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    The TallyPrime course covers 16 modules — Company Creation, Cost Centres,
                                    Accounting, Inventory, Bill of Materials, Purchase & Sales Cycle, GST Concepts, GST
                                    using TallyPrime, Return Filing, TDS, PF, ESI, Payroll, Backup & Restore, Security,
                                    and MIS Reports. All topics are taught with hands-on practice on TallyPrime
                                    software.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                        aria-controls="collapseTwo">
                                        What is the difference between Tally and TallyPrime?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    TallyPrime is the latest version of Tally, with a faster interface, better GST
                                    support, enhanced multi-company features, and a simplified navigation experience
                                    compared to older versions like Tally ERP 9. ICA trains students on TallyPrime v3.0
                                    — the version currently used in most workplaces.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        Who should take a Tally training course?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    ICA's Tally training is ideal for commerce students, freshers looking for accounting
                                    jobs, working professionals wanting to upskill, and business owners who want to
                                    manage GST and payroll on their own. Class 12 pass or graduates from any stream can
                                    enroll.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading4">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse4" aria-expanded="false"
                                        aria-controls="collapse4">
                                        How can I find a Tally coaching centre near me?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse4" class="collapse" aria-labelledby="heading4"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    ICA has 100+ training centres across India in cities like Mumbai, Delhi, Kolkata,
                                    Pune, Bangalore, Hyderabad, Ahmedabad, and hundreds of other locations. To find the
                                    nearest Tally training institute, fill the enquiry form and our counsellor will
                                    connect you with the closest ICA centre.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading5">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse5" aria-expanded="false"
                                        aria-controls="collapse5">
                                        Is this a online Tally course or classroom training?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse5" class="collapse" aria-labelledby="heading5"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    ICA's Tally computer course is delivered as classroom/offline training — not
                                    pre-recorded videos. You get hands-on computer sessions in a lab environment, with
                                    live practice on TallyPrime software. The programme includes 90% practical work and
                                    only 10% theory.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading6">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse6" aria-expanded="false"
                                        aria-controls="collapse6">
                                        What certification do I receive after the TallyPrime course?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse6" class="collapse" aria-labelledby="heading6"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    You receive the Certified Tally Professional certificate — jointly issued by ICA Edu
                                    Skills and NSDC (National Skill Development Corporation). This Tally certification
                                    is recognised by employers across accounting firms, CA offices, and corporate
                                    finance teams in India.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        </div>
    </section>

    <section class="section-job-assurance">
        <div class="container">
            <div class="job-assurance-box">
                <div class="row align-items-center">

                    <!-- LEFT CONTENT -->
                    <div class="col-lg-8">
                        <div class="job-content">
                            <h2>Join TallyPrime course with placement support</h2>
                            <p>Apply for a Free Demo Class</p>

                            <!-- Arrow Shape -->
                            <div class="curve-arrow">
                                <svg width="180" height="70" viewBox="0 0 180 70" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2 55C45 72 120 68 165 10" stroke="rgba(255,255,255,0.6)"
                                        stroke-width="2.5" stroke-linecap="round" />
                                    <path d="M158 9H166V17" stroke="rgba(255,255,255,0.6)" stroke-width="2.5"
                                        stroke-linecap="round" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT BUTTON -->
                    <div class="col-lg-4">
                        <div class="job-btn-area">
                            <a href="#" class="btn-get-started">Call 8450006000</a>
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
    <script type="text/javascript" src="https://app.cognocart.com/files/deploy/embed_chatbot_47.js"></script>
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