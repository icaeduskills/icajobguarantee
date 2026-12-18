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
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/css/lightgallery-bundle.min.css"/>
    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="https://www.icajobguarantee.com/assets/css/responsive.css" rel="stylesheet">
    <link href="{{ url('assets/frontend/theme-v4/css/main.css') }}" rel="stylesheet" />
    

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

<div class="main-banner" style="background-image: url({{ url('assets/frontend/theme-v4/images/landing-banner-back.webp') }});">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7">
                <img src="https://www.icajobguarantee.com/assets/images/logo.png" alt="ICA Edu Skills">
                <h2 class="mb-4 fs-1 mt-4 fw-bold banner-heading">Best Industrial Accounting Courses In India</h2>
                <h6 class="text-black">Enroll in ICA's accounting, taxation, and finance courses to acquire practical skills, earn industry-recognized certifications, and receive placement support to land your first dream job.</h6>


                <h5 class="text-black mb-3 mt-3">Authorised Training Partner of</h5>
                <div class="banner-logo">
                    <div class="row">
                        <div class="col-lg-3 col-6 my-2">
                            <img src="{{ url('assets/frontend/theme-v4/images/nsdc-logo.webp') }}" height="auto" width="100%" alt="" />
                        </div>
                        <div class="col-lg-3 col-6 my-2">
                            <img src="https://www.icacourse.in/assets/frontend/images/accounting/sap-fico-logo.webp" height="auto" width="100%" alt="" />
                        </div>
                        <div class="col-lg-3 col-6 my-2">
                            <img src="https://www.icacourse.in/assets/frontend/images/accounting/zoho-logo.webp" height="auto" width="100%" alt="" />
                        </div>
                        <div class="col-lg-3 col-6 my-2">
                            <img src="https://www.icacourse.in/assets/frontend/images/accounting/ms-logo.webp" height="auto" width="100%" alt="" />
                        </div>
                    </div>
                </div>
                
                <div class="info-banner mt-4">
                    <div class="info-item">100% Job Guarantee</div>
                    <div class="info-item">4 Certifications</div>
                    <div class="info-item">10 Simulation Software</div>
                </div>

                <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-landing mt-lg-5 mt-4 text-white cta-btn" style="color: #20104b;">Choose The Right Course</a>
                <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-landing mt-lg-5 mt-4 text-white cta-btn">Download Placement Report</a>

            </div>
            <div class="col-xl-5 my-4 text-center">
                <img src="{{ url('assets/frontend/theme-v4/images/banner-right.png') }}" alt="Video" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<section class="section-certificates">
    <div class="container">
        <div class="row justified-content-center">
            <div class="col-lg-12">
                <div class="text-center mb-5">
                    <h6>Skyrocket Your Career with Our practice oriented Accounts & Taxation Course</h6>
                    <h3 class="text-highlight fw-bold">Where Talent Meets Opportunities</h3>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-md-4 mb-3">
                        <div class="number-box">
                            <h2>500<span>K+</span></h2>
                            <p>Satisfied Students</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-4 mb-3">
                        <div class="number-box">
                            <h2>30</h2>
                            <p>Placement Offices</p>
                        </div>
                    </div>
                    <div class="col-xl-4 col-md-4 mb-3">
                        <div class="number-box">
                            <h2>10<span>K+</span></h2>
                            <p>Campus Interviews</p>
                        </div>
                    </div>
                </div>

                <!-- <div class="row">
                    <div class="col-lg-12">
                        <div class="container py-5">
                            <div class="owl-carousel owl-theme student-slider">
                                
                                <div class="card rounded-4">
                                <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Sthita Patnaik</h5>
                                        <p class="card-text mb-0">works at</p>
                                    </div>
                                    <div>
                                        <img src="https://placehold.co/100x20" alt="...">
                                    </div>
                                    </div>
                                </div>
                                </div>

                                
                                <div class="card rounded-4">
                                <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="card-title mb-0">Rahul Verma</h5>
                                        <p class="card-text mb-0">works at</p>
                                    </div>
                                    <div>
                                        <img src="https://placehold.co/100x20" alt="...">
                                    </div>
                                    </div>
                                </div>
                                </div>

                                
                                <div class="card rounded-4">
                                    <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h5 class="card-title mb-0">Neha Gupta</h5>
                                            <p class="card-text mb-0">works at</p>
                                        </div>
                                        <div>
                                            <img src="https://placehold.co/100x20" alt="...">
                                        </div>
                                        </div>
                                    </div>
                                </div>

                                
                                <div class="card rounded-4">
                                    <img src="https://placehold.co/600x450" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <h5 class="card-title mb-0">Neha Gupta</h5>
                                            <p class="card-text mb-0">works at</p>
                                        </div>
                                        <div>
                                            <img src="https://placehold.co/100x20" alt="...">
                                        </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div> -->
            </div>
        </div>
        <div class="row">
            <div class="col-lg-8">
                <div class="text-center my-5">
                    <h6>Land Your Dream Job with Expert Guidance</h6>
                    <h3 class="text-highlight fw-bold mt-3 mb-4">Our Alumni work with <span>Brands Like</span></h3>    
                    <p>We ensure that our students are placed among the best companies in the industry to have a bright future in their career. So we offer grooming and best in class placement opportunities for our students.</p>                
                </div>
                <div class="row row-cols-2 row-cols-md-5 g-4">
                    <div class="slider-container">
                        <div class="slider-track" id="logo-track">

                            @foreach(getRecruiters() as $key => $value)
                            <img src="{{ getSizedImage('',$value->featured_image) }}" alt="logo">
                            @if($key == count(getRecruiters())/2) @break; @endif
                            @endforeach

                        </div>
                    </div>
                    <div class="slider-left">
                        <div class="slider-track-left" id="logo-track">
                            @foreach(getRecruiters() as $key => $value)
                            @if($key >= count(getRecruiters())/2)
                            <img src="{{ getSizedImage('',$value->featured_image) }}" alt="logo">
                            @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-landing mt-5 text-white cta-btn">Download Placement Report</a>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-career">
    <div class="container">
        <div class="row box-center">
            <div class="col-lg-11">
                <div class="text-center mb-5">
                    <h6>See which course suits your learning style, schedule your career path</h6>
                    <h3 class="text-highlight fw-bold">Which <span>Accounting or Taxation Course</span> Is Right For You Right for You?</h3>
                </div>

                <div class="row mt-4">
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-md-6 col-xs-12">
                                <div class="card rounded-4 overflow-hidden mb-3">
                                    <img src="https://www.icajobguarantee.com/public/upload/2024-02-05/certified-industrial-accountant.webp" class="card-img-top" alt="">
                                    <div class="card-body bg-light">
                                        <div class="course-meta">
                                            <span class="course-category bold-font"><i class="fas fa-user"></i> 279.3k Students</span>
                                            <div class="course-rate ul-li">
                                                <ul>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="item">
                                                <div class="course-title">
                                                    <h5 class="card-title mb-0 fs-6 fw-semibold">Certified Industrial Accountant</h5>
                                                </div>
                                                <div class="course-meta mt10 ">
                                                    <span class="course-category"><a href="#"><i class="fas fa-clock"></i> 12 Months</a></span>
                                                    <span class="course-author"><a href="#"><i class="fas fa-book"></i> 7 Modules</a></span>
                                                </div>
                                                <a href="javascript:void(0)" onclick="lead_capture_form_btn('',21)" class="btn btn-landing mt-4 w-100">Download Brochure</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-xs-12">
                                <div class="card rounded-4 overflow-hidden  mb-3">
                                    <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/certified-industrial--accountant-plus.webp" class="card-img-top" alt="">
                                    <div class="card-body bg-light">
                                        <div class="course-meta">
                                            <span class="course-category bold-font"><i class="fas fa-user"></i> 279.3k Students</span>
                                            <div class="course-rate ul-li">
                                                <ul>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                    <li><i class="fas fa-star"></i></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="item">
                                                <div class="course-title">
                                                    <h5 class="card-title mb-0 fs-6 fw-semibold">Certified Industrial Accountant - Plus</h5>
                                                </div>
                                                <div class="course-meta mt10 ">
                                                    <span class="course-category"><a href="#"><i class="fas fa-clock"></i> 18 Months</a></span>
                                                    <span class="course-author"><a href="#"><i class="fas fa-book"></i> 14 Modules</a></span>
                                                </div>
                                                <a href="javascript:void(0)" onclick="lead_capture_form_btn('',21)" class="btn btn-landing mt-4 w-100">Download Brochure</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-xl-4 col-md-12">
                        <div class="my-4">
                            <div class="ad_banner_form_wrapeer">
                                <div class="register-form-area text-left" >
                                    <p class="text-center mb-3">Speak to our Expert Counsellor</p>
                                    <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}" method="POST" enctype="multipart/form-data">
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
    </div>
</div>

<!-- <div class="section-outcomes2">
    <div class="container">
        <div class="row justified-content-center">
            <div class="col-lg-11">
                <div class="text-center mb-5">
                    <h6>See what suits your learning style, schedule & career path</h6>
                    <h3 class="text-highlight fw-bold">Which Accounting Course is <span>Right for You?</span></h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card-container">
                    <div class="card">
                    <img src="{{ url('/assets/frontend/videos/sriddha.webp') }}" alt="Sriddha">
                    <div class="text-overlay">Demo Text 1</div>
                    </div>
                    <div class="card">
                    <img src="{{ url('/assets/frontend/videos/piyali.webp') }}" alt="Piyali">
                    <div class="text-overlay">Demo Text 2</div>
                    </div>
                    <div class="card">
                    <img src="{{ url('/assets/frontend/videos/koyel.webp') }}" alt="Koyel">
                    <div class="text-overlay">Demo Text 3</div>
                    </div>
                    <div class="card">
                    <img src="{{ url('/assets/frontend/videos/sonali.webp') }}" alt="Sonali">
                    <div class="text-overlay">Demo Text 4</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="text-center">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-landing mt-5 text-white cta-btn">Start Your Career Journey Now!</a>
                </div>
            </div>
        </div>
    </div>
</div> -->

<div class="section-outcomes2">
  <div class="container">
    <div class="row justified-content-center">
      <div class="col-lg-11">
        <div class="text-center mb-5">
          <h6>See what suits your learning style, schedule & career path</h6>
          <h3 class="text-highlight fw-bold">Which Accounting Course is <span>Right for You?</span></h3>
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


<section class="section-tools">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="row">
                    <img src="{{ url('assets/frontend/theme-v4/images/10-software.webp') }}" style="border-radius: 12px;overflow: hidden;">
                </div>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <h6>Learn the Tools That Power the Accounting & Taxation Industry</h6>
                    <h3 class="text-highlight fw-bold mt-3 mb-4">Master 10 Simulation software That are essential to <span>Become an Accountant</span></h3>    
                    <p>Simulation software are the replica of real world government portals & tools which are essential in any company. Students can practice on these simulated environment to become accustomed with these tools.</p>                
                </div>
                <div class="text-center">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-landing mt-5 text-white cta-btn">Choose The Right Course</a>
                </div>
            </div>
            
        </div>
    </div>
</section>


<div class="section-outcomes2">
    <div class="container">
        <div class="industry-bar" style="background-image: url(images/learn-froem.webp);">
            <div class="row align-items-center">
                <div class="col-xl-3 col-md-4">
                    <img src="{{ url('assets/frontend/theme-v4/images/learn-from.webp') }}" alt="" class="img-fluid left-img">
                </div>
                <div class="col-xl-6 col-md-4">
                    <h2 class="text-white">Learn From Top Industry Leaders</h2>
                </div>
                <div class="col-xl-3 col-md-4">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-light rounded-pill px-4 py-3 cta-btn">Choose The Right Course</a>
                </div>
            </div>
        </div>
    </div>
</div>


<section class="section-digital-marketing">
    <div class="container">
        <div class="digital-marketing-bar">
            <div class="row">
              <div class="col-lg-10">
                  <div class="text-center">
                      <h6>Learn Tools That Power Your Taxation & Accounting Skills</h6>
                      <h3 class="text-highlight fw-bold mt-3 mb-4">Every Thing You Need To Know About <span>Accounts & Taxation</span> Courses</h3>    
                      <p>Our expert industry professionals train students to excel in their career of accounting and taxation. We offer industry oriented application based courses to our students to make them job ready.</p>                
                  </div>
              </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="{{ url('assets/frontend/theme-v4/images/accounting.png') }}" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3">Business Accounting</h4>
                    <p>Master business accounting, financial reporting, budgeting, taxation, and strategic planning.</p>
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="info-link">More Info</a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="{{ url('assets/frontend/theme-v4/images/budget.png') }}" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3">Tally Prime</h4>
                    <p>Learn TallyPrime for Streamline accounting, inventory, taxation, and business management.</p>
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="info-link">More Info</a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="{{ url('assets/frontend/theme-v4/images/gst.png') }}" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3">GST</h4>
                    <p>Master GST’s Compliance, filing, taxation, and practical business applications.</p>
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="info-link">More Info</a>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 col-12 my-4">
                <div class="marketing-box text-center">
                    <img src="{{ url('assets/frontend/theme-v4/images/sap.png') }}" alt="" class="img-fluid mb-3">
                    <h4 class="mb-3">SAP FICO</h4>
                    <p>Learn the concepts of financial accounting, controlling, and enterprise resource planning.</p>
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="info-link">More Info</a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section-person">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 my-4">
                <h6>Get The ICA Campus Experience</h6>
                <h3 class="text-highlight fw-bold mt-3 mb-4">Walk In  to our nearest ICA Campus</h3>
                <p class="text-black">Chat with our experts & get a free demo class.</p>
                <p class="text-black">Experience the vibe of campus before you join.</p>
            </div>
            <div class="col-lg-7 my-4">
                <div style="border: 1px solid;padding: 3px;border-radius: 7px;background: #ffffff;">
                    <img src="{{ url('/assets/frontend/theme-v4/images/campus.jpeg') }}" alt="" class="img-fluid rounded-4">
                </div>
            </div>
        </div>
    </div>
</section>

<div class="section-industry">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 my-4">
                <div class="sticky-top" data-sticky>
                    <h2 class="text-highlight mb-4">Why Accounting & Taxation is the <span>most secure career option</span></h2>
                    <p class="text-black">Demand for Finance professionals is always there in any industry irrespective of its volume of business and its a recession proof domain as without proper accounts maintenance businesses cannot operate smoothly.</p>
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-landing mt-2 text-white cta-btn">Get Brochure</a>
                </div>
            </div>
            <div class="col-lg-7 my-4">
                <div class="trend-bar border-bottom pb-5">
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/theme-v4/images/check-mark.png') }}" alt="..." class="img-fluid">
                        </div>
                        <div class="flex-grow-1 ml-3">
                            <h4>Check current openings in Accounts & Taxation </h4>
                            <p class="text-black">As per naukri.com, currently there are 2 lakh+ job openings in Accounting field in India.
                            <a href="javascript:void(0);" class="read-more">Read more</a>
                            </p>
                        </div>
                    </div>
                    <img src="https://www.icajobguarantee.com/public/upload/2025-09-04/total-job-opening.webp" alt="..." class="img-fluid">
                </div>
                <div class="trend-bar border-bottom py-5">
                    <div class="d-flex mb-4">
                        <div class="flex-shrink-0">
                            <img src="{{ url('assets/frontend/theme-v4/images/check-mark.png') }}" alt="..." class="img-fluid">
                        </div>
                        <div class="flex-grow-1 ml-3">
                            <h4>Check Our Classrooms</h4>
                            <p class="text-black">You can visit our training centers to have a live insights about our classroom training.</p>
                        </div>
                    </div>
                    
                    <div class="img-container">
                        <div class="img-track" id="logo-track">
                            <img src="https://www.icajobguarantee.com/public/upload/2025-08-19/2025-08-18-(1).webp" alt="logo" style="width: 300px;">
                            <img src="https://www.icajobguarantee.com/public/upload/2025-08-19/2025-04-11.webp" alt="logo" style="width: 300px;">
                            <img src="https://www.icajobguarantee.com/public/upload/2025-03-10/11.webp" alt="logo" style="width: 300px;">
                            <img src="https://www.icajobguarantee.com/public/upload/2025-03-10/10.webp" alt="logo" style="width: 300px;">
                            <img src="https://www.icajobguarantee.com/public/upload/2025-03-10/4.webp" alt="logo" style="width: 300px;">
                            
                            
                        </div>
                    </div>    


                </div>
            </div>
        </div>
    </div>
</div>



<div class="section-program-fees">
    <div class="container">
        <div class="fees-wrapper">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-3 col-md-4">
                    <img src="{{ url('assets/frontend/theme-v4/images/why-do.png') }}" alt="" class="img-fluid left-img">
                </div>
                <div class="col-xl-5 col-md-4 text-center">
                    <h2 class="text-white">Become a Complete Accounting Professional</h2>
                </div>
                <div class="col-xl-2 col-md-4 float-end">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-light rounded-pill px-4 py-3 cta-btn">Know More</a>
                </div>
            </div>
        </div>
       
    </div>
</div>

<section class="section-faq">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-12 text-center">
                <h2 class="text-highlight">Frequently Asked <span>Questions</span></h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="container faq-wrapper">
                    <div class="row">
                        <!-- Left Side Navigation -->
                        <div class="col-md-4 faq-left">
                        <div class="faq-nav">
                            <button class="active" data-tab="tab1">Accounts & Taxation Courses</button>
                            <!--button data-tab="tab2">Offline Digital Marketing Program</button-->
                        </div>
                        </div>

                        <!-- Right Side FAQ -->
                        <div class="col-md-8">
                        <!-- Tab 1 Content -->
                        <div class="accordion-box tab-content" id="tab1" style="display: block;">
                            <div class="accordion-item">
                                <div class="accordion-title">Q. What courses does ICA Edu Skills offer? <span class="accordion-icon">▼</span></div>
                                <div class="accordion-content">ICA Edu Skills provides job-oriented courses in Accounts, Finance, and Taxation, including Certified Industrial Accountant (CIA), TallyPrime, GST, SAP FICO, Advanced Excel, and Microsoft Office. These are available in online and classroom modes, designed to meet industry standards.</div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-title">Q. What is the eligibility for ICA courses? <span class="accordion-icon">▼</span></div>
                                <div class="accordion-content">Anyone who has completed 12th grade and is interested in a career in Accounts, Finance, or Taxation can enroll. No prior experience is required, making it accessible for beginners.</div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-title">Q. Do ICA courses offer placement support? <span class="accordion-icon">▼</span></div>
                                <div class="accordion-content">Yes, ICA provides 100% job assurance for long-term courses, including a 6-month internship and access to 30+ placement offices. Students can attend multiple interviews until placed.</div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-title">Q. Are ICA certifications recognized? <span class="accordion-icon">▼</span></div>
                                <div class="accordion-content">ICA certifications are approved by the National Skill Development Corporation (NSDC) and recognized by top MNCs, CA firms, and industries, enhancing employability.</div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-title">Q. Can You Join ICA Courses If You Are A Non -commerce Student? <span class="accordion-icon">▼</span></div>
                                <div class="accordion-content">Yes!! you can join ICA courses if you are a non-commerce student. As your background and domain knowledge is not a bar here.</div>
                            </div>
                            <div class="accordion-item">
                                <div class="accordion-title">Q. Are The Courses Of ICA affordable to avail? <span class="accordion-icon">▼</span></div>
                                <div class="accordion-content">We offer flexible installment plans to our students with zero percent EMI options. Here for the first three months you have to pay the EMI from your pocket but as you enter the 4th month you will get the paid internship opportunity from there you can pay your installments. After the completion of the course you will get the job and you can clear off your rest of the installments by yourself. Thus it is a complete win win situation from both ends.</div>
                            </div>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<div class="section-landig-about">
    <div class="container">
        <div class="industry-bar" style="background-image: url(images/learn-froem.webp);">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-3 col-md-4">
                    <img src="{{ url('assets/frontend/theme-v4/images/why-do.png') }}" alt="" class="img-fluid left-img">
                </div>
                <div class="col-xl-6 col-md-4">
                    <h2 class="text-white">Why Do Students Choose ICA Edu Skills?</h2>
                </div>
                <div class="col-xl-2 col-md-3 float-end">
                    <a href="javascript:void(0)" onclick="lead_capture_form_btn('',1)" class="btn btn-light rounded-pill px-4 py-3 cta-btn">Find Out</a>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <h2 class="about-heading">About ICA Edu Skills </h2>
                <p class="text-black">ICA Edu Skills, established in 1999 by Dr. Narendra Kumar Shyamsukha, is a leading vocational training institute in India, specializing in Accounts, Finance, and Taxation. With over 200 centers across the country, it aims to make youth employable through affordable, industry-relevant courses.</p>
                <p class="text-black">ICA offers certificate and diploma programs, including Certified Industrial Accountant (CIA), TallyPrime, GST, SAP FICO, and Microsoft Office, available in both online and offline modes. These courses, partnered with the National Skill Development Corporation (NSDC), emphasize practical training with hands-on projects and simulation software, ensuring job-ready skills.</p>
                <p class="text-black">Boasting over 500,000 satisfied students and 70,000+ registered employers, ICA’s placement network spans 30+ offices, offering job fairs, internships, and a job card facility for assured placements. Our institute’s curriculum, designed with industry input, covers accounting, taxation, and financial analysis.</p>
                <p class="text-black">ICA’s accolades include being named India’s Best Vocational Training Institute, with certifications recognized by top MNCs and CA firms. Our commitment to skill development aligns with India’s “Skill India” initiative, bridging the gap between education and employment through practical, technology-driven training.</p>
            </div>
        </div>
    </div>
</div>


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
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<!-- <script src="{{ url('assets/js/ad-script.js') }}"></script> -->
<script src="{{ url('assets/frontend/theme-v4/js/main.js') }}"></script>
</body>
</html>