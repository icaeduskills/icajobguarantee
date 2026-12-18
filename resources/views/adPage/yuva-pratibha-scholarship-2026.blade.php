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
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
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
      <!-- <link href="https://www.icajobguarantee.com/assets/css/responsive.css" rel="stylesheet"> -->
      <link href="{{ url('assets/frontend/yuva-pratibha-scholarship/css/main.css') }}" rel="stylesheet" />
      
    

</head>
<body>


<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
  <a class="navbar-brand" onclick="lead_capture_form_btn(1,'')" href="javascript:;">
    <img src="https://www.icajobguarantee.com/assets/images/logo.png" alt="ICA Edu Skills">
  </a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav mx-auto">
            <li class="nav-item active">
                <a class="nav-link" href="#placements">Placements</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#features">Features</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#trainers">Trainers</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#courses">Courses</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#certification">Certification</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#classroom">Classroom</a>
            </li>
            
        </ul>
        <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing-2 text-white cta-btn">Apply for Scholarship</a>
    </div>
  </div>
</nav>


<div class="main-banner" style="background-image: url({{ url('assets/frontend/yuva-pratibha-scholarship/images/banner-top.jpg') }});">
    <div class="wave"></div>
    <div class="banner-obj-1">
        <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/cap-obj.png') }}" alt="" class="img-fluid">
    </div>
    <div class="banner-obj-2">
        <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/books-obj.png') }}" alt="" class="img-fluid">
    </div>
    <div class="banner-obj-3">
        <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/calculator.png') }}" alt="" class="img-fluid">
    </div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 col-md-6">
                <h2 class="mb-4 fs-1 mt-4 fw-bold banner-heading">Scholarship <br>upto <span>50%</span></h2>
                
                <div class="info-banner mt-4">
                    <div class="info-item mb-2">
                        <div class="media align-items-center">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/diploma.webp') }}" class="align-self-center mr-3 img-fluid rounder-2" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 text-white">Job Guarantee Courses</h5>
                            </div>
                        </div>
                    </div>
                    <div class="info-item mb-2">
                        <div class="media align-items-center">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/employee.webp') }}" class="align-self-center mr-3 img-fluid rounder-2" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 text-white">10 Simulation Software</h5>
                            </div>
                        </div>
                    </div>                    
                    <div class="info-item mb-2">
                        <div class="media align-items-center">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/id-card.webp') }}" class="align-self-center mr-3 img-fluid rounder-2" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 text-white">4 Certifations</h5>
                            </div>
                        </div>
                    </div>
                    <div class="info-item mb-2">
                        <div class="media align-items-center">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/employee.webp') }}" class="align-self-center mr-3 img-fluid rounder-2" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 text-white">Anytime Job Card</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing mt-lg-5 mt-4 text-white cta-btn">Apply for Scholarships</a>

            </div>
            <div class="col-xl-5 col-md-6 my-4 text-center">
                <div class="banner-right">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/banner-right.png') }}" alt="Video" class="img-fluid banner-right-top">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/banner-right-shadow.png') }}" alt="Video" class="img-fluid banner-right-bottom">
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
                                    <h2>600K+</h2>
                                    <h6>Satisfied Students</h6>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>27</h2>
                                    <h6>Years of Excelllence</h6>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>90%</h2>
                                    <h6>Practical Training</h6>
                                </div>
                                <div class="col-lg-3 col-md-6 text-center">
                                    <h2>100%</h2>
                                    <h6>Job Guarantee</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- <div class="section-placements" id="placements">
   <div class="container">

      
      <div class="row align-items-center justify-content-between mb-4">
         <div class="col-lg-7 col-md-6">
            <h2 class="section-preheading">Students' Job Placements</h2>
            <h3 class="section-heading">
               Connecting Talent with  <br><span>Job Opportunities</span>
            </h3>
         </div>

         <div class="col-lg-5 col-md-6 text-lg-right">
            <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing-2">Apply for Scholarships</a>
         </div>
      </div>

      
      <div class="row">
         <div class="col-lg-12">

            
            <div class="swiper placementsSwiper">
               <div class="swiper-wrapper">

                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>

                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>

                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>


                  
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>


                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>

                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>

                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Rohit Biswas</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>HDFC Securities</h6>
                        <h4>Designation</h4><h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>
                  </div>

                 
                  <div class="swiper-slide">
                     <div class="placements-box">
                        <div class="profile-img" style="background-image:url('https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg');">
                           <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="img-fluid">
                        </div>
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <div class="line"></div>
                        <h4>Company</h4><h6>Stock Analyst</h6>
                        <h4>Designation</h4><h6 class="mb-0">HDFC Securities</h6>
                     </div>
                  </div>

                 
                  
               </div>

               

            </div>
            
            <div class="swiper-pagination"></div>

         </div>
      </div>

   </div>
</div> -->

<div class="features-wrapper" id="features" style="background-image: url({{ url('assets/frontend/yuva-pratibha-scholarship/images/features-bar-bg.jpg')}});">
    <div class="container">
        <!-- Heading Row -->
        <div class="row align-items-center justify-content-between mb-4">
            <div class="col-lg-7 col-md-6">
                <!--h2 class="section-preheading text-white">Info</h2-->
                <h3 class="section-heading text-white">
                Course <br><span class="fw-bold">Features</span>
                </h3>
            </div>

            <div class="col-lg-5 col-md-6 text-lg-right">
                <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing text-white cta-btn">Apply for Scholarship</a>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-2 col-md-6 mb-3">
                <div class="features-box">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/guarantee.png') }}" alt="" class="img-fluid">
                    <h4 class="text-white">100% Job Guarantee</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/features-box-obj.png') }}" alt="" class="features-box-obj">
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-3">
                <div class="features-box">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/certifications.png') }}" alt="" class="img-fluid">
                    <h4 class="text-white">4 Certifications</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/features-box-obj.png') }}" alt="" class="features-box-obj">
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-3">
                <div class="features-box">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/simulation.png') }}" alt="" class="img-fluid">
                    <h4 class="text-white">10 Simulation Software</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/features-box-obj.png') }}" alt="" class="features-box-obj">
                </div>
            </div><div class="col-lg-2 col-md-6 mb-3">
                <div class="features-box">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/card.png') }}" alt="" class="img-fluid">
                    <h4 class="text-white">Any Time Job Card</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/features-box-obj.png') }}" alt="" class="features-box-obj">
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-3">
                <div class="features-box">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/interviews.png') }}" alt="" class="img-fluid">
                    <h4 class="text-white">Mock Interviews</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/features-box-obj.png') }}" alt="" class="features-box-obj">
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-3">
                <div class="features-box">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/projects.png') }}" alt="" class="img-fluid">
                    <h4 class="text-white">Real-Life Projects</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/features-box-obj.png') }}" alt="" class="features-box-obj">
                </div>
            </div>
        </div>
    </div>
</div>





<!-- <div class="page-wrapper" id="trainers">
    <header>
        <div class="container">
            <div class="row align-items-center justify-content-between mb-4">
                <div class="col-lg-7">
                   
                    <h3 class="section-heading">Training <span class="fw-bold">Modules</span></h3>
                </div>

                <div class="col-lg-5 text-lg-right">
                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing-2 cta-btn">Apply for Scholarship</a>
                </div>
            </div>
        </div>
    </header>
    <section class="section">
        <div class="container">
            <ul class="items scrollx-section">
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m1.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Business Computer <br> Application</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m2.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Business <br> Accounting</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m3.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>TallyPrime</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m4.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Business <br> Communication</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m5.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Direct <br>Tax</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m6.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>GST</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m7.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Advanced Accounts</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m8.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Additional <br>Accounting Package</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m9.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Advanced <br>MS Excel</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m10.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>SAP FICO</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m11.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Banking and <br>Auditing</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m12.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>MCA (including <br>XBRL and LLP)</h6>
                    </div>
                </li>
                <li class="item">
                    <div class="module-bar">
                        <div class="media d-flex align-items-end">
                            <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/m13.png') }}" class="align-self-end mr-3" alt="...">
                            <div class="media-body">
                                <h5 class="mt-0 module-title">Module</h5>
                            </div>
                        </div>
                        <h6>Ind AS</h6>
                    </div>
                </li>
            </ul>
        </div>
    </section> -->
<!-- <div class="spacer">spacer</div> -->




<section class="section-courses" id="courses">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h2 class="section-heading mb-4">Certified Industrial Accountant</h2>
                <p>Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.</p>

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th scope="col">Course Name</th>
                            <th scope="col">Modules</th>
                            <th scope="col">Duration</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <th scope="row">Certified Industrial Accountant - Plus</th>
                            <td>14 Modules</td>
                            <td>18 Months <sup style="color: red; font-weight: bold;">*</sup></td>
                        </tr>
                        <tr>
                            <th scope="row">Certified Industrial Accountant</th>
                            <td>8 Modules</td>
                            <td>12 Months <sup style="color: red; font-weight: bold;">*</sup></td>
                        </tr>
                        <tr>
                            <th scope="row">Certified Industrial Accountant - Express</th>
                            <td>6 Modules</td>
                            <td>8 Months <sup style="color: red; font-weight: bold;">*</sup></td>
                        </tr>
                    </tbody>
                </table>

                <h2 class="section-heading mb-4 mt-5">Syllabus</h2>

                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                     <button class="nav-link btn-landing-2 border-0 mr-lg-2 mb-2 active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">CIA  ( 8 Modules )</button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link btn-landing-2 border-0 mr-lg-2 mb-2" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">CIA Plus  (14 Modules )</button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link btn-landing-2 border-0 mr-lg-2 mb-2" id="pills-contact-tab" data-toggle="pill" data-target="#pills-contact" type="button" role="tab" aria-controls="pills-contact" aria-selected="false">CIA Express  (6 Modules)</button>
                  </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                    
                    
                    <div id="module-tab1" class="module-tab-content-1 pt35" style="display: block;">
                                 <div class="">
                                    <div class="affiliate-market-guide mb65">
                                       <div class="affiliate-market-accordion">
                                          <div id="accordion" class="panel-group">
                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-0">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-0" aria-expanded="false" aria-controls="collapse-1-0">
                                                         <span class="text-white">01</span> Business Computer Applications
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">48 Hours</span>
                                                            <span class="text-white">10 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-0" class="collapse" aria-labelledby="heading-1-0" data-parent="#accordion" style="">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Hardware &amp; Software
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Working with Windows 10
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> File &amp; Folder Management
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Introduction to MS Word 2016
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Page Set up Drafting &amp; Formatting Documents
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Tables
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Header &amp; Footer
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Number &amp; Conditional Formatting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Database design
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Google Drive
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.<br><br><strong>Learning Outcomes:<br></strong>Organizing data, structuring, and reporting,MIS using spreadsheets,Writing e-mails and drafting various documents,Management Presentation,Digitizing of standard office environments (G-Suite)</p>
<p>&nbsp;</p>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-1">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-1" aria-expanded="true" aria-controls="collapse-1-1">
                                                         <span class="text-white">02</span> Business Accounting
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">36 Hours</span>
                                                            <span class="text-white"> 12 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-1" class="collapse " aria-labelledby="heading-1-1" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Introduction
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Accounting Concepts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Capital &amp; Revenue Transactions
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Accounts Documents
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Journal Entries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Depreciation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Stock Valuation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Year-end Adjustments
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Final Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Rectification of Errors
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> BRS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> Projects on preparation of Books of Accounts Online Journal Entry Test – JET
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Explore the world of the professional accountant and take your first step towards a career in Accounting. This module is developed in conjunction with leading academics and industry veterans, to guarantee superior content without exception.</p>
                                                               <p><strong>Learning Outcomes:</strong></p>
                                                               <ul>
                                                               <li>Preparation of Financial Statements.</li>
                                                               <li>Recording of day to day accounting transactions.</li>
                                                               <li>Clarity on accounting fundamentals.</li>
                                                               <li>Banking and vendor/customer ledger reconciliation</li>
                                                               </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-2">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-2" aria-expanded="true" aria-controls="collapse-1-2">
                                                         <span class="text-white">03</span> TallyPrime
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">51 Hours</span>
                                                            <span class="text-white"> 15 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-2" class="collapse " aria-labelledby="heading-1-2" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Company creation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Cost Centre &amp; Cost Category
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Accounting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Inventory
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Bill of Materials (BOM)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Purchase &amp; Sales Cycle
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Basic concepts of GST
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> GST using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Generation of Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> PF
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> Backup and Restore
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 13 : </strong> Payroll
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 14 : </strong> Security
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 15 : </strong> Reports
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Tally Prime is widely used end to end complete accounting platform</p>
                                                                  <ul>
                                                                  <li>Day to Day accounting entries</li>
                                                                  <li>Treatments of GST and TDS</li>
                                                                  <li>Payroll Management</li>
                                                                  <li>Inventory Management</li>
                                                                  <li>Various Financial Reporting</li>
                                                                  <li>GST Returns</li>
                                                                  </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-3">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-3" aria-expanded="true" aria-controls="collapse-1-3">
                                                         <span class="text-white">04</span> Business Communication
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">45 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-3" class="collapse " aria-labelledby="heading-1-3" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Assertive Communication
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Non-verbal Communication
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Presentation Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Interview Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Sell Your Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> (Cover Letter, Resume Designing)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> People Skills (Workplace Behavior)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> E-mail Étiquette
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Goal Setting and Time Management
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>It is said “If there is one skill that you need to build if you want to become a leader – It is Communication”</p>
                                                                  <p><strong>Learning Outcomes:</strong></p>
                                                                  <ul>
                                                                  <li>Communication and behavioral skills</li>
                                                                  <li>Time Management</li>
                                                                  <li>Presentation and Public Speaking</li>
                                                                  <li>Workplace and e-mail etiquette</li>
                                                                  </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-4">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-4" aria-expanded="true" aria-controls="collapse-1-4">
                                                         <span class="text-white">05</span> Direct Tax
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">39 Hours</span>
                                                            <span class="text-white"> 10 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-4" class="collapse " aria-labelledby="heading-1-4" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Goal Setting and Time Management Basic concepts of Income Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Income from Salaries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Income from House Property
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Profits and Gains of Business or Profession
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Income from Capital Gains &amp; Other Sources
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Deductions under Chapter VI-A
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Computation of Taxable Income
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Application for PAN|E-filing of Income Tax Return | TDS – concepts &amp; provisions
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> E-TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Project on TDS
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>The module helps in understanding the Income Tax law being practice in India. Scenario-based learning with hands-on practical lessons making the subject simple to understand.</p>
                                                                  <p><strong>Learning Outcomes:</strong></p>
                                                                  <ul>
                                                                  <li>An Overview of the direct taxation system of India</li>
                                                                  <li>Computation of income tax</li>
                                                                  <li>Efficiency in tax planning</li>
                                                                  <li>Awareness on the compliance of tax laws</li>
                                                                  <li>Filing of income tax and TDS returns</li>
                                                                  </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-5">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-5" aria-expanded="true" aria-controls="collapse-1-5">
                                                         <span class="text-white">06</span> GST
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">27 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-5" class="collapse " aria-labelledby="heading-1-5" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Basic concepts of GST
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Levy &amp; Collection of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Valuation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Payment of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Payment of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> GST using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Practice on GSTN
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Project on GST
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-6">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-6" aria-expanded="true" aria-controls="collapse-1-6">
                                                         <span class="text-white">07</span> Advanced Accounts
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">30 Hours</span>
                                                            <span class="text-white"> 6 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-6" class="collapse " aria-labelledby="heading-1-6" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Accounts Reconciliation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Advanced Journal Entries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Accounting for Digital Transactions (Credit Card, Debit Card, Paytm etc.)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Company Final Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Online Finalisation of Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Analysis of Financial Statements
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                                                                                                </div>
                                       </div>
                                    </div>
                                 </div>
                            </div>



                </div>
                <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    




                            <div class="affiliate-market-guide mb65">
                                        <div class="affiliate-market-accordion">
                                            <div id="accordion" class="panel-group">
                                                    <div class="panel">
                                                    <div class="panel-title" id="heading-2-0">
                                                        <div class="ac-head">
                                                            <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-0" aria-expanded="true" aria-controls="collapse-2-0">
                                                            <span class="text-white">01</span> Business Computer Applications
                                                            </button>
                                                            <div class="leanth-course">
                                                                <span class="text-white">48 Hours</span>
                                                                <span class="text-white"> 11 Lectures</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                   <div id="collapse-2-0" class="collapse " aria-labelledby="heading-2-0" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Hardware &amp; Software
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Working with Windows 10
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> File &amp; Folder Management
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Introduction to MS Word 2016
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Page Set up
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Formatting Documents
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Tables
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Header &amp; Footer
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Number &amp; Conditional Formatting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Database design
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> Google Drive
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Organizing data, structuring, and reporting</li>
                                                                <li>MIS using spreadsheets</li>
                                                                <li>Writing e-mails and drafting various documents</li>
                                                                <li>Management Presentation</li>
                                                                <li>Digitizing of stand</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-1">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-1" aria-expanded="true" aria-controls="collapse-2-1">
                                                         <span class="text-white">02</span> Business Accounting
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">36 Hours</span>
                                                            <span class="text-white"> 12 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-1" class="collapse " aria-labelledby="heading-2-1" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Introduction
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Accounting Concepts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Capital &amp; Revenue Transactions
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Accounts Documents
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Journal Entries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Depreciation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Stock Valuation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Year-end Adjustments
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Final Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Rectification of Errors
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> BRS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> Projects on the preparation of Books of Accounts Online Journal Entry Test - JET
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                                <p>Explore the world of the professional accountant and take your first step towards the career in Accounting.</p>
                                                                <p>This module is developed in conjunction with leading academics and industry veterans, to guarantee superior content without exception.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Preparation of Financial Statements.</li>
                                                                <li>Recording of day-to-day accounting transactions.</li>
                                                                <li>Clarity on accounting fundamentals.</li>
                                                                <li>Banking and vendor/customer ledger reconciliation</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-2">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-2" aria-expanded="true" aria-controls="collapse-2-2">
                                                         <span class="text-white">03</span> TallyPrime
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">51 Hours</span>
                                                            <span class="text-white"> 17 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-2" class="collapse " aria-labelledby="heading-2-2" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Company creation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Cost Centre &amp; Cost Category
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Accounting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Inventory
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Bill of Materials (BOM)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Purchase &amp; Sales Cycle
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Basic concepts of GST
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> GST using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Generation of Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> PF
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> Backup and Restore
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 13 : </strong> Backup and Restore
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 14 : </strong> ESI
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 15 : </strong> Payroll
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 16 : </strong> Security
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 17 : </strong> Reports
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Tally Prime is widely used end to end complete accounting platform.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Day to Day accounting entries</li>
                                                                <li>Treatments of GST and TDS</li>
                                                                <li>Payroll Management</li>
                                                                <li>Inventory Management</li>
                                                                <li>Various Financial Reporting</li>
                                                                <li>GST Returns</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-3">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-3" aria-expanded="true" aria-controls="collapse-2-3">
                                                         <span class="text-white">04</span> Business Communication
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">45 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-3" class="collapse " aria-labelledby="heading-2-3" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Assertive Communication
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Non-verbal Communication
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Presentation Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Interview Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Sell Your Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> (Cover Letter, Resume Designing)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> People Skills (Workplace Behavior)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> E-mail Étiquette
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Goal Setting and Time Management
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p><em>It is said “If there is one skill that you need to build if you want to become a leader – It is Communication”</em></p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Communication and behavioral skills</li>
                                                                <li>Time Management</li>
                                                                <li>Presentation and Public Speaking</li>
                                                                <li>Workplace and e-mail etiquette</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-4">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-4" aria-expanded="true" aria-controls="collapse-2-4">
                                                         <span class="text-white">05</span> Direct Tax
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">39 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-4" class="collapse " aria-labelledby="heading-2-4" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Goal Setting and Time Management Basic concepts of Income Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Income from Salaries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Income from House Property
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Profits and Gains of Business or Profession
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Income from Capital Gains &amp; Other Sources
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Deductions under Chapter VI-A
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Computation of Taxable Income
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Application for PAN | E-filing of Income Tax Return | TDS – concepts &amp; provisions
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> E-TDS Lecture: 10 Project on TDS
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>The module helps in understanding the Income Tax law being practice in India.</p>
                                                                <p>Scenario-based learning with hands-on practical lessons making the subject simple to understand.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>An Overview of the direct taxation system of India</li>
                                                                <li>Computation of income tax</li>
                                                                <li>Efficiency in tax planning</li>
                                                                <li>Awareness on the compliance of tax laws</li>
                                                                <li>Filing of income tax and TDS returns</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-5">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-5" aria-expanded="true" aria-controls="collapse-2-5">
                                                         <span class="text-white">06</span> GST
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">27 Hours</span>
                                                            <span class="text-white"> 8 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-5" class="collapse " aria-labelledby="heading-2-5" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Basic concepts of GST
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Levy &amp; Collection of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Valuation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Payment of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> GST using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Practice on GSTN
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Project on GST
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>ICA takes pride in incorporating GST in the curriculum along with the nation. With a readiness of more than a year before GST launch, the course has completed live simulated platform made available for practice of students from Registration to Return Filing. Courseware embraces all aspects of regular Accounting Transactions, Documentation and maintaining seamless records in Tally or any other Accounting software.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Detailed overview of the indirect taxation system of India</li>
                                                                <li>Input Tax Credit utilization</li>
                                                                <li>GST registration and compliance</li>
                                                                <li>Filing of various GST returns</li>
                                                                <li>E-way bills and e-invoicing</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-6">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-6" aria-expanded="true" aria-controls="collapse-2-6">
                                                         <span class="text-white">07</span> Advanced Accounts
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">30 Hours</span>
                                                            <span class="text-white"> 6 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-6" class="collapse " aria-labelledby="heading-2-6" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Accounts Reconciliation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Advanced Journal Entries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Accounting for Digital Transactions (Credit Card, Debit Card, Paytm etc.)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Company Final Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Online Finalisation of Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Analysis of Financial Statements
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>This module is beyond the recording of day-to-day accounting transactions. It helps in the overall professional growth of aspiring working professionals to be an Accounts Manager.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Finalization of Accounts</li>
                                                                <li>Book close adjustments</li>
                                                                <li>Provisioning</li>
                                                                <li>Cash Flow Management</li>
                                                                </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-7">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-7" aria-expanded="true" aria-controls="collapse-2-7">
                                                         <span class="text-white">08</span> Additional Accounting Package
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">9 Hours</span>
                                                            <span class="text-white"> 1 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-7" class="collapse " aria-labelledby="heading-2-7" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Busy / QuickBooks
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-8">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-8" aria-expanded="true" aria-controls="collapse-2-8">
                                                         <span class="text-white">09</span> Advanced MS Excel
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">18 Hours</span>
                                                            <span class="text-white"> 12 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-8" class="collapse " aria-labelledby="heading-2-8" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Advance Number Formatting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Advance Conditional Formatting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Match &amp; Index
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Financial Functions
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Array Formulas
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> PowerPivot
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Power View
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Power Map
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Power Query
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Dashboard
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> Macro
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> Google Drive
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-9">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-9" aria-expanded="true" aria-controls="collapse-2-9">
                                                         <span class="text-white">10</span> SAP
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">80 Hours</span>
                                                            <span class="text-white"> 8 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-9" class="collapse " aria-labelledby="heading-2-9" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> SAP ERP Overview &amp; Navigation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Procure to Pay Process
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Order to Cash Process
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> General Ledger Accounting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Accounts Payable Business Process
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Accounts Receivable Business Process
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Bank Related Accounting Business Process
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Financial Statement Creation Business Process
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-10">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-10" aria-expanded="true" aria-controls="collapse-2-10">
                                                         <span class="text-white">11</span> Banking and Auditing
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">12 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-10" class="collapse " aria-labelledby="heading-2-10" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Introduction to Banking
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Deposits
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Loans &amp; Advances
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Payment Mechanism
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Banking Instruments
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Introduction to Auditing
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Conducting an Audit
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Audit Report
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Audit Project
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-11">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-11" aria-expanded="true" aria-controls="collapse-2-11">
                                                         <span class="text-white">12</span> MCA (including XBRL and LLP)
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">23 Hours</span>
                                                            <span class="text-white"> 8 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-11" class="collapse " aria-labelledby="heading-2-11" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Formation of a Company
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Loans &amp; Advances
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Accounts &amp; Audit
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Meetings, Minutes &amp; Resolution
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> MCA 21
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> E-Filing
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> XBRL
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> LLP
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-12">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-12" aria-expanded="true" aria-controls="collapse-2-12">
                                                         <span class="text-white">13</span> Ind AS
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">12 Hours</span>
                                                            <span class="text-white"> 8 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-12" class="collapse " aria-labelledby="heading-2-12" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Introduction
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Presentation of Financial Statements
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Inventories
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Statement of Cash Flows
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Property, Plant and Equipment
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Revenue Impairment of Assets
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Intangible Assets
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Ind AS based Schedule III
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-13">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-13" aria-expanded="true" aria-controls="collapse-2-13">
                                                         <span class="text-white">14</span> ZOHO Books
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">8 Hours</span>
                                                            <span class="text-white"> 5 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-2-13" class="collapse " aria-labelledby="heading-2-13" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Introduction to ZOHO Books
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Company Settings in ZOHO
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Voucher Entry in ZOHO
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Purchase &amp; Sale Invoice in ZOHO
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> GST In ZOHO
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>ZOHO is a software suite designed for business. Among these we are training our students in ZOHO Books. ZOHO Books is a financial platform for a growing business.</p>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                       </div>
                                       </div>
                                    </div>





                </div>
                <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                    




                        <div class="affiliate-market-guide mb65">
                                       <div class="affiliate-market-accordion">
                                          <div id="accordion" class="panel-group">
                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-0">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-0" aria-expanded="false" aria-controls="collapse-3-0">
                                                         <span class="text-white">01</span> Business Computer Application
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">48 Hours</span>
                                                            <span class="text-white"> 10 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-0" class="collapse" aria-labelledby="heading-3-0" data-parent="#accordion" style="">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Hardware &amp; Software
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Working with Windows 10
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> File &amp; Folder Management
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Introduction to MS Word 2016
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Page Set up Drafting &amp; Formatting Documents
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Tables
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Header &amp; Footer
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Number &amp; Conditional Formatting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Database design
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Google Drive
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>
                                                               <p><strong>Learning Outcomes:</strong></p>
                                                               <ul>
                                                               <li>Organizing data, structuring, and reporting</li>
                                                               <li>MIS using spreadsheets</li>
                                                               <li>Writing e-mails and drafting various documents</li>
                                                               <li>Management Presentation</li>
                                                               <li>Digitizing of standard office environments (G-Suite)</li>
                                                               </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-1">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-1" aria-expanded="false" aria-controls="collapse-3-1">
                                                         <span class="text-white">02</span> Business Accounting
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">36 Hours</span>
                                                            <span class="text-white"> 12 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-1" class="collapse" aria-labelledby="heading-3-1" data-parent="#accordion" style="">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Introduction
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Accounting Concepts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Capital &amp; Revenue Transactions
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Accounts Documents
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Journal Entries
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Depreciation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Stock Valuation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Year-end Adjustments
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Final Accounts
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Rectification of Errors
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> 11 BRS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> 12 Projects on the preparation of Books of Accounts Online Journal Entry Test – JET
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Explore the world of the professional accountant and take your first step towards a career in Accounting.</p>
                                                               <p>This module is developed in conjunction with leading academics and industry veterans, to guarantee superior content without exception.</p>
                                                               <p><strong>Learning Outcomes:</strong></p>
                                                               <ul>
                                                               <li>Preparation of Financial Statements.</li>
                                                               <li>Recording of day to day accounting transactions.</li>
                                                               <li>Clarity on accounting fundamentals.</li>
                                                               <li>Banking and vendor/customer ledger reconciliation</li>
                                                               </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-2">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-2" aria-expanded="true" aria-controls="collapse-3-2">
                                                         <span class="text-white">03</span> TallyPrime
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">51 Hours</span>
                                                            <span class="text-white"> 17 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-2" class="collapse " aria-labelledby="heading-3-2" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Company creation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Cost Centre &amp; Cost Category
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Accounting
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Inventory
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Bill of Materials (BOM)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Purchase &amp; Sales Cycle
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Basic concepts of GST
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> GST using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Generation of Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 10 : </strong> Generation of Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 11 : </strong> TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 12 : </strong> PF
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 13 : </strong> Backup and Restore
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 14 : </strong> ESI
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 15 : </strong> Payroll
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 16 : </strong> Security
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 17 : </strong> Reports
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>TallyPrime is widely used end to end complete accounting platform.</p>
                                                               <p><strong>Learning Outcomes:</strong></p>
                                                               <ul>
                                                               <li>Day to Day accounting entries</li>
                                                               <li>Treatments of GST and TDS</li>
                                                               <li>Payroll Management</li>
                                                               <li>Inventory Management</li>
                                                               <li>Various Financial Reporting</li>
                                                               <li>GST Returns</li>
                                                               </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-3">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-3" aria-expanded="true" aria-controls="collapse-3-3">
                                                         <span class="text-white">04</span> Business Communication
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">45 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-3" class="collapse " aria-labelledby="heading-3-3" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Assertive Communication
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Non-verbal Communication
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Presentation Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Interview Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Sell Your Skills
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> Cover Letter, Resume Designing
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> People Skills (Workplace Behavior)
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> E-mail Étiquette
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Goal Setting and Time Management
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p><em>It is said “If there is one skill that you need to build if you want to become a leader – It is Communication”</em></p>
                                                               <p><strong>Learning Outcomes:</strong></p>
                                                               <ul>
                                                               <li>Communication and behavioral skills</li>
                                                               <li>Time Management</li>
                                                               <li>Presentation and Public Speaking</li>
                                                               <li>Workplace and e-mail etiquette</li>
                                                               </ul>
                                                            </div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-4">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-4" aria-expanded="true" aria-controls="collapse-3-4">
                                                         <span class="text-white">05</span> TDS
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">10.5 Hours</span>
                                                            <span class="text-white"> 9 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-4" class="collapse " aria-labelledby="heading-3-4" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Basic concepts of TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> TDS Rates
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Payment of TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Filing of TDS Return
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> TDS Certificate | Accounting Treatment of TDS
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> TDS using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Computation of Taxable Income
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> E-TDS Return
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 9 : </strong> Project on TDS
                                                         </div>
                                                                                                                  <div>
                                                                                                                     </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-5">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-5" aria-expanded="true" aria-controls="collapse-3-5">
                                                         <span class="text-white">06</span> GST
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span class="text-white">27 Hours</span>
                                                            <span class="text-white"> 8 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-5" class="collapse " aria-labelledby="heading-3-5" data-parent="#accordion">
                                                      <div class="panel-body">
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 1 : </strong> Basic concepts of GST
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 2 : </strong> Levy &amp; Collection of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 3 : </strong> Valuation
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 4 : </strong> Payment of Tax
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 5 : </strong> Returns
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 6 : </strong> GST using Tally
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 7 : </strong> Practice on GSTN
                                                         </div>
                                                                                                                  <div class="module-lecture">
                                                            <strong> <i class="play-icon text-gradiant fa fa-book"></i> Lecture 8 : </strong> Project on GST
                                                         </div>
                                                                                                                  <div>
                                                                                                                        <h4 class="benefit-title"> Module Benefit </h4>
                                                            <div class="benefit-content">
                                                               <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Organizing data, structuring, and reporting</li>
                                                                <li>MIS using spreadsheets</li>
                                                                <li>Writing e-mails and drafting various documents</li>
                                                                <li>Management Presentation</li>
                                                                <li>Digitizing of standard office environments (G-Suite)</li>
                                                                </ul>
                                                                <p>ICA takes pride in incorporating GST in the curriculum along with the nation. With a readiness of more than a year before GST launch, the course has completed live simulated platform made available for practice of students from Registration to Return Filing. Courseware embraces all aspects of regular Accounting Transactions, Documentation and maintaining seamless records in Tally or any other Accounting software.</p>
                                                                <p><strong>Learning Outcomes:</strong></p>
                                                                <ul>
                                                                <li>Detailed overview of the indirect taxation system of India</li>
                                                                <li>Input Tax Credit utilization</li>
                                                                <li>GST registration and compliance</li>
                                                                <li>Filing of various GST returns</li>
                                                                <li>E-way bills and e-invoicing</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                      </div>
                                                   </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</section>

<div class="section-why" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 text-center">
                <h4 class="section-preheading">Student Placement</h4>
                <h3 class="section-heading">Why ICA Leading the <span class="text-white" class="fw-bold">Job Market?</span></h3>
                <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/atj-front.png') }}" alt="" class="img-fluid mt-5">
            </div>
            <div class="col-lg-6 text-center">
                <h4 class="section-preheading">By choosing the accounting class of ICA, you are all set to learn and work on the mentioned 10 simulation software practically:</h4>
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/10-simulation-software.webp') }}" alt="" class="img-fluid mt-5">
            </div>
        </div>
    </div>
</div>

<div class="section-certifications" id="certification">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-12 text-center">
                <h2 class="section-preheading">Course Info</h2>
                <h3 class="section-heading fw-bold">4 Certifications</h3>
            </div>
        </div>
        <div class="row certification-row">
            <div class="col-lg-3 col-md-6 my-4">
                <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/cia-plus-certificate.jpg') }}" alt="" class="img-fluid cert-img">
            </div>
            <div class="col-lg-3 col-md-6 my-4">
                <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/zoho-books.webp') }}" alt="" class="img-fluid cert-img">
            </div>
            <div class="col-lg-3 col-md-6 my-4">
                <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/ms-office.jpg') }}" alt="" class="img-fluid cert-img">
            </div>
            <div class="col-lg-3 col-md-6 my-4">
                <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/sap-certificate.jpg') }}" alt="" class="img-fluid cert-img">
            </div>
        </div>
    </div>
</div>



    


      <div class="section-gallery" id="classroom">
         <div class="container">
            <div class="row align-items-center justify-content-between mb-4">
               <div class="col-lg-7 col-md-6"></span>
                  <h2 class="section-preheading">Gallery</h2>
                  <h3 class="section-heading">Classroom Views</h3>
               </div>
                  <div class="col-lg-5 col-md-6 text-right">
                     <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing-2 cta-btn">Apply for Scholarship</a>
                  </div>
            </div>
            <div class="row">
               <div class="col-lg-3 col-md-6 my-2">
                  <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/5.webp') }}" alt="" class="img-fluid trainers-img">
               </div>
               <div class="col-lg-3 col-md-6 my-2">
                  <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/10.webp') }}" alt="" class="img-fluid trainers-img">
               </div>
               <div class="col-lg-3 col-md-6 my-2">
                  <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/13.webp') }}" alt="" class="img-fluid trainers-img">
               </div>
               <div class="col-lg-3 col-md-6 my-2">
                  <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/14.webp') }}" alt="" class="img-fluid trainers-img">
               </div>
            </div>
         </div>
      </div>

      <section class="section-opportunities" style="background-image: url({{ url('assets/frontend/yuva-pratibha-scholarship/images/features-bar-bg.jpg')}});">
         <div class="container">
            <div class="row align-items-center justify-content-between mb-4">
               <div class="col-lg-7 col-md-6">
                  <h2 class="section-preheading text-white">Students' Placement</h2>
                  <h3 class="section-heading text-white">Five Steps <br><span class="fw-bold">Placement Process</span>
                  </h3>
               </div>
                  <div class="col-lg-5 col-md-6 text-right">
                     <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-landing cta-btn">Apply for Scholarship</a>
                  </div>
            </div>
            <div class="row row-cols-1 row-cols-md-5">
               <div class="col">
                  <div class="opportunitie-box mb-3">
                     <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/opportunitiesi1.png') }}" alt="" class="img-fluid">
                     <h4 class="text-white">Training <br>Completion</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box mt-lg-5 mb-3">
                     <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/opportunitiesi2.png') }}" alt="" class="img-fluid">
                     <h4 class="text-white">CV <br>Preparation</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box mb-3">
                     <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/opportunitiesi3.png') }}" alt="" class="img-fluid">
                     <h4 class="text-white">Mock <br>Interviews</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box mt-lg-5 mb-3">
                     <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/opportunitiesi4.png') }}" alt="" class="img-fluid">
                     <h4 class="text-white">Student <br>Interviews</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
               <div class="col">
                  <div class="opportunitie-box mb-3">
                     <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/opportunitiesi5.png') }}" alt="" class="img-fluid">
                     <h4 class="text-white">Appointment <br>Letter</h4>
                     <img src="images/features-box-obj.png" alt="" class="opportunitie-box-obj">
                  </div>
               </div>
            </div>
         </div>
      </section>
    
        

      




<div class="landing-footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <p class="text-white mb-0">© Copyright 2025 by icajobguarantee</p>
            </div>
        </div>
    </div>
</div>


<!-- <a href="#yuva-form-popup" class="open-form-btn">Apply Now</a> -->


<div id="yuva-form-popup" class="mfp-hide">
   <div class="highlighted-content-wrapper text-center">

      <div class="ad_banner_form_wrapeer" style="background:#222D33!important; padding:20px; border-radius:8px;">

         <div class="register-fomr-title text-center">
            <h3 class="bold-font text-white" style="font-size: 23px!important;"><span> Empowering </span> Young Talents </h3>
            <p class="bold-font text-white" style="font-size: 18px!important;">Yuva Pratibha Scholarship is Open</p>
         </div>

         <div class="register-form-area text-left">

            <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}" method="POST">

               <div class="form_process">

                  <div class="lead_steps step1 active">

                     @include('common.leadCaptureFormField')

                     <div class="form-group disclaimer text-left">

                        <p class="text-white" style="margin:0">
                           <input type="checkbox" checked style="vertical-align: middle;">  
                           I agree to receive updates on 
                           <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp. 
                        </p>

                        <p class="text-white">
                           <input type="checkbox" checked style="vertical-align: middle;"> 
                           I agree to <a href="/privacy-policy" target="_blank">Privacy Policy</a> & overriding DNC/NDNC request for Call/SMS. 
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
<script src="{{ url('assets/js/jquery-2.1.4.min.js') }}"></script>
<script src="{{ url('assets/js/bootstrap.min.js') }}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<script type="text/javascript" src="https://app.cognocart.com/files/deploy/embed_chatbot_47.js"></script>
<script src="{{ url('assets/js/popper.min.js') }}"></script>
<script src="{{ url('assets/js/owl.carousel.min.js') }}"></script>
<script src="{{ url('assets/js/jarallax.js') }}"></script>
<script src="{{ url('assets/js/jquery.magnific-popup.min.js') }}"></script>
<script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
<script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
<script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
<script src="{{ url('assets/js/waypoints.min.js') }}"></script>
<script src="{{ url('assets/js/jquery-ui.js') }}"></script>
<!-- <script src="{{ url('assets/frontend/theme-v3/plugins/swiper/swiper-bundle.js') }}"></script> -->
 <!-- <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="{{ url('assets/frontend/yuva-pratibha-scholarship/js/main.js') }}"></script>
<script src="{{ url('assets/js/ad-script.js') }}"></script>
</body>
</html>