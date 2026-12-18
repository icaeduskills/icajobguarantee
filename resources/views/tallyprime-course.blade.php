<!DOCTYPE html>
<html lang="zxx">
<head>
  <!-- favicon -->
  <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
  <!-- theme meta -->
    <title>{{ isset($contentMain->title)?$contentMain->title:'Accounts | Finance | Taxation | Courses | Training Institute' }}</title>
    <meta name="description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'' }}" />
    <link rel="canonical" href="{{url()->current()}}"/>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="{{ isset($contentMain->title)?$contentMain->title:'' }}">
    <meta name="robots" content="{{ isset($contentMain->robots)?$contentMain->robots:'' }}" />
    <meta name="google-site-verification" content="_Is7-guFC312LQs0E9yYfc90B7NW6Dx--HQZrLtBeLs" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:site_name" content="ICA Edu Skills" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ isset($contentMain->title)?$contentMain->title:'' }}" />
    <meta property="og:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'' }}" />
    <meta property="og:url" content="https://www.icajobguarantee.com/" />
    <meta property="og:image" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:image:secure_url" content="https://www.facebook.com/ICAJobguarantee" />
    <meta property="og:video" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta property="og:video:secure_url" content="https://www.youtube.com/channel/UC6WWqdZzUMAsZqTQHRyEj_A" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:site" content="@IcaSkills" />
    <meta name="twitter:title" content="{{ isset($contentMain->title)?$contentMain->title:'' }}" />
    <meta name="twitter:description" content="{{ isset($contentMain->meta_description)?$contentMain->meta_description:'' }}" />
    <meta name="twitter:creator" content="@IcaSkills" />
    <meta name="twitter:image" content="" />
    <meta name="twitter:label1" content="Written by" />
    <meta name="twitter:data1" content="ica-admin" />
    <meta name="twitter:label2" content="Est. reading time" />
    <meta name="twitter:data2" content="1 minute" />

    <!-- google font css -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    />
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&display=swap"
        rel="stylesheet"
    />

    <!-- styles -->
    <!-- Swiper slider -->
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/swiper/swiper-bundle.css') }}" />
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/font-awesome/v6/brands.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/font-awesome/v6/solid.css') }}" />
    <link rel="stylesheet" href="{{ url('assets/frontend/theme-v3/plugins/font-awesome/v6/fontawesome.css') }}" />
    
    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/css/lightgallery-bundle.min.css"/>
    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="https://www.icajobguarantee.com/assets/css/responsive.css" rel="stylesheet">
    <link href="{{ url('assets/frontend/tallyprime-course/css/main.css') }}" rel="stylesheet" />
    

</head>
<body>



<!-- Work By Soumen -->
<header class="custom-header-style">
    <div id="main-menu"  class="main-menu-container header-style-2">
        <div class="header-top">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-7">
                        
                    </div>
                    <div class="col-md-5 top-right-bar">
                        <div class="header-top-bar ul-li">
                            <ul>
                                <li><a href="mailto:info@icajobguarantee.com" ><i class="fas fa-envelope"></i>info@icajobguarantee.com</a></li>
                                <li><a href="https://www.icajobguarantee.com/contact-us" ><i class="fas fa-phone-square"></i> Call Us</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>	

<div class="main-banner" style="background-image: url({{ url('assets/frontend/tallyprime-course/img/landing-img-wrapper.png') }});">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7">
                <h1 class="mb-4 banner-heading">TallyPrime Course <br><span>Tally Training & Coaching</span></h1>
                <p class="banner-sub-heading">Learn TallyPrime with GST, TDS, Payroll & Inventory Management · 100% Job Assurance · 123K+ students trained</p>
                
                <div class="info-banner mt-4">
                    <div class="info-item">100% Job Guarantee</div>
                    <div class="info-item">4 Certifications</div>
                    <div class="info-item">10 Simulation Software</div>
                </div>

            </div>
            <div class="col-md-5">
                <div class="highlighted-content-wrapper text-center">
                    <div class="ad_banner_form_wrapeer bg-white" >
                        <div class="register-fomr-title text-center">
                            <h3 class="bold-font" style="font-size: 23px!important;"><span> Become a </span><br /> Certified Tally Professional </h3>
                            <p style="color: #222!important;" class="bold-font">Our experts will guide you through the right Tally Training process for a lucrative career ahead of you.</p>
                        </div>
                        <div class="register-form-area text-left" >
                            <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}" method="POST">
                                <div class="form_process" >
                                <div class="lead_steps step1 active">
                                    @include('common.leadCaptureFormField')
                                    <div class="form-group disclaimer text-left">
                                        <p style="margin:0">
                                            <input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox" class="" checked="">  I agree to receive updates on <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp. 
                                        </p>
                                        <p>
                                            <input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox" class="" checked=""> I agree to <a href="/privacy-policy" target="_blank">Privacy Policy</a> &amp; overriding DNC/NDNC request for Call/SMS. 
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
                <div class="number-bar" style="background-image: url({{ url('assets/frontend/yuva-pratibha-scholarship/images/number-bg.png') }});">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/number-bar-side.png') }}" alt="" class="img-fluid number-bar-side-img">
                    <div class="row">
                        <div class="col-lg-3">
                            
                        </div>
                        <div class="col-lg-9">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>123K+</h2>
                                    <h6>Tally Students</h6>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>27 Yrs</h2>
                                    <h6>Experience</h6>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>200+</h2>
                                    <h6>Centres</h6>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>100%</h2>
                                    <h6>Job Assurance</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<section class="student-reviews-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="student-reviews-wrapper-heading">Lorem ipsum dolor sit amet consectetur</h2>

            </div>
            <div class="col-lg-3">
                <div class="student-reviews-bar">
                    <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                    <h3>Madhura Toraskar</h3>
                    <h4>Accounting CA</h4>
                    <h5>Wealth Cafe</h5>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="student-reviews-bar">
                    <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                    <h3>Madhura Toraskar</h3>
                    <h4>Accounting CA</h4>
                    <h5>Wealth Cafe</h5>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="student-reviews-bar">
                    <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                    <h3>Madhura Toraskar</h3>
                    <h4>Accounting CA</h4>
                    <h5>Wealth Cafe</h5>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="student-reviews-bar">
                    <img src="https://placehold.co/100x100" alt="" class="img-fluid">
                    <h3>Madhura Toraskar</h3>
                    <h4>Accounting CA</h4>
                    <h5>Wealth Cafe</h5>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-option-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="option-bar">
                    <div class="icon-bar">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/job-offer-icon.webp') }}" alt="" class="img-fluid">
                    </div>
                    <h5 class="card-title">100% Job Guarantee</h5>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="option-bar">
                    <div class="icon-bar">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/job-offer-icon.webp') }}" alt="" class="img-fluid">
                    </div>
                    <h5 class="card-title">TallyPrime v3.0</h5>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="option-bar">
                    <div class="icon-bar">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/job-offer-icon.webp') }}" alt="" class="img-fluid">
                    </div>
                    <h5 class="card-title">90% Practical</h5>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="option-bar">
                    <div class="icon-bar">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/interview-icon.webp') }}" alt="" class="img-fluid">
                    </div>
                    <h5 class="card-title">Mock Interviews</h5>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="option-bar">
                    <div class="icon-bar">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/nsdc-certificate.webp') }}" alt="" class="img-fluid">
                    </div>
                    <h5 class="card-title">NSDC Certificate</h5>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="option-bar">
                    <div class="icon-bar">
                        <img src="{{ url('assets/frontend/tallyprime-course/img/job-offer-icon.webp') }}" alt="" class="img-fluid">
                    </div>
                    <h5 class="card-title">Real Life Projects</h5>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- <section class="section-real-life-project">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2>Lorem ipsum dolor sit amet consectetur</h2>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <img src="https://placehold.co/100x100" alt="..." class="img-fluid">
                    <div class="card-body">
                        <h5 class="card-title">100% Job Guarantee</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <img src="https://placehold.co/100x100" alt="..." class="img-fluid">
                    <div class="card-body">
                        <h5 class="card-title">TallyPrime v3.0</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <img src="https://placehold.co/100x100" alt="..." class="img-fluid">
                    <div class="card-body">
                        <h5 class="card-title">90% Practical</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <img src="https://placehold.co/100x100" alt="..." class="img-fluid">
                    <div class="card-body">
                        <h5 class="card-title">Mock Interviews</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <img src="https://placehold.co/100x100" alt="..." class="img-fluid">
                    <div class="card-body">
                        <h5 class="card-title">NSDC Certificate</h5>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <img src="https://placehold.co/100x100" alt="..." class="img-fluid">
                    <div class="card-body">
                        <h5 class="card-title">Real Life Projects</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->


<section class="section-lectures-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <img src="https://placehold.co/600x600" alt="" class="img-fluid">
            </div>
            <div class="col-lg-6">
                <h2>TallyPrime + GST Course</h2>
                <h4>Learn Tally GST with Tally Prime GST course which covers the all Tally Prime modules together with GST, TDS, Returns Filing, PF, ESI, Payroll, Bill of Materials, Purchase and Sales Cycles, Backup/Restore and Security etc</h4>

                <ul>
                    <li>Eligibility: 12+/Graduate</li>
                    <li>Course Type: Short Term</li>
                    <li>Delivery Mode: Classroom/Offline/Hybrid</li>
                    <li>Category: Skill Development</li>
                    <li>Difficulty Level: Beginner</li>
                    <li>No. of Lectures: 16 Lectures</li>
                    <li>Duration: 3 Months</li>
                    <li>Doubt Clearing Session: Yes</li>
                </ul>

            </div>
        </div>
    </div>
</section>



<section class="section-payroll-reports">
    <div class="container">
        <div class="row">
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



<section class="section-certificate-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <img src="/assets/frontend/tallyprime-course/img/tally-certificate.webp" alt="" class="img-fluid">
            </div>
             <div class="col-lg-6">
                <h2>Certified Tally Professional</h2>
                <p>Jointly certified by ICA Edu Skills and National Skill Development Corporation (NSDC). Industry-recognised credential that validates your TallyPrime + GST expertise.</p>
            </div>
        </div>
    </div>
</section>



<section class="section-activities-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2>Lorem ipsum dolor sit amet consectetur adipisicing elit</h2>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/landing-img-wrapper.png" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Mock Interviews</h4>
                        <p>Industry interview simulations</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Journal Entry Test</h4>
                        <p>Live JET assessments in centre</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Speak Out Bowled Out</h4>
                        <p>Group discussion sessions</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Personality Development</h4>
                        <p>Communication & grooming workshops</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Microsoft Excel Test</h4>
                        <p>Assessed Excel skill challenge</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Tally Ka Boss</h4>
                        <p>Tally entry speed & accuracy test</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>Industry Visit</h4>
                        <p>Visits to corporate offices & firms</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 px-2">
                <div class="card activities-card">
                    <img src="assets/frontend/tallyprime-course/img/job-offer-icon.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h4>+ More Activities</h4>
                        <p>Ongoing at all ICA centres</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="section-faq-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2 class="faq-wrapper-heading mb-5">Lorem ipsum dolor, sit amet</h2>
            </div>
            <div class="col-lg-12">
                <div class="accordion" id="accordionExample">
                    <div class="card">
                        <div class="card-header" id="headingOne">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            Collapsible Group Item #1
                            </button>
                        </h2>
                        </div>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                        <div class="card-body">
                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium cupiditate non quis commodi, accusamus vero necessitatibus! Excepturi totam assumenda nemo alias. Eligendi minima veniam mollitia, et excepturi repellendus ipsum odio.
                        </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" id="headingTwo">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Collapsible Group Item #2
                            </button>
                        </h2>
                        </div>
                        <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                        <div class="card-body">
                            Some placeholder content for the second accordion panel. This panel is hidden by default.
                        </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header" id="headingThree">
                        <h2 class="mb-0">
                            <button class="btn btn-link btn-block text-left collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Collapsible Group Item #3
                            </button>
                        </h2>
                        </div>
                        <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                        <div class="card-body">
                            And lastly, the placeholder content for the third and final accordion panel. This panel is hidden by default.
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
                        <h2>Join TallyPrime course 100% job assurance</h2>
                        <p>3-month programme · 200+ centres · NSDC certified</p>

                        <!-- Arrow Shape -->
                        <div class="curve-arrow">
                            <svg width="180" height="70" viewBox="0 0 180 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 55C45 72 120 68 165 10" 
                                      stroke="rgba(255,255,255,0.6)" 
                                      stroke-width="2.5" 
                                      stroke-linecap="round"/>
                                <path d="M158 9H166V17" 
                                      stroke="rgba(255,255,255,0.6)" 
                                      stroke-width="2.5" 
                                      stroke-linecap="round"/>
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
    let isEnableOtp = {{ (get_theme_setting('enable_otp') == "1")?$contentMain->enable_otp:get_theme_setting('enable_otp') }}
    let isAjaxSubmit = "{{ get_theme_setting('ajax_submit') }}"
</script>

<!-- jQuery -->

<!-- <script src="{{ url('assets/frontend/theme-v3/plugins/jquery/jquery.min.js') }}"></script> -->

<!-- Swiper JS -->
<script src="{{ url('assets/js/jquery-2.1.4.min.js') }}"></script>
<script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script type="text/javascript" src="https://app.cognocart.com/files/deploy/embed_chatbot_47.js"></script>
<script src="{{ url('assets/js/popper.min.js') }}"></script>
<script src="{{ url('assets/js/jarallax.js') }}"></script>
<!-- Owl Carousel -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/lightgallery.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/lg-video.js@2.2.0/dist/lg-video.min.js"></script>
<script src="{{ url('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ url('assets/js/lightbox.js') }}"></script>
<script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
<script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
<script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
<script src="{{ url('assets/js/waypoints.min.js') }}"></script>
<script src="{{ url('assets/js/jquery-ui.js') }}"></script>
<script src="{{ url('assets/frontend/theme-v3/plugins/swiper/swiper-bundle.js') }}"></script>
<script src="{{ url('assets/frontend/theme-v3/plugins/shufflejs/shuffle.js') }}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
<!-- Main Script -->
<!-- <script src="{{ url('assets/js/ad-script.js') }}"></script> -->
<script src="{{ url('assets/frontend/tallyprime-course/js/main.js') }}"></script>
</body>
</html>