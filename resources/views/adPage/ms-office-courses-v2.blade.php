<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- favicon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <!-- theme meta -->
    <title>
        {{ isset($contentMain->title) ? $contentMain->title : 'Accounts | Finance | Taxation | Courses | Training Institute' }}
    </title>
    <meta name="description"
        content="{{ isset($contentMain->meta_description) ? $contentMain->meta_description : '' }}" />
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
                    <h1 class="mb-4 banner-heading">Advanced Excel Training &<br><span>Microsoft Office Certification
                            Course</span></h1>
                    <p class="banner-sub-heading">Master Advanced Excel, MIS Reporting, Dashboards, Pivot Tables, Power
                        Query, Data Analysis, Word, PowerPoint and other Microsoft Office tools through practical
                        training and certification.</p>

                    <div class="info-banner mt-4">
                        <div class="info-item">1 Month</div>
                        <div class="info-item">10+2 / Any Graduate</div>
                        <div class="info-item">Microsoft Certification</div>
                    </div>

                </div>
                <div class="col-md-5">
                    <div class="highlighted-content-wrapper text-center">
                        <div class="ad_banner_form_wrapeer bg-white">
                            <div class="register-fomr-title text-center">
                                <h3 class="bold-font" style="font-size: 23px!important;"><span> Become a </span><br />
                                    Microsoft Office Specialist </h3>
                                <p style="color: #222!important;" class="bold-font">Our counsellors will help you choose
                                    the right Excel and MS Office course based on your background and career goal.</p>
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
                    <img src="{{ url('assets/frontend/tallyprime-course/img/mis-office-img.png') }}" alt=""
                        class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>Microsoft Office Certification</h2>
                    <h4>ICA's Advanced Excel & MS Office course is built for anyone who wants to become workplace-ready
                        in today's data-driven environment. In just 1 month, you'll master Advanced Excel formulas,
                        Pivot Tables, MIS dashboards, MS Word, professional PowerPoint presentation design, and Outlook
                        — trained by Microsoft-certified faculty and backed by an NSDC-recognised certificate.</h4>

                    <ul>
                        <li>Eligibility: 10+2/Graduate</li>
                        <li>Course Type: Short Term</li>
                        <li>Delivery Mode: Classroom</li>
                        <li>Category: Skill Development</li>
                        <li>Duration: 1 Month</li>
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
                            <h4>Excel Fundamentals & Formulas</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            02
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Advanced Excel Functions</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            03
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Pivot Tables & Data Analysis</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            04
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Charts, Graphs & Dashboards</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            05
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>MIS Reporting in Excel</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            06
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>MS Word — Documents & Mail Merge</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            07
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>PowerPoint — Presentations & Design</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            08
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>Outlook — Email & Calendar Management</h4>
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
                    <img src="/assets/frontend/yuva-pratibha-scholarship/images/ms-office.jpg" alt="" class="img-fluid">
                </div>
                <div class="col-lg-6">
                    <h2>Microsoft Office Specialist (MOS) Certification</h2>
                    <p>ICA students receive the Microsoft Office Specialist (MOS) certification — an official credential
                        issued directly by Microsoft, recognised by employers worldwide. The MOS certification validates
                        your expertise in Excel, Word, PowerPoint, and Outlook and is one of the most sought-after
                        productivity credentials in corporate hiring today.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-activities-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>More Than Just a Training Institute We Build Careers</h2>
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
                    <h2>India's Most Recognised Skills Training Institute</h2>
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
                    <h2 class="faq-wrapper-heading mb-5">Common Questions About ICA's MS Office Course</h2>
                </div>
                <div class="col-lg-12">
                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left" type="button"
                                        data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                        aria-controls="collapseOne">
                                        What is covered in ICA's Advanced Excel & MS Office course?
                                    </button>
                                </h2>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    The course covers modules like, Excel Fundamentals & Formulas, Advanced Excel
                                    Functions (VLOOKUP, INDEX-MATCH, IF), Pivot Tables & Data Analysis, Charts &
                                    Dashboards, MIS Reporting in Excel, MS Word, PowerPoint presentation design, and
                                    Outlook. All topics are taught with live hands-on practice.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                        aria-controls="collapseTwo">
                                        Is this Advanced Excel course suitable for beginners?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. The course starts from Excel basics and progresses to Advanced Excel — no prior
                                    experience needed. Whether you're a student, fresher, or working professional
                                    looking to upskill, you can join if you've passed Class 12 or hold a graduation
                                    degree from any stream.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="headingThree">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        What is the difference between basic Excel and Advanced Excel?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    Basic Excel covers data entry, simple formulas, and formatting. Advanced Excel goes
                                    deeper — VLOOKUP, INDEX-MATCH, nested IF formulas, Pivot Tables, dynamic dashboards,
                                    and MIS reports. Employers specifically ask for Advanced Excel skills in accounting,
                                    finance, HR, and operations roles.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading4">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse4" aria-expanded="false"
                                        aria-controls="collapse4">
                                        What Microsoft Excel certification do I receive after the course?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse4" class="collapse" aria-labelledby="heading4"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    You receive the Microsoft Office Specialist (MOS) certification — an official
                                    credential issued directly by Microsoft. The MOS certification is globally
                                    recognised and validates your proficiency in Excel, Word, PowerPoint, and Outlook.
                                    It is one of the most widely accepted productivity certifications in corporate
                                    hiring across BFSI, FMCG, IT, and operations roles in India and internationally.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading5">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse5" aria-expanded="false"
                                        aria-controls="collapse5">
                                        What jobs can I get after an MS Office training course?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse5" class="collapse" aria-labelledby="heading5"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    Certified MS Office professionals are hired for roles like MIS Executive, Data Entry
                                    Operator, Office Administrator, HR Coordinator, Accounts Executive, and Operations
                                    Assistant. Excel proficiency is a requirement in virtually every corporate job in
                                    India today.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading6">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse6" aria-expanded="false"
                                        aria-controls="collapse6">
                                        How long is the MS Office course at ICA?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse6" class="collapse" aria-labelledby="heading6"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    ICA's Advanced Excel & MS Office course is a 1-month, 48-hour programme delivered as
                                    classroom training at our centres. Batch timings vary by location — speak to your
                                    nearest ICA centre to find a schedule that works for you.
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header" id="heading7">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left collapsed" type="button"
                                        data-toggle="collapse" data-target="#collapse7" aria-expanded="false"
                                        aria-controls="collapse7">
                                        Do I get hands-on Excel practice at ICA?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse7" class="collapse" aria-labelledby="heading7"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. ICA's MS Office training is 90% practical — you work on real business datasets,
                                    build MIS dashboards, create Pivot Table reports, and design professional
                                    presentations in class. This hands-on approach is what makes ICA-trained students
                                    immediately useful to employers.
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
                            <h2>Learn Advanced Excel & MS Office — join today</h2>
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