<!DOCTYPE html>
<html lang="en">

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


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css">

    <!-- styles -->
    <!-- Swiper slider -->
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/swiper/swiper-bundle.css') }}" />
    <!-- Fontawesome -->
    <link href="https://www.icajobguarantee.com/assets/css/fontawesome-all.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/meanmenu.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/responsive.css') }}" rel="stylesheet">
    <!-- <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet"> -->
    <link href="{{ url('assets/frontend/theme-v5/css/main.css') }}" rel="stylesheet" />
    <link href="{{ url('assets/frontend/degree-course/css/custom.css') }}" rel="stylesheet">

</head>

<body>



    <!-- Work By Soumen -->

    <!-- <nav class="navbar navbar-light bg-light fixed-top">
        <a class="navbar-brand">
            <img src="https://www.icajobguarantee.com/assets/images/logo.png" alt="" class="img-fluid">
        </a>
        <form class="form-inline d-none d-lg-block">
            <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="discover-btn-2">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                </div>
                <span>Reserve My Free Counselling Slot</span>
            </a>
        </form>
    </nav> -->


    <header class="custom-header-style">

        <div id="main-menu" class="main-menu-container header-style-2">

            <div class="header-top">

                <div class="container-fluid">

                    <div class="row">

                        <div class="col-md-7">



                        </div>

                        <div class="col-md-5 top-right-bar">

                            <div class="header-top-bar ul-li">

                                <ul>

                                    <li><a href="mailto:{{get_theme_setting('email')}}"><i
                                                class="fas fa-envelope"></i>{{get_theme_setting('email')}}</a></li>

                                    <li><a href="{{ url('/contact-us') }}"><i class="fas fa-phone-square"></i> Call
                                            Us</a></li>

                                </ul>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="main-menu">

                <div class="container">

                    <div class="navbar-default">

                        <div class="navbar-header float-left">

                            <a class="navbar-brand text-uppercase" href="{{ url('/') }}"><img
                                    src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills"></a>

                            <div class="menu-item-has-children ul-li-block enroll-btn header-btn gradient-bg text-center text-uppercase ul-li-block bold-font position-relative course-header-menu"
                                style="margin: 0;">

                                <a href="{{ url('/courses') }}"> Courses <i class="fas fa-caret-down"
                                        style="color: #fff;"></i></a>

                                <ul class="sub-menu desktop-menu">

                                    @foreach($courseTypes as $key => $value)

                                        <li data-id="category-{{ $value->slug }}">

                                            <a target="_blank"
                                                href="{{url('/category')}}/{{$value->slug}}">{{$value->name}}</a>

                                        </li>

                                    @endforeach

                                </ul>

                                <div class="submenu-courses">

                                    @foreach($courseTypes as $key => $value)

                                        <div id="category-{{ $value->slug }}"
                                            class="category-courses-submenu {{ ($key == '0') ? 'active' : '' }}">

                                            @foreach($value->courses as $course)

                                                <div class="menu-course">

                                                    <div class="course-list-img">

                                                        <img src="{{ (isset($course->featured_image)) ? getSizedImage('thumb', $course->featured_image) : URL::to('/assets/img/course/cl-1.jpg') }}"
                                                            alt="{{ $course->name }}">

                                                    </div>

                                                    <div class="course-content">

                                                        <h6 class="">

                                                            <a href="{{ url('courses')}}/{{ $course->slug }}" target="_blank">
                                                                {{ $course->name }} </a>

                                                        </h6>

                                                        <div class="course-meta mt10 ">

                                                            <span class="course-duration"><a href="#"><i
                                                                        class="fas fa-clock"></i> {{ $course->duration}}
                                                                </a></span>

                                                            <span class="course-modules"><a href="#"><i class="fas fa-book"></i>
                                                                    {{ $course->no_of_module}} Modules </a></span>

                                                        </div>

                                                    </div>

                                                </div>

                                            @endforeach

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div><!-- /.navbar-header -->



                        <!-- Collect the nav links, forms, and other content for toggling -->

                        <nav class="navbar-menu float-right">

                            <div class="nav-menu ul-li">

                                <ul>

                                    @foreach ($primaryMenu as $key => $menuItem)

                                        <li class="">

                                            <a href="{{ url($key) }}" target="_blank">{{ $menuItem }}</a>

                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        </nav>



                        <div class="mobile-menu">

                            <div class="logo"><a href="{{ url('/') }}"><img src="{{ url('assets/img/logo/logo.png') }}"
                                        alt="Logo"></a></div>

                            <nav>

                                <ul>

                                    @foreach ($primaryMenu as $key => $menuItem)

                                        <li class="">

                                            <a href="{{ url($key) }}">{{ $menuItem }}</a>

                                        </li>

                                    @endforeach

                                </ul>

                            </nav>



                        </div>

                    </div>

                </div>

            </div>

        </div>

    </header>




    <!-- <div class="main-hero d-flex align-items-center" style="background-image: url({{ url('assets/frontend/theme-v5/images/landing-banner-back.svg') }});">
            <div class="obj-banner-top">
                <img src="{{ url('assets/frontend/theme-v5/images/obj-banner.svg') }}" alt="" class="obj-banner-top-img">
            </div>
            <div class="obj-banner-bottom">
                <img src="{{ url('assets/frontend/theme-v5/images/obj-banner.svg') }}" alt="" class="obj-banner-bottom-img">
            </div>
            <div class="banner-right-bar">
                <img src="{{ url('assets/frontend/theme-v5/images/banner-right-1.png') }}" alt="" class="img-responsive">
            </div>
            <div class="container">
                <div class="row align-items-center">
                <div class="col-lg-7">
                    <h2 class="banner-heading">3 out of 5 graduates in India are still <span>Unemployed!</span></h2>
                    <p class="text-white mt-3">Don’t let your name join the list. Start your accounting career with ICA</p>
                    <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="discover-btn mt-4">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="7" y1="17" x2="17" y2="7"></line>
                            <polyline points="7 7 17 7 17 17"></polyline>
                            </svg>
                        </div>
                        <span>Reserve My Free Counselling Slot</span>
                    </a>
                </div>
                </div>
            </div>
        </div>  -->



    <section class="hero-slider" id="home">
        <div class="banner-form" id="banner-form">
            <div class="highlighted-content-wrapper text-center" id="banner-form">
                <div class="ad_banner_form_wrapeer w-100" style="background: #e9e9e9!important;">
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
                                                type="checkbox" class="" checked=""> I agree to receive updates on <i
                                                class="fa fa-whatsapp" style="color: green;"></i> whatsapp.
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
        <div class="owl-carousel hero-carousel">
            <div class="hero-slide"
                style="background-image:url('/assets/frontend/degree-course/images/slider-image2.webp');">
                <div class="hero-overlay"></div>

                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <!-- <img src="/assets/frontend/degree-course/images/online-bba-text.svg" alt="" class="img-fluid online-bba-text"> -->
                            <h1 class="banner-heading-text">BBA in Finance and Accounting</h1>
                            <h2 class="mt-5">DON'T JUST EARN A DEGREE</h2>
                            <h3>GRADUATE AND GAIN EXPERIENCE</h3>

                            <p class="hero-desc">A 3-year BBA featuring a full year of paid internship experience. Gain
                                industry-recognized mastery in SAP, GST, and Tally, with placement support to launch
                                your professional journey.</p>
                            <div class="hero-logos">
                                <div>
                                    <img src="/assets/frontend/degree-course/images/naac-icon.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>NAAC Accredited</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course/images/aicte-icon.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>AICTE Approved</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course/images/banner-3ed-icon.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>UGC DEB Approved</p>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-5 d-lg-none d-block mt-5">
                            <div class="ad_banner_form_wrapeer" style="background: #e9e9e9!important;">
                                <div class="register-form-area text-left">
                                    <form id="banner_lead_capture_form" class="lead_form"
                                        action="{{ url('capture-lead') }}" method="POST">
                                        <div class="form_process">
                                            <div class="lead_steps step1 active">
                                                @include('common.leadCaptureFormField')
                                                <div class="form-group disclaimer text-left">
                                                    <p style="margin:0">
                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to receive
                                                        updates on <i class="fa fa-whatsapp" style="color: green;"></i>
                                                        whatsapp.
                                                    </p>
                                                    <p>
                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to <a
                                                            href="/privacy-policy" target="_blank">Privacy Policy</a>
                                                        &amp; overriding DNC/NDNC request for Call/SMS.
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

            <!-- Duplicate slide 4 times -->
            <div class="hero-slide"
                style="background-image:url('/assets/frontend/degree-course/images/2nd-banner.webp');">
                <div class="hero-overlay"></div>

                <div class="container h-100">
                    <div class="row align-items-center">
                        <div class="col-lg-7 col-md-9">
                            <img src="/assets/frontend/degree-course/images/online-bba-text.svg" alt=""
                                class="img-fluid online-bba-text">
                            <h2 class="mt-lg-2 mt-2">Forget boring lectures</h2>
                            <h3>Gain real world software expertise</h3>
                            <p class="hero-desc">Move beyond textbooks with India’s most advanced simulation-based
                                curriculum designed for the modern finance professional.</p>

                            <ul class="bacic-list">
                                <li class="text-white fw-semibold"><i
                                        class="fa fa-long-arrow-right me-2 text-white"></i>90% Practical Learning</li>
                                <li class="text-white fw-semibold"><i
                                        class="fa fa-long-arrow-right me-2 text-white"></i>Simulation Based Training
                                </li>
                                <li class="text-white fw-semibold"><i
                                        class="fa fa-long-arrow-right me-2 text-white"></i>Zero Irrelevant Subjects</li>
                            </ul>

                            <div class="hero-logos">
                                <div>

                                    <p>Tally Prime</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course/images/sap-icon.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>SAP</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course/images/zoho-books.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>Zoho Books</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course/images/excel-Logo.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>Adv Excel</p>
                                </div>
                                <div>
                                    <img src="/assets/frontend/degree-course/images/msoffice.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <p>Ms Office</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 d-lg-none d-block">
                            <div class="ad_banner_form_wrapeer mt-5" style="background: #e9e9e9!important;">
                                <div class="register-form-area text-left">
                                    <form id="banner_lead_capture_form" class="lead_form"
                                        action="{{ url('capture-lead') }}" method="POST">
                                        <div class="form_process">
                                            <div class="lead_steps step1 active">
                                                @include('common.leadCaptureFormField')
                                                <div class="form-group disclaimer text-left">
                                                    <p style="margin:0">
                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to receive
                                                        updates on <i class="fa fa-whatsapp" style="color: green;"></i>
                                                        whatsapp.
                                                    </p>
                                                    <p>
                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to <a
                                                            href="/privacy-policy" target="_blank">Privacy Policy</a>
                                                        &amp; overriding DNC/NDNC request for Call/SMS.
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
    </section>




    <div class="section-help">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">

                    <div class="tally-wrapper">
                        <!-- COLLAPSED -->
                        <div class="tally-card collapsed">
                            <div class="left">
                                <span class="title">1-Year Paid Internship</span>
                            </div>

                            <button class="btn" onclick="toggleTally(this)">Learn More</button>
                        </div>

                        <!-- EXPANDED -->
                        <div class="tally-card expanded">
                            <div class="top-row">
                                <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                                <h4
                                    style="color: #002d9f; margin-left: 15px; font-size: 1.3rem; margin-top: 0; margin-bottom: 0;">
                                    1-Year Paid Internship</h4>
                                <button class="btn" onclick="toggleTally(this)">Close</button>
                            </div>

                            <p>With this 1-year paid internship, you’re not just a student, you’re a professional from
                                day one. It’s the perfect way to build your resume and get a steady paycheck while you
                                are still pursuing your degree. You get the security of a long-term role and the
                                financial freedom to support your growth.</p>
                            <div class="row mx-0">
                                <div class="col-lg-4 col-12 text-center">
                                    <img src="/assets/frontend/degree-course/images/certificate-ca.webp" alt=""
                                        class="img-fluid rounded-4">
                                    <h4 class="text-black fs-6 fw-medium mt-3">Internship Certification at CA Firm</h4>
                                </div>
                            </div>
                            <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn ml-3"
                                target="_blank">
                                <i class="fa fa-arrow-right"></i>
                                <span class="text-white">Learn More</span>
                            </a>

                        </div>
                    </div>

                    <div class="tally-wrapper">
                        <!-- COLLAPSED -->
                        <div class="tally-card collapsed">
                            <div class="left">
                                <span class="title">90% Practical Training</span>
                            </div>
                            <button class="btn" onclick="toggleTally(this)">Learn More</button>
                        </div>
                        <!-- EXPANDED -->
                        <div class="tally-card expanded">
                            <div class="top-row">
                                <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                                <h4
                                    style="color: #002d9f; margin-left: 15px; font-size: 1.3rem; margin-top: 0; margin-bottom: 0;">
                                    90% Practical Training</h4>
                                <button class="btn" onclick="toggleTally(this)">Close</button>
                            </div>

                            <div class="accordion-body">
                                <p>Unlike any other university, our course curriculum is 90% practical. Get computer
                                    based training on industry-standard tools and real-world case studies. Move away
                                    from blackboards to hands-on skills designed for immediate application.</p>

                                <div class="row justify-content-center">
                                    <div class="col-lg-4 my-4">
                                        <img src="/assets/frontend/degree-course/images/90-percent-practical.webp"
                                            alt="" class="practical-training-img">
                                    </div>
                                    <div class="col-lg-5 my-4">
                                        <img src="/assets/frontend/degree-course/images/ai-simulation.webp" alt=""
                                            class="img-fluid">
                                    </div>
                                </div>

                                <div class="text-center">
                                    <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn"
                                        target="_blank">
                                        <i class="fa fa-arrow-right"></i>
                                        <span class="text-white">Learn More</span>
                                    </a>
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="tally-wrapper">
                        <!-- COLLAPSED -->
                        <div class="tally-card collapsed">
                            <div class="left">
                                <span class="title">4 Certifications</span>
                            </div>
                            <button class="btn" onclick="toggleTally(this)">Learn More</button>
                        </div>
                        <!-- EXPANDED -->
                        <div class="tally-card expanded">
                            <div class="top-row">
                                <!-- <img src="tally-logo.png" class="logo-lg" alt="Tally"> -->
                                <h4
                                    style="color: #002d9f; margin-left: 15px; font-size: 1.3rem; margin-top: 0; margin-bottom: 0;">
                                    4 Certifications</h4>
                                <button class="btn" onclick="toggleTally(this)">Close</button>
                            </div>


                            <div class="p-3">
                                <p>We want your resume to stand out from the crowd, so we give four credentials. You’ll
                                    earn an ICA certificate partnered with NSDC and a Zoho Training Shop certificate to
                                    prove your tech-savviness. You’ll also get an official SAP FICO certificate (as
                                    we’re officially partnered with SAP) and a professional internship certificate from
                                    a CA firm. It’s everything you need to show employers you’ve been trained by the
                                    best.</p>
                                <div class="row">
                                    <div class="col-lg-3 col-6 text-center">
                                        <img src="/assets/frontend/degree-course/images/bba-in-finance-and-accounting-certificate.webp"
                                            alt="" class="img-fluid rounded-4 banner-certificate">
                                        <h4 class="banner-certificate-text mt-3">ICA + NSDC Certificate</h4>
                                    </div>
                                    <div class="col-lg-3 col-6 text-center">
                                        <img src="/assets/frontend/degree-course/images/zoho-books-certification.webp"
                                            alt="" class="img-fluid rounded-4 banner-certificate">
                                        <h4 class="banner-certificate-text mt-3">ZOHO Training Shop Certification</h4>
                                    </div>

                                    <div class="col-lg-3 col-6 text-center">
                                        <img src="/assets/frontend/degree-course/images/sap-certificate.webp" alt=""
                                            class="img-fluid rounded-4 banner-certificate">
                                        <h4 class="banner-certificate-text mt-3">SAP FICO Certificate</h4>
                                    </div>
                                    <div class="col-lg-3 col-6 text-center">
                                        <img src="/assets/frontend/degree-course/images/certificate-ca.webp" alt=""
                                            class="img-fluid rounded-4 banner-certificate">
                                        <h4 class="banner-certificate-text mt-3">Internship Certification at CA Firm
                                        </h4>
                                    </div>
                                </div>
                                <a href="https://api.whatsapp.com/send?phone=9831724858" class="buy-btn"
                                    target="_blank">
                                    <i class="fa fa-arrow-right"></i>
                                    <span class="text-white">Learn More</span>
                                </a>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="section-syllabus-bar position-relative" id="syllabus">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2>Skills Covered in Syllabus</h2>
                </div>
            </div>
            <div class="syllabus-wrapper">
                <!-- <h4>Certificate</h4> -->
                <table class="curriculum-table mb-0">
                    <!-- SEM 1 -->
                    <tr>
                        <!-- <td class="sem-col"><span>Semester 1</span></td> -->
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Business Computer Applications</span><span
                                        class="tool"><img
                                            src="/assets/frontend/degree-course/images/business-computer-applications.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Financial Accounting</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/financial-accounting.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>TallyPrime</span><span class="tool"></span></li>
                                <li><span><span class="tick">✔</span>Business Communication</span><span
                                        class="tool"><img src="/assets/frontend/degree-course/images/ai-interview.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Virtual Office Project & Live Project</span><span
                                        class="tool"><img src="/assets/frontend/degree-course/images/live-project.webp"
                                            alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col">
                            <div class="award-box">Certificate</div>
                        </td> -->
                    </tr>
                    <!-- SEM 2 -->
                    <tr>
                        <!-- <td class="sem-col"><span>Semester 2</span></td> -->
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Advanced MS Excel</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/excel-icon.webp" alt=""></span>
                                </li>
                                <li><span><span class="tick">✔</span>Accounts Finalisation & Ratio Analysis</span><span
                                        class="tool"><img
                                            src="/assets/frontend/degree-course/images/accountiont-icon.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Direct Tax with Simulation</span><span
                                        class="tool"><img src="/assets/frontend/degree-course/images/itr.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>GST with Simulation</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/gst-icon.webp" alt=""></span>
                                </li>
                                <li><span><span class="tick">✔</span>AI Tools in Accounts & Finance</span><span
                                        class="tool"><img
                                            src="/assets/frontend/degree-course/images/artificial-intelligence-icon.webp"
                                            alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col"></td> -->
                    </tr>
                    <!-- SEM 3 -->
                </table>
                <!-- <h4>Diploma</h4> -->
                <table class="curriculum-table mb-0">
                    <tr>
                        <!-- <td class="sem-col"><span>Semester 3</span></td> -->
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Accounting with ERP Software</span><span
                                        class="tool"><img src="/assets/frontend/degree-course/images/zoho-icon.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Banking & Auditing</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/banking-auditing.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Data Analytics Tools</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/power-bi.webp" alt=""></span>
                                </li>
                                <li><span><span class="tick">✔</span>Indian Accounting Standards</span><span
                                        class="tool"><img src="/assets/frontend/degree-course/images/excel-icon.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>MCA (Including XBRL & LLP)</span><span
                                        class="tool"><img
                                            src="/assets/frontend/degree-course/images/accounting-standards.webp"
                                            alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col">
                            <div class="award-box">Diploma</div>
                        </td> -->
                    </tr>
                    <!-- SEM 4 -->
                    <tr>
                        <!-- <td class="sem-col"><span>Semester 4</span></td> -->
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Cost Accounting</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/cost-accounting.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Business Finance</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/finances.webp" alt=""></span>
                                </li>
                                <li><span><span class="tick">✔</span>Business Laws</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/business-laws.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Micro Economics</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/economics.webp" alt=""></span>
                                </li>
                                <li><span><span class="tick">✔</span>Principles of Management</span><span
                                        class="tool"><img src="/assets/frontend/degree-course/images/management.webp"
                                            alt=""></span></li>
                            </ul>
                        </td>
                        <!-- <td class="award-col"></td> -->
                    </tr>
                    <!-- SEM 5 -->
                </table>
                <!-- <h4>Degree</h4> -->
                <table class="curriculum-table mb-0">
                    <tr>
                        <!-- <td class="sem-col"><span>Semester 5</span></td> -->
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Entrepreneurship</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/internship-icon-2.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/ca-icon-2.webp" alt=""></span>
                                </li>
                            </ul>
                        </td>
                        <!-- <td class="award-col"></td> -->
                    </tr>
                    <!-- SEM 6 -->
                    <tr>
                        <!-- <td class="sem-col"><span>Semester 6</span></td> -->
                        <td class="subject-col">
                            <ul class="subject-list">
                                <li><span><span class="tick">✔</span>Business Ethics & Corporate Governance</span><span
                                        class="tool"><img
                                            src="/assets/frontend/degree-course/images/internship-icon-2.webp"
                                            alt=""></span></li>
                                <li><span><span class="tick">✔</span>Internship / Project</span><span class="tool"><img
                                            src="/assets/frontend/degree-course/images/ca-icon-2.webp" alt=""></span>
                                </li>
                            </ul>
                        </td>
                        <!-- <td class="award-col">
                            <div class="award-box-2">Degree</div>
                        </td> -->
                    </tr>
                </table>
            </div>
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-5 my-2">
                    <h4 class="text-center text-white">Multiple Exit Option</h4>
                    <div class="exit-table-wrapper">
                        <table class="exit-table mb-0">
                            <thead>
                                <tr>
                                    <th>Semester</th>
                                    <th>What You Get</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Semester 2</td>
                                    <td>Certificate</td>
                                </tr>
                                <tr>
                                    <td>Semester 4</td>
                                    <td>Diploma</td>
                                </tr>
                                <tr>
                                    <td>Semester 6</td>
                                    <td>Degree</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
                <div class="col-lg-5 my-2">
                    <p class="completing-text">You can exit after completing any level, be it a certificate, a diploma
                        or a degree level. In compliance with UGC guidelines, all academic credits are deposited into
                        the Academic Bank of Credits (ABC), a Government of India initiative established under the
                        National Education Policy (NEP) 2020.</p>
                </div>
            </div>
        </div>
    </div>


    <section class="industry-standard">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="mb-5">Here is what you’ll get after you commit to <span>Shobhit University</span>
                        industry standard skills that traditional degrees miss…</h2>
                </div>
                <div class="col-lg-12">
                    <div class="industry-standard__wrapper">

                        <table class="industry-standard__table">
                            <tr>
                                <th></th>
                                <th class="industry-standard__shobhit">Shobhit University</th>
                                <th class="industry-standard__others">Others University</th>
                            </tr>


                            <tr>
                                <td>1-Year Paid Internship</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>
                            <tr>
                                <td>90% Practical Training</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>
                            <tr>
                                <td>4 Certifications</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>

                            <tr>
                                <td>Computer Usage</td>
                                <td class="industry-standard__percent">90%</td>
                                <td class="industry-standard__percent">10%</td>
                            </tr>

                            <tr>
                                <td>Content Updated Every Year</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>

                            <tr>
                                <td>Industry Experienced Faculty Members</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>

                            <tr>
                                <td>Simulation for Practice</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>

                            <tr>
                                <td>1 Year Internship</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>

                            <tr>
                                <td>PAN India Placement Support</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__cross">✖</span></td>
                            </tr>

                            <tr>
                                <td>No Tuition Fees</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>

                            <tr>
                                <td>AI</td>
                                <td><span class="industry-standard__icon industry-standard__tick">✔</span></td>
                                <td><span class="industry-standard__icon industry-standard__question">?</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <div class="section-certifications" id="certifications">
        <div class="container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-7 text-center">
                    <h2>4 INDUSTRY <span class="fw-bold">RECOGNISED CERTIFICATIONS WITH BВА</span></h3>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course/images/bba-in-finance-and-accounting-certificate.webp"
                            class="cert-popup">
                            <img src="/assets/frontend/degree-course/images/bba-in-finance-and-accounting-certificate.webp"
                                alt="" class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course/images/zoho-books-certification.webp"
                            class="cert-popup">
                            <img src="/assets/frontend/degree-course/images/zoho-books-certification.webp" alt=""
                                class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course/images/sap-certificate.webp" class="cert-popup">
                            <img src="/assets/frontend/degree-course/images/sap-certificate.webp" alt=""
                                class="img-fluid cert-img">
                        </a>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 my-4">
                    <div class="certification-bar">
                        <a href="/assets/frontend/degree-course/images/certificate-ca.webp" class="cert-popup">
                            <img src="/assets/frontend/degree-course/images/certificate-ca.webp" alt=""
                                class="img-fluid cert-img">
                        </a>
                    </div>
                </div>
                <div class="col-12 text-center">
                    <a href="#banner-form" class="buy-btn mt-5">
                        <i class="fa fa-arrow-right"></i>
                        <span class="text-white">Apply Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="section-awards">
        <div class="container gallery-container py-5">
            <h2 class="text-center header-title mb-5">
                Awards <span class="highlight">&</span> Recognitions
            </h2>
            <div class="row">
                <div class="col-lg-6 my-lg-0 my-4">
                    <img src="https://www.icajobguarantee.com/assets/img/awards-recognition.png"
                        alt="ICA Edu Skills: Awards &amp; Recognition" class="img-fluid rounded-2">
                </div>
                <div class="col-lg-6">


                    <div class="row g-4 popup-gallery">
                        <div class="col-lg-6">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course/images/3-asia education.webp"
                                    class="award-lightbox" data-gallery="awards"
                                    data-title="Outstanding Achievement Award">
                                    <img src="/assets/frontend/degree-course/images/3-asia education.webp"
                                        alt="Outstanding Achievement Award" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="image-wrapper">
                                <a href="/assets/frontend/degree-course/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp"
                                    class="award-lightbox" data-gallery="awards" data-title="Top Performer 2025">
                                    <img src="/assets/frontend/degree-course/images/1-EducationWorld India Higher Rankings Awards 2023-24.webp"
                                        alt="Top Performer 2025" class="img-fluid">
                                </a>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>

    <section class="partnership-section">
        <div class="container">

            <div class="partnership-wrapper mt-5">

                <!-- Left Text Block -->
                <div class="partnership-text">
                    <ul>
                        <li><strong>• Partners</strong></li>
                        <li><strong>• Associations</strong></li>
                        <li><strong>• Certification</strong></li>
                    </ul>
                </div>

                <!-- Logos Block -->
                <div class="partnership-logos">
                    <div class="logo-grid">
                        <img src="/assets/frontend/degree-course/images/logo-1.webp" alt="">
                        <img src="/assets/frontend/degree-course/images/logo-2.webp" alt="">
                        <img src="/assets/frontend/degree-course/images/logo-3.webp" alt="">
                        <img src="/assets/frontend/degree-course/images/logo-5.webp" alt="">
                        <img src="/assets/frontend/degree-course/images/logo-4.webp" alt="">
                    </div>
                </div>

            </div>

            <div class="apply-btn-wrapper">
                <a href="#banner-form" class="buy-btn">
                    <i class="fa fa-arrow-right"></i>
                    <span>Apply Now</span>
                </a>
            </div>

        </div>
    </section>



    <!-- <div class="section-new-faq-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h2 class="faq-title">Frequently Asked Questions</h2>
				</div>
				<div class="col-lg-12">

					<ul class="nav nav-pills d-flex justify-content-center mb-3" id="pills-tab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">About the Program</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Training
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-contact-tab" data-toggle="pill" data-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">Admission
								
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-4-tab" data-toggle="pill" data-target="#pills-4" type="button" role="tab" aria-controls="pills-4" aria-selected="false">Examination
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-5-tab" data-toggle="pill" data-target="#pills-5" type="button" role="tab" aria-controls="pills-5" aria-selected="false">Certification
								
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="pills-6-tab" data-toggle="pill" data-target="#pills-6" type="button" role="tab" aria-controls="pills-6" aria-selected="false">Support
							</button>
						</li>
					</ul>
						<div class="tab-content" id="pills-tabContent">
						<div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							
						
							<div id="accordion" class="myaccordion">
								<div class="card">
								<div class="card-header" id="headingOne">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span class="overflowing_text">
												What is a git repository?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
									<div class="card-body">
									<p>A repository is a workspace for a single project. It’s like a directory which will not only hold your file/ files but it’ll also track the changes occurring to each file. The owner is the person who creates a repository and only the owner can
										delete it. If you are working in a team, admin can delete the repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingTwo">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<span class="overflowing_text">What is git remote?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
									<div class="card-body">
									<p>Git remote is the server where git repository is hosted. We can have multiple remotes for a single repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingThree">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<span class="overflowing_text">
												What is the maximum size of repository?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
									<div class="card-body">
									<p>Repo size of less than 1GB must work fine for all platforms GitHub, Bitbucket, GitLab, etc. </p>
									</div>
								</div>
								</div>

								<div class="card">
								<div class="card-header" id="headingFour">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<span class="overflowing_text">What is the maximum number of files we can store inside a single git
													repository?</span>
													<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
									<div class="card-body">
									<p>There is no real limit, however there’s a practical size limit that is if you are working with big files it’ll get slow and if you’ve a lot of files, scans can also get slow. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingFive">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
												<span class="overflowing_text">
												What should be written in the git README file?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
									<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
										<div class="card-body">
										<p>A README is often the first item a visitor will see when visiting your repository. README files typically include information on:
											<ul>
											<li>What the project does</li>
											<li>Why the project is useful</li>
											<li>How users can get started with the project</li>
											<li>Where users can get help with your project</li>
											<li>Who maintains and contributes to the project?</li>
											</ul>

										</p>
										</div>
									</div>
								</div>
							</div>



						</div>
						<div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
							
							<div id="accordion" class="myaccordion">
								<div class="card">
								<div class="card-header" id="headingOne">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span class="overflowing_text">
												What is a git repository?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
									<div class="card-body">
									<p>A repository is a workspace for a single project. It’s like a directory which will not only hold your file/ files but it’ll also track the changes occurring to each file. The owner is the person who creates a repository and only the owner can
										delete it. If you are working in a team, admin can delete the repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingTwo">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<span class="overflowing_text">What is git remote?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
									<div class="card-body">
									<p>Git remote is the server where git repository is hosted. We can have multiple remotes for a single repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingThree">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<span class="overflowing_text">
												What is the maximum size of repository?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
									<div class="card-body">
									<p>Repo size of less than 1GB must work fine for all platforms GitHub, Bitbucket, GitLab, etc. </p>
									</div>
								</div>
								</div>

								<div class="card">
								<div class="card-header" id="headingFour">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<span class="overflowing_text">What is the maximum number of files we can store inside a single git
													repository?</span>
													<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
									<div class="card-body">
									<p>There is no real limit, however there’s a practical size limit that is if you are working with big files it’ll get slow and if you’ve a lot of files, scans can also get slow. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingFive">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
												<span class="overflowing_text">
												What should be written in the git README file?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
									<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
										<div class="card-body">
										<p>A README is often the first item a visitor will see when visiting your repository. README files typically include information on:
											<ul>
											<li>What the project does</li>
											<li>Why the project is useful</li>
											<li>How users can get started with the project</li>
											<li>Where users can get help with your project</li>
											<li>Who maintains and contributes to the project?</li>
											</ul>

										</p>
										</div>
									</div>
								</div>
							</div>

						</div>
						<div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
							
							<div id="accordion" class="myaccordion">
								<div class="card">
								<div class="card-header" id="headingOne">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span class="overflowing_text">
												What is a git repository?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
									<div class="card-body">
									<p>A repository is a workspace for a single project. It’s like a directory which will not only hold your file/ files but it’ll also track the changes occurring to each file. The owner is the person who creates a repository and only the owner can
										delete it. If you are working in a team, admin can delete the repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingTwo">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<span class="overflowing_text">What is git remote?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
									<div class="card-body">
									<p>Git remote is the server where git repository is hosted. We can have multiple remotes for a single repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingThree">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<span class="overflowing_text">
												What is the maximum size of repository?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
									<div class="card-body">
									<p>Repo size of less than 1GB must work fine for all platforms GitHub, Bitbucket, GitLab, etc. </p>
									</div>
								</div>
								</div>

								<div class="card">
								<div class="card-header" id="headingFour">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<span class="overflowing_text">What is the maximum number of files we can store inside a single git
													repository?</span>
													<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
									<div class="card-body">
									<p>There is no real limit, however there’s a practical size limit that is if you are working with big files it’ll get slow and if you’ve a lot of files, scans can also get slow. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingFive">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
												<span class="overflowing_text">
												What should be written in the git README file?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
									<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
										<div class="card-body">
										<p>A README is often the first item a visitor will see when visiting your repository. README files typically include information on:
											<ul>
											<li>What the project does</li>
											<li>Why the project is useful</li>
											<li>How users can get started with the project</li>
											<li>Where users can get help with your project</li>
											<li>Who maintains and contributes to the project?</li>
											</ul>

										</p>
										</div>
									</div>
								</div>
							</div>

						</div>

						<div class="tab-pane fade" id="pills-4" role="tabpanel" aria-labelledby="pills-4-tab">
							
							<div id="accordion" class="myaccordion">
								<div class="card">
								<div class="card-header" id="headingOne">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span class="overflowing_text">
												What is a git repository?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
									<div class="card-body">
									<p>A repository is a workspace for a single project. It’s like a directory which will not only hold your file/ files but it’ll also track the changes occurring to each file. The owner is the person who creates a repository and only the owner can
										delete it. If you are working in a team, admin can delete the repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingTwo">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<span class="overflowing_text">What is git remote?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
									<div class="card-body">
									<p>Git remote is the server where git repository is hosted. We can have multiple remotes for a single repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingThree">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<span class="overflowing_text">
												What is the maximum size of repository?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
									<div class="card-body">
									<p>Repo size of less than 1GB must work fine for all platforms GitHub, Bitbucket, GitLab, etc. </p>
									</div>
								</div>
								</div>

								<div class="card">
								<div class="card-header" id="headingFour">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<span class="overflowing_text">What is the maximum number of files we can store inside a single git
													repository?</span>
													<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
									<div class="card-body">
									<p>There is no real limit, however there’s a practical size limit that is if you are working with big files it’ll get slow and if you’ve a lot of files, scans can also get slow. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingFive">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
												<span class="overflowing_text">
												What should be written in the git README file?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
									<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
										<div class="card-body">
										<p>A README is often the first item a visitor will see when visiting your repository. README files typically include information on:
											<ul>
											<li>What the project does</li>
											<li>Why the project is useful</li>
											<li>How users can get started with the project</li>
											<li>Where users can get help with your project</li>
											<li>Who maintains and contributes to the project?</li>
											</ul>

										</p>
										</div>
									</div>
								</div>
							</div>

						</div>

						<div class="tab-pane fade" id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab">
							
							<div id="accordion" class="myaccordion">
								<div class="card">
								<div class="card-header" id="headingOne">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span class="overflowing_text">
												What is a git repository?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
									<div class="card-body">
									<p>A repository is a workspace for a single project. It’s like a directory which will not only hold your file/ files but it’ll also track the changes occurring to each file. The owner is the person who creates a repository and only the owner can
										delete it. If you are working in a team, admin can delete the repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingTwo">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<span class="overflowing_text">What is git remote?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
									<div class="card-body">
									<p>Git remote is the server where git repository is hosted. We can have multiple remotes for a single repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingThree">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<span class="overflowing_text">
												What is the maximum size of repository?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
									<div class="card-body">
									<p>Repo size of less than 1GB must work fine for all platforms GitHub, Bitbucket, GitLab, etc. </p>
									</div>
								</div>
								</div>

								<div class="card">
								<div class="card-header" id="headingFour">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<span class="overflowing_text">What is the maximum number of files we can store inside a single git
													repository?</span>
													<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
									<div class="card-body">
									<p>There is no real limit, however there’s a practical size limit that is if you are working with big files it’ll get slow and if you’ve a lot of files, scans can also get slow. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingFive">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
												<span class="overflowing_text">
												What should be written in the git README file?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
									<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
										<div class="card-body">
										<p>A README is often the first item a visitor will see when visiting your repository. README files typically include information on:
											<ul>
											<li>What the project does</li>
											<li>Why the project is useful</li>
											<li>How users can get started with the project</li>
											<li>Where users can get help with your project</li>
											<li>Who maintains and contributes to the project?</li>
											</ul>

										</p>
										</div>
									</div>
								</div>
							</div>

						</div>

						<div class="tab-pane fade" id="pills-6" role="tabpanel" aria-labelledby="pills-6-tab">
							
							<div id="accordion" class="myaccordion">
								<div class="card">
								<div class="card-header" id="headingOne">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne"><span class="overflowing_text">
												What is a git repository?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordion">
									<div class="card-body">
									<p>A repository is a workspace for a single project. It’s like a directory which will not only hold your file/ files but it’ll also track the changes occurring to each file. The owner is the person who creates a repository and only the owner can
										delete it. If you are working in a team, admin can delete the repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingTwo">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
												<span class="overflowing_text">What is git remote?</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
									<div class="card-body">
									<p>Git remote is the server where git repository is hosted. We can have multiple remotes for a single repository. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingThree">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
												<span class="overflowing_text">
												What is the maximum size of repository?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
									<div class="card-body">
									<p>Repo size of less than 1GB must work fine for all platforms GitHub, Bitbucket, GitLab, etc. </p>
									</div>
								</div>
								</div>

								<div class="card">
								<div class="card-header" id="headingFour">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
												<span class="overflowing_text">What is the maximum number of files we can store inside a single git
													repository?</span>
													<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
								<div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
									<div class="card-body">
									<p>There is no real limit, however there’s a practical size limit that is if you are working with big files it’ll get slow and if you’ve a lot of files, scans can also get slow. </p>
									</div>
								</div>
								</div>
								<div class="card">
								<div class="card-header" id="headingFive">
									<h2 class="mb-0">
									<button class="d-flex align-items-center justify-content-between btn btn-link collapsed" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
												<span class="overflowing_text">
												What should be written in the git README file?
												</span>
												<i class="fa" aria-hidden="true"></i>
											</button>
									</h2>
								</div>
									<div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordion">
										<div class="card-body">
										<p>A README is often the first item a visitor will see when visiting your repository. README files typically include information on:
											<ul>
											<li>What the project does</li>
											<li>Why the project is useful</li>
											<li>How users can get started with the project</li>
											<li>Where users can get help with your project</li>
											<li>Who maintains and contributes to the project?</li>
											</ul>

										</p>
										</div>
									</div>
								</div>
							</div>

						</div>


					</div>


				</div>
			</div>
		</div>
	</div> -->



    <!-- <section class="faq-section" id="FAQ">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="faq-tag">🎓 QUICK ANSWERS</div>
                    <h2 class="faq-title">Frequently Asked Questions</h2>

                    <div class="accordion" id="accordionExample">
                        <div class="card">
                            <div class="card-header" id="heading1">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left" type="button"
                                        data-toggle="collapse" data-target="#collapse1"
                                        aria-expanded="true">
                                        Can You Really Get a Govt Job with an Online BBA?
                                    </button>
                                </h2>
                            </div>
                            <div id="collapse1" class="collapse show" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes, absolutely. As per UGC guidelines, an online BBA from a recognized university is 100% valid for all government exams such as UPSC, SSC, Banking, Railways, and PSU jobs. It carries the same legal value as a regular on-campus degree.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading2">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse2">
                                    What is an Online BBA Degree in India?
                                </button>
                            </div>
                            <div id="collapse2" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    An Online BBA is a three-year undergraduate management program delivered through a Learning Management System (LMS). It includes live webinars, recorded lectures, digital assessments, and interactive sessions, allowing students to earn a professional degree without attending a physical campus.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading3">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse3">
                                    Which University is Best for an Online BBA in India?
                                </button>
                            </div>
                            <div id="collapse3" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Shobhit University is a leading choice for Online BBA programs. With a NAAC ‘A’ Grade accreditation and an industry-oriented curriculum designed with inputs from CA firms, Shobhit ensures students are job-ready from the very first year.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading4">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse4">
                                    Can I Get a Job After an Online BBA?
                                </button>
                            </div>
                            <div id="collapse4" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. Leading recruiters such as Accenture, IBM, TCS, and HDFC Bank hire Online BBA graduates. Since students can work or intern alongside their studies, many online graduates gain more real-world experience than regular students, making them highly employable.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading5">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse5">
                                    Online BBA vs. Regular BBA: What’s the Difference?
                                </button>
                            </div>
                            <div id="collapse5" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    The primary difference lies in the mode of delivery. A regular BBA requires physical attendance and higher campus-related costs, while an Online BBA offers the same UGC-approved degree at a significantly lower cost with the flexibility to work while studying.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading6">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse6">
                                    Is BBA available online?
                                </button>
                            </div>
                            <div id="collapse6" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. Many top-tier Indian and international universities offer Bachelor of Business Administration (BBA) programs entirely online. These programs use digital Learning Management Systems (LMS) to deliver live lectures, recorded sessions, and study materials.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading7">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse7">
                                    Can I get a BBA degree online?
                                </button>
                            </div>
                            <div id="collapse7" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Absolutely. You can complete the entire course, including examinations (usually proctored online), and receive a degree certificate from the comfort of your home.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading8">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse8">
                                    Is online BBA valid in India?
                                </button>
                            </div>
                            <div id="collapse8" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes, 100%. According to the University Grants Commission (UGC), degrees earned through online mode from recognized universities are treated as equivalent to regular on-campus degrees for all purposes, including employment and further studies.
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-header" id="heading9">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse9">
                                    Is online BBA 3 or 4 years?
                                </button>
                            </div>
                            <div id="collapse9" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    <h4 class="fs-5">In 2026, it can be both.</h4>
                                    <ul>
                                        <li><span class="fw-bold">3-Year Track:</span> The traditional route, ideal for those wanting to enter the workforce quickly.</li>
                                        <li><span class="fw-bold">4-Year Track:</span> Introduced under the National Education Policy (NEP) 2020, this "Honours with Research" pathway is perfect for students planning to study abroad or skip a year of their Master’s degree.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header" id="heading10">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse10">
                                    Does UGC approve online degrees?
                                </button>
                            </div>
                            <div id="collapse10" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. The UGC, through its Distance Education Bureau (DEB), maintains a list of universities authorized to offer online programs. Always check if your chosen university is "UGC-DEB Approved" before enrolling.
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header" id="heading11">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse11">
                                    Is an Online Degree Valid for Government Jobs?
                                </button>
                            </div>
                            <div id="collapse11" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. An online BBA degree is fully valid for appearing in competitive exams like UPSC (IAS/IPS), SSC, Banking (IBPS/SBI), Railways, and other state government recruitments, provided the degree is from a UGC-recognized institution.
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header" id="heading12">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse12">
                                    Is Shobhit University BBA valid?
                                </button>
                            </div>
                            <div id="collapse12" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes. Shobhit Institute of Engineering & Technology (Deemed-to-be University) is UGC-recognized and NAAC 'A' Grade accredited. Their online BBA program follows all regulatory guidelines, making the degree valid for jobs and higher education globally.
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header" id="heading13">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse13">
                                    Does an online BBA have value?
                                </button>
                            </div>
                            <div id="collapse13" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    Yes, it does. Beyond the legal validity, recruiters increasingly value online graduates for their multitasking abilities, digital literacy, and time-management skills. Many students use the flexibility of an online BBA to complete professional certifications or internships simultaneously, which significantly boosts their resume.
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header" id="heading14">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse14">
                                    Which BBA college gives 100% placement in India?
                                </button>
                            </div>
                            <div id="collapse14" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    <p>While "100% placement" is a strong claim, several top online universities offer 100% placement assistance. Leading names include:</p>
                                   <ul>
                                        <li>Shobhit University</li>
                                        <li>Amity University Online</li>
                                        <li>Manipal University Jaipur (Online Manipal)</li>
                                        <li>IGNOU</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card">
                            <div class="card-header" id="heading15">
                                <button class="btn btn-link btn-block text-left collapsed"
                                    data-toggle="collapse" data-target="#collapse15">
                                    Which university is best for an online BBA degree?
                                </button>
                            </div>
                            <div id="collapse15" class="collapse" data-parent="#accordionExample">
                                <div class="card-body">
                                    <p>The "best" depends on your goals:</p>
                                    <ul class="bacic-list">
                                        <li>For Job Readiness: Shobhit University for its 1-year paid internship and accounting certifications.</li>
                                        <li>For Global Brand: Amity University Online or Manipal University.</li>
                                        <li>For Affordability: IGNOU.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section> -->



    <div class="section-about">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>About Us</h2>
                    <p class="text-white mb-3">ICA Edu Skills, India’s leading career-focused training institute, has
                        entered into a landmark strategic alliance as the official skilling partner for Shobhit
                        University, a prestigious NAAC ‘A’ accredited institution. This collaboration is designed to
                        bridge the gap between traditional academic degrees and corporate reality through a
                        "Work-Integrated Learning" model. By merging Shobhit’s academic prestige with ICA’s practical
                        expertise, we are launching a revolutionary BBA in Finance & Accounting that ensures students
                        are job-ready the moment they graduate.</p>
                    <p class="text-white">This initiative goes beyond standard education by empowering students to
                        master critical industry tools like SAP, GST, and TallyPrime while earning their degree. Our
                        shared vision is to dismantle the barriers between education and employment, moving away from
                        theoretical learning toward hands-on, industry-relevant training. We are committed to ensuring
                        that every graduate is not just a degree holder, but a skilled professional fully prepared to
                        lead and excel in the modern finance landscape.</p>
                </div>
            </div>
        </div>
    </div>




    <footer>
        <section id="footer-area" class="footer-area-section">
            <div class="container">
                <div class="footer-content pb10">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="footer-widget">
                                <div class="footer-logo mb35">
                                    <img src="{{url('assets/images/logo.png')}}" alt="">
                                </div>
                                <div class="footer-about-text">
                                    {!! get_theme_setting('footer_description') !!}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="footer-widget">
                                <div class="footer-menu ul-li-block">
                                    <h2 class="widget-title">Important Links</h2>
                                    <ul>
                                        {!! menu('important_links') !!}
                                    </ul>
                                </div>

                            </div>

                            <div class="footer-menu ul-li-block">
                                <h2 class="widget-title">Company Info</h2>
                                <ul>
                                    @foreach ($footerMenu as $key => $menuItem)
                                        <li><a target="_blank" href="{{ url($key) }}"><i
                                                    class="fas fa-caret-right"></i>{{ $menuItem }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="footer-social ul-li">
                                <h2 class="widget-title">Social Network</h2>
                                <ul>
                                    <li><a href="{{ get_theme_setting('facebook') }}"><i
                                                class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="{{ get_theme_setting('instagram') }}"><i
                                                class="fab fa-instagram"></i></a></li>
                                    <li><a href="{{ get_theme_setting('twitter') }}"><i class="fab fa-twitter"></i></a>
                                    </li>
                                    <li><a href="{{ get_theme_setting('linkedin') }}"><i
                                                class="fab fa-linkedin"></i></a></li>
                                    <li><a href="{{ get_theme_setting('youtube') }}"><i class="fab fa-youtube"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- /footer-widget-content -->
                <div class="copy-right-menu">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="copy-right-text">
                                <p>{{ get_theme_setting('footer_about') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="copy-right-menu-item float-right ul-li">
                                <ul>
                                    <li><a href="{{ url('privacy-policy') }}">Privacy & Policy</a></li>
                                    <li><a href="{{ url('terms-conditions') }}">Term Of Service</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </footer>

    <!-- End of footer section

    ============================================= -->

    <div id="feedback">
        <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')">Enquire Now</a>
    </div>

    <!-- <div class="sticky-chat" style="position: fixed;right: 50px;bottom: 30px;z-index: 9;">
        <a href="https://api.whatsapp.com/send?phone=9831318675" ><img src="{{ url('/assets/images/whatsapp.svg') }}" ></img>
    </div> -->

    <div id="modelShare" class="white-popup mfp-hide">
        <h4> Share this page </h4>
        <p> Share this page’s details with your family and friends. </p>
        <div class="input-share-content">
            <div class="input-share">
                <input id="shareTextInput" type="text" value="{{url()->current()}}">
            </div>
            <div class="copy-link-btn">
                <a href="javascript:void(0)"> <i class="fa fa-copy"></i> Copy Link </a>
            </div>
        </div>
        <div class="social-share-content">
            <p class="social-icon">
                <a target="_blank" href="https://www.facebook.com/sharer/sharer.php?u={{url()->current()}}"> <i
                        class="fab fa-facebook-f" style="color:#316FF6"></i> </a>
            </p>
            <p class="social-icon">
                <a target="_blank"
                    href="https://www.linkedin.com/shareArticle?url={{url()->current()}}&title=Explore ICA Edu Skills">
                    <i class="fab fa-linkedin" style="color:#0A66C2"></i> </a>
            </p>
            <p class="social-icon">
                <a href="whatsapp://send?text=Explore ICA Edu Skills! {{url()->current()}}"
                    data-action="share/whatsapp/share"> <i class="fab fa-whatsapp"></i> </a>
            </p>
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
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    <script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/js/waypoints.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ url('assets/js/jquery-ui.js') }}"></script>
    <script src="{{ url('assets/js/ad-script.js') }}"></script>
    <script src="{{ url('assets/frontend/theme-v5/js/main.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script src="{{ url('assets/frontend/degree-course/js/custom.js') }}"></script>
</body>

</html>