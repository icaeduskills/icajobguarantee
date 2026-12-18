<!DOCTYPE HTML>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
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
    <!-- Css -->
   <link href="https://www.icajobguarantee.com/assets/css/fontawesome-all.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link href="{{ url('assets/css/owl.carousel.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/meanmenu.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/video.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/lightbox.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/progess.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/stock-market-courses/css/main.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/responsive.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/colors/color-7.css') }}" rel="alternate stylesheet" type="text/css" title="color-7">
    @yield('style')

    <!-- Google Tag Manager -->

    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MS3B79K');</script>
    <!-- End Google Tag Manager -->
</head>


<!-- Work By Soumen -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="/assets/frontend/stock-market-courses/images/logo.png" alt="Logo" class="img-fluid" style="height:50px; width: 100%; background-color: #fff; padding: 5px; border-radius: 5px;">
      </a>

      <!-- Custom Font Awesome toggler -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fas fa-bars"></i>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item active">
            <a class="nav-link" href="#home">Home <span class="sr-only">(current)</span></a>
          </li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#training">Training</a></li>
          <li class="nav-item"><a class="nav-link" href="#trainers">Trainers</a></li>
          <li class="nav-item"><a class="nav-link" href="#highlights">Key Highlights</a></li>
          <li class="nav-item"><a class="nav-link" href="#certificates">Certificates</a></li>
          <li class="nav-item"><a class="nav-link" href="#placements">Placements</a></li>
          <li class="nav-item"><a class="nav-link" href="#recruiter">Recruiter</a></li>
          <li class="nav-item"><a class="nav-link" href="#location">Contact</a></li>
        </ul>
      </div>
    </div>
  </nav>






<div class="dfm-main-banner" id="home">
    <div class="dfm-main-banner-left" style="background-image: url(/assets/frontend/stock-market-courses/images/banner-left.webp);"></div>
    <div class="dfm-main-banner-right" style="background-image: url(/assets/frontend/stock-market-courses/images/banner-right.svg);"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 text-center">
                <h2 class="mb-4 fs-1 fw-bold banner-heading">Stock Market <span>Courses</span></h2>
                <h6>Build Real Wealth: Learn Fundamental Analysis, Technical Trading, Future & Options, Mutual Funds and Personal Finance Essentials.</h6>

                <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">

               <div class="make-career">
                  <h5>Create Wealth | Grow Wealth | Make A Career</h5>
                  <h6>Whatever your goal is, we will prepare you accordingly</h6>
               </div>

               <div class="row">
                  <div class="col-lg-4 col-md-4 px-1">
                     <div class="stock-banner-option">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/check-icon-1.svg" alt="" class="img-fluid">
                        <p>Stock Trading Training Futures & Options Trading Training</p>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 px-1">
                     <div class="stock-banner-option">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/check-icon-1.svg" alt="" class="img-fluid">
                        <p>Stock Investment Training Mutual Fund Training Bond Market Training</p>
                     </div>
                  </div>
                  <div class="col-lg-4 col-md-4 px-1">
                     <div class="stock-banner-option">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/check-icon-1.svg" alt="" class="img-fluid">
                        <p>NCCMP & NISM Preparation Financial Planner Training</p>
                     </div>
                  </div>
               </div>

               <div class="rating-box mt-4">
                  <div class="rating-top">
                     Rating: 5
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/star-icon.svg" alt="star" class="star">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/star-icon.svg" alt="star" class="star">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/star-icon.svg" alt="star" class="star">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/star-icon.svg" alt="star" class="star">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/star-icon.svg" alt="star" class="star">
                  </div>
                  <div class="rating-bottom">
                     6092 Votes | 6995 Students
                  </div>
               </div>
                
                

            </div>
            <div class="col-xl-5 my-4 text-center">
                  <div class="highlighted-content-wrapper text-center" id="banner-form">
                     <div class="ad_banner_form_wrapeer" style="background: #e9e9e9!important;">
                        <div class="register-fomr-title text-center">
                        <div class="register-fomr-title text-center">
                        <h3 class="bold-font" style="color: #00030E!important;"><span>Upcoming</span> Class Schedule</h3>
                        </div>
                        <div class="row batch-schedule">
                           <div class="col-6 text-center" style="border-right:2px dashed #fff;">
                              <h5 style="color: #00030E; font-weight: 700; font-size: 16px!important;">Weekly Batch</h5>
                              <h6 style="color: #00030E; font-weight: 700; font-size: 14px!important">04<sup>th</sup> Nov, 2025</h6>
                              <p style="color: #00030E; font-size: 14px;">Tue | Thu | Sat</p>
                           </div>
                           <div class="col-6 text-center" style="border-left:2px dashed #fff;">
                              <h5 style="color: #00030E; font-weight: 700; font-size: 16px!important;">Weekend Batch</h5>
                              <h6 style="color: #00030E; font-weight: 700; font-size: 14px!important">1<sup>st</sup> Nov, 2025</h6>
                              <p style="color: #00030E; font-size: 14px;">Sat | Sun</p>
                           </div>                  
                        </div>
                        </div>
                        <div class="register-form-area text-left" >
                           <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}" method="POST" enctype="multipart/form-data">
                              <div class="form_process">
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


<div class="dfm-section-feature" id="features">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>4</h4>
                    <p>Certifications</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Classes</h4>
                    <p>Offline | Online</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Trading</h4>
                    <p>Simulation</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 my-2">
                <div class="feature-box">
                    <h4>Placement</h4>
                    <p>Assistance</p>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
                </div>
            </div>
        </div>
    </div>
</div>

<section class="stock-dfm-courses" id="training" style="background-image: url(/assets/frontend/stock-market-courses/images/traning-bg.webp);">
      <div class="container">
         <div class="row">
            <div class="col-lg-12 text-center">
               <h2 class="section-preheading">Training Section</h2>
               <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">
               <h3 class="section-heading">Explore the <span>Financial Market Courses</span></h3>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
              
               <ul class="nav nav-pills justify-content-center mb-3" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                     <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Diploma in Financial Markets (DFM)</button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Stock Market Course In Kolkata (DFM - Level 1)</button>
                  </li>
               </ul>
               <div class="tab-content" id="pills-tabContent">
                  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">

                        <div id="moduleAccordion" class="accordion">
                           <!-- Item 1 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center" id="headingOne" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                              <div class="d-flex"><span class="module-number">01</span><span class="module-title">Financial Markets Beginner's Module</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">6 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#moduleAccordion">
                              <div class="card-body">
                                  <div class="panel-body">
                                                   <div class="">
                                                      <strong> Lecture 1 : </strong> Introduction to Financial Market
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Investment Basics
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Primary &amp; Secondary Market
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Financial Instruments
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 5 : </strong> Corporate Actions
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 6 : </strong> Time Value of Money
                                                   </div>
                     
                                                </div>
                              </div>
                              </div>
                           </div>

                           <!-- Item 2 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="headingTwo" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              <div class="d-flex"><span class="module-number">02</span><span class="module-title">Derivatives Market Dealers Module</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#moduleAccordion">
                                 <div class="card-body">
                                    <div class="panel-body">
                                       <div class="">
                                          <strong> Lecture 1 : </strong> Introduction to Derivatives
                                       </div>
                                       <div class="">
                                          <strong> Lecture 2 : </strong> Introduction to Futures &amp; Options
                                       </div>
                                       <div class="">
                                          <strong> Lecture 3 : </strong> Trading
                                       </div>
                                       <div class="">
                                          <strong> Lecture 4 : </strong> Clearing &amp; Statement
                                       </div>                                                 
                                    </div>
                                 </div>
                              </div>
                           </div>

                           

                           <!-- Item 3 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="headingThree" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                              <div class="d-flex"><span class="module-number">03</span><span class="module-title">Macro Economics </span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#moduleAccordion">
                                    <div class="card-body">
                                       <div class="panel-body">
                                          <div class="">
                                             <strong> Lecture 1 : </strong> Introduction to Macro Economics
                                          </div>
                                                                                             <div class="">
                                             <strong> Lecture 2 : </strong> Inflation &amp; Interest Rates
                                          </div>
                                                                                             <div class="">
                                             <strong> Lecture 3 : </strong> Fiscal &amp; Monetary Policy
                                          </div>
                                                                                             <div class="">
                                             <strong> Lecture 4 : </strong> Role of Financial Market
                                          </div>                                                        
                                     </div>
                                 </div>
                              </div>
                           </div>

                           <!-- Item 4 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="headingFour" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                              <div class="d-flex"><span class="module-number">04</span><span class="module-title">Fundamental Analysis</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#moduleAccordion">
                              <div class="card-body">
                                                 <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Introduction
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Value Investing
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Valuation of Stocks
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Portfolio Management
                                                   </div>
                                                                                                      
                                                </div>
                              </div>
                              </div>
                           </div>

                           <!-- Item 5 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="headingFive" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                              <div class="d-flex"><span class="module-number">05</span><span class="module-title">Technical Analysis</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#moduleAccordion">
                              <div class="card-body">
                                                  <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Introduction
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Indicators
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Trading Strategies
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Trading Psychology &amp; Risk Managementony
                                                   </div>
                                                                                                      
                                                </div>
                              </div>
                              </div>
                           </div>

                           <!-- Item 6 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="headingsix" data-toggle="collapse" data-target="#collapsesix" aria-expanded="false" aria-controls="collapsesix">
                              <div class="d-flex"><span class="module-number">06</span><span class="module-title">Currency, Commodity Fixed Income</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">3 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapsesix" class="collapse" aria-labelledby="headingsix" data-parent="#moduleAccordion">
                              <div class="card-body">
                                          <div class="panel-body">
                                             <div class=""><strong> Lecture 1 : </strong> Currency Market</div>
                                             <div class=""><strong> Lecture 2 : </strong> Commodity Market</div>
                                             <div class=""><strong> Lecture 3 : </strong> Fixed Income Market</div>                                                  
                                          </div>
                              </div>
                              </div>
                           </div>


                           <!-- Item 7 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading7" data-toggle="collapse" data-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                              <div class="d-flex"><span class="module-number">07</span><span class="module-title">Mutual Funds</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">6 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#moduleAccordion">
                              <div class="card-body">
                                          <div class="panel-body">
                                                    <div class=""><strong> Lecture 1 : </strong> Mutual Funds Basics
                                                   </div>
                                                    <div class=""><strong> Lecture 2 : </strong> Types of Mutual Funds
                                                   </div>
                                                    <div class=""><strong> Lecture 3 : </strong> Offer Document
                                                   </div>
                                                   <div class="">
                                                      <strong> Lecture 4 : </strong> NAV Concept &amp; Taxation of Tax
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 5 : </strong> Risk, Return &amp; Performance of Funds
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 6 : </strong> Mutual Fund Structure &amp; Constituents
                                                   </div>
                                                                                                      
                                                </div>
                              </div>
                              </div>
                           </div>

                           <!-- Item 8 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading8" data-toggle="collapse" data-target="#collapse8" aria-expanded="false" aria-controls="collapse8">
                              <div class="d-flex"><span class="module-number">08</span><span class="module-title">Life Insurance</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">5 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse8" class="collapse" aria-labelledby="heading8" data-parent="#moduleAccordion">
                              <div class="card-body">
                                          <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Fundaments of Life Insurance
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Risk &amp; Life Insurance contracts
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Required Cover
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Types of Plans &amp; Riders
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 5 : </strong> Regular &amp; Legal
                                                   </div>
                                                                                                      
                                                </div>
                              </div>
                              </div>
                           </div>

                           <!-- Item 9 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading9" data-toggle="collapse" data-target="#collapse9" aria-expanded="false" aria-controls="collapse9">
                              <div class="d-flex"><span class="module-number">09</span><span class="module-title">Financial Planning</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">6 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse9" class="collapse" aria-labelledby="heading9" data-parent="#moduleAccordion">
                              <div class="card-body">
                                          <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Basics of Financial Planning
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Budget – the deciding factor
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Financial Plan – Concepts and Factors
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Planning for Life Stages
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 5 : </strong> Childrens' Future Planning
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 6 : </strong> Retirement Planning
                                                   </div>
                                                                                                      
                                                </div>
                              </div>
                              </div>
                           </div>

                           <!-- Item 10 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading10" data-toggle="collapse" data-target="#collapse10" aria-expanded="false" aria-controls="collapse10">
                              <div class="d-flex"><span class="module-number">10</span><span class="module-title">Soft Skills</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">5 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse10" class="collapse" aria-labelledby="heading10" data-parent="#moduleAccordion">
                              <div class="card-body">
                                          <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Presentation
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Communication
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Email Etiquettes
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Sales Process + Role Play
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 5 : </strong> Mock Interview
                                                   </div>
                                                                     
                                                </div>
                              </div>
                              </div>
                           </div>
                        </div>

                  </div>


                  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                     
                        <div id="moduleAccordion" class="accordion">
                           <!-- Item 1 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center" id="headingOne11" data-toggle="collapse" data-target="#collapseOne11" aria-expanded="true" aria-controls="collapseOne11">
                              <div class="d-flex"><span class="module-number">01</span><span class="module-title">Financial Markets Beginner's Module</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">6 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseOne11" class="collapse" aria-labelledby="headingOne11" data-parent="#moduleAccordion">
                              <div class="card-body">
                                   <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Financial Markets Beginner's Module
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Investment Basics
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Primary &amp; Secondary Market
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Financial Instruments
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 5 : </strong> Corporate Actions
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 6 : </strong> Time Value of Money
                                                   </div>
									</div>			   
                              </div>
                              </div>
                           </div>

                           <!-- Item 2 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading12" data-toggle="collapse" data-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                              <div class="d-flex"><span class="module-number">02</span><span class="module-title">Derivatives Market Dealers Module</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse12" class="collapse" aria-labelledby="heading12" data-parent="#moduleAccordion">
                              <div class="card-body">
                                 
								   <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Introduction to Derivatives
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Introduction to Futures &amp; Options
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Trading
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Clearing &amp; Statement
                                                   </div>
									</div>			   
												   
                              </div>
                              </div>
                           </div>

                           <!-- Item 3 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading13" data-toggle="collapse" data-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                              <div class="d-flex"><span class="module-number">03</span><span class="module-title">Macro Economics</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse13" class="collapse" aria-labelledby="heading13" data-parent="#moduleAccordion">
                                 <div class="card-body">
                                    <div class="panel-body">
                                       <div class="">
                                          <strong> Lecture 1 : </strong> Introduction to Macro Economics
                                       </div>
                                       <div class="">
                                          <strong> Lecture 2 : </strong> Inflation &amp; Interest Rates
                                       </div>
                                       <div class="">
                                          <strong> Lecture 3 : </strong> Fiscal &amp; Monetary Policy
                                       </div>
                                                                                          <div class="">
                                          <strong> Lecture 4 : </strong> Role of Financial Market
                                       </div>
                                    </div>			     
                                 </div>
                              </div>
                           </div>

                           <!-- Item 4 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="heading14" data-toggle="collapse" data-target="#collapse14" aria-expanded="false" aria-controls="collapse14">
                              <div class="d-flex"><span class="module-number">04</span><span class="module-title">Fundamental Analysis</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapse14" class="collapse" aria-labelledby="heading14" data-parent="#moduleAccordion">
                              <div class="card-body">
                                 
								            <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Introduction
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Value Investing
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Valuation of Stocks
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 4 : </strong> Portfolio Management
                                                   </div>
								            </div>				   
												   
                              </div>
                              </div>
                           </div>

                           <!-- Item 5 -->
                           <div class="card">
                              <div class="card-header d-flex justify-content-between align-items-center collapsed" id="headingSix" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                              <div class="d-flex"><span class="module-number">05</span><span class="module-title">Technical Analysis</span><i class="fas fa-caret-down d-block d-lg-none mobile-icon"></i></div>
                              <div class="d-flex align-items-center">
                                 <div class="module-info">4 Lectures</span></div>
                                 <i class="fas fa-caret-down d-none d-lg-block"></i>
                              </div>
                              </div>
                              <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#moduleAccordion">
                                 <div class="card-body">
                                    
                                    <div class="panel-body">
                                       <div class="">
                                          <strong> Lecture 1 : </strong> Introduction
                                       </div>
                                       <div class="">
                                          <strong> Lecture 2 : </strong> Indicators
                                       </div>
                                       <div class="">
                                          <strong> Lecture 3 : </strong> Trading Strategies
                                       </div>
                                       <div class="">
                                          <strong> Lecture 4 : </strong> Trading Psychology &amp; Risk Management
                                       </div>
                                    </div>				   
                                 </div>
                              </div>
                           </div>
                        </div>

                  </div>
               </div>
            </div>
            <div class="col-lg-12 text-center mt-5">
                  <a href="#banner-form" class="dfm-btn">Apply Now</a>
            </div>
         </div>
      </div>
   </section>






<div class="section-trainers" id="trainers" style="background-image: url(/assets/frontend/stock-market-courses/images/trainers-bg.webp);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 my-4 text-center">
                <h2 class="page-heading">Our Trainers</h2>
                <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">
                <h3 class="page-subheading">Learn from the <span>Market Experts</span></h3>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 my-4">
               <div class="trainers-bar">
                  <img src="/assets/frontend/stock-market-courses/images/trainer-1.png" alt="" class="img-fluid trainers-profile">
                  <p><strong>Industry Experience :</strong> With over 20 years of domain expertise across different sectors. Worked in Equity research & Advisory with Training & Education, in Sharekhan Ltd, Angel Broking, IIFL & Motilal Oswal Ltd.</p>
                  <h5>Mr. Ravi Honda</h5>
                  <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
               </div>
            </div>
            <div class="col-lg-4 my-4">
               <div class="trainers-bar">
                  <img src="/assets/frontend/stock-market-courses/images/trainer-2.png" alt="" class="img-fluid trainers-profile">
                  <p><strong>Industry Experience :</strong> Capital Markets educator having 23 years of experience in stock broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in Corporate Banking of RBL Bank.</p>
                  <h5>Mr. Anish Gandhi</h5>
                  <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
               </div>
            </div>
            <div class="col-lg-4 my-4">
               <div class="trainers-bar">
                  <img src="/assets/frontend/stock-market-courses/images/trainer-3.png" alt="" class="img-fluid trainers-profile">
                  <p><strong>Industry Experience :</strong> Having 14 years of experience in academics and stock broking firms. MBA PGDM MCOM & CFA, CWM. NISM & NSE-NCFM Certified professional and financial market educator.</p>
                  <h5>Mr. Snehasish Bhattacharjee</h5>
                  <img src="/assets/frontend/stock-market-courses/images/page-icon2.svg" alt="" class="feature-icon">
               </div>
            </div>
            <div class="col-lg-12 text-center mt-5">
                  <a href="#banner-form" class="dfm-btn">Apply Now</a>
            </div>
         </div>
    </div>
</div>




<section class="video-classes-section py-5">
  <div class="container">
    <div class="row align-items-center">
      
      <!-- Left: Video -->
      <div class="col-lg-7 mb-4 mb-lg-0">
        <div class="video-wrapper">
          <video autoplay muted loop playsinline class="w-100 rounded-3 shadow">
            <source src="/assets/frontend/stock-market-courses/video/trading-video.mp4" type="video/mp4">
            Your browser does not support the video tag.
          </video>
        </div>
      </div>

      <!-- Right: Info Cards -->
      <div class="col-lg-5">
        <div class="row">
          <!-- Repeatable Card -->
          <div class="col-6 mb-3">
            <div class="info-card d-flex align-items-start p-3 rounded-3 shadow-sm">
              <i class="fa fa-check-circle mt-1 mr-2"></i>
              <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>

          <div class="col-6 mb-3">
            <div class="info-card d-flex align-items-start p-3 rounded-3 shadow-sm">
              <i class="fa fa-check-circle mt-1 mr-2"></i>
              <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>

          <div class="col-6 mb-3">
            <div class="info-card d-flex align-items-start p-3 rounded-3 shadow-sm">
              <i class="fa fa-check-circle mt-1 mr-2"></i>
              <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>

          <div class="col-6 mb-3">
            <div class="info-card d-flex align-items-start p-3 rounded-3 shadow-sm">
              <i class="fa fa-check-circle mt-1 mr-2"></i>
              <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>

          <div class="col-6 mb-3">
            <div class="info-card d-flex align-items-start p-3 rounded-3 shadow-sm">
              <i class="fa fa-check-circle mt-1 mr-2"></i>
              <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>

          <div class="col-6 mb-3">
            <div class="info-card d-flex align-items-start p-3 rounded-3 shadow-sm">
              <i class="fa fa-check-circle mt-1 mr-2"></i>
              <p class="mb-0">Lorem Ipsum is simply dummy text of the printing and typesetting</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



    <div class="highlights-bar" id="highlights">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 my-4 text-center">
                    <h2 class="page-heading">Key Highlights</h2>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">
                    <h3 class="page-subheading">Career Opportunities <br><span>(100% Placement Assistance *)</span></h3>
                </div>
            </div>
        </div>
    </div>
      <div class="section-dfm-highlights">
        <div class="highlights-left"></div>
        <div class="highlights-right" style="background-image: url(/assets/frontend/stock-market-courses/images/highlight-bg.webp);"></div>
        <div class="container">
            <div class="row">
                <div class="col-lg-4"></div>
                    <div class="col-lg-8">
                        <div class="location-text-bar" style="background-image: url(/assets/frontend/stock-market-courses/images/dfm-landing-location-img.svg);">      
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Dealer-Equity-Derivatives.webp" alt="icon" class="highlights-icon">
                                <h3>Dealer - Equity or Derivatives</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Relationship-Manager-Executive.webp" alt="icon" class="highlights-icon">
                                <h3>Relationship Manager or Executive</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Financial-Advisor-or-Planner.webp" alt="icon" class="highlights-icon">
                                <h3>Financial Advisor or Planner</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Mutual-Fund-Specialist.webp" alt="icon" class="highlights-icon">
                                <h3>Mutual Fund Specialist</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Business-Development-Executive.webp" alt="icon" class="highlights-icon">
                                <h3>Dealer - Equity or Derivatives</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Client-Acquisition-Executive.webp" alt="icon" class="highlights-icon">
                                <h3>Relationship Manager or Executive</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Retail-Investor.webp" alt="icon" class="highlights-icon">
                                <h3>Financial Advisor or Planner</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Retail-Trader.webp" alt="icon" class="highlights-icon">
                                <h3>Mutual Fund Specialist</h3>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="highlights-dfm-card mb-4">
                                <img src="/assets/frontend/stock-market-courses/images/Sub-Broker.webp" alt="icon" class="highlights-icon">
                                <h3>Mutual Fund Specialist</h3>
                                </div>
                            </div>
                            <div class="col-lg-12 text-center mt-5">
                                 <a href="#banner-form" class="dfm-btn">Apply Now</a>
                           </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>


    <section class="dfm-certificates" id="certificates">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-8 text-center">
                  <h2 class="section-preheading">Students' Certificates</h2>
                  <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">
                  <h3 class="section-heading">Our Students <span>Who Got A Certificate</span> from NSE Academy</h3>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-6 col-md-6 my-2">
                  <div class="certificates-img">
                     <a href="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/krish-wadha.webp" data-lightbox="certificates">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/krish-wadha.webp" alt="certificates Image">
                     </a>
                  </div>
               </div>
               <div class="col-lg-6 col-md-6 my-2">
                  <div class="certificates-img">
                     <a href="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rishav-dugar.webp" data-lightbox="certificates">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rishav-dugar.webp" alt="certificates Image">
                     </a>
                  </div>
               </div>
               <div class="col-lg-12 text-center mt-5">
                  <a href="#banner-form" class="dfm-btn">Apply Now</a>
               </div>
            </div>
         </div>
    </section>



    <div class="section-dfm-placements" id="placements">
        <div class="container">
            <div class="row justify-content-center">
               <div class="col-lg-8 text-center">
                  <h2 class="section-preheading">Students' Placements</h2>
                  <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">
                  <h3 class="section-heading">Our Students <span>Who Got A Job</span> In The Financial Market</h3>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="owl-carousel owl-theme placements-carousel">
                     <!-- ✅ 12 Placement Items -->
                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/rohit-biswas.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Rohit Biswas</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>HDFC Securities</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Digital Relationship Manager</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Shivum Chakraborty</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>HDFC Securities</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Stock Analyst</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/md-shamsher.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Md Shamshed Ahmed</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Sharekhan</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Sales Executive</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/subrata-dutta.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Subrata Dutta</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Tradebulls Secrities Pvt.Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Financial Analyst</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/dhruv-jaiswal.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Dhruv Jaiswal</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>VC Corporate Advisore Pvt.Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Financial Analyst</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/asish-kr-singh.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Ashish Kumar Singh</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Shine Capital Advisors Pvt. Ltd..</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Mutual Fund Advisor</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/bijoy-mondal.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Bijay Mandal</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>HDFC Securities</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Stock Analyst</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/harsh-doshi.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Harsh Doshi</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Kotak Securities</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Assistant Manager</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/abhijit-dey.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Abhijit Dey</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>VC Corporate Advisors Pvt.Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Equity Advisor</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/alok.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Aloke Ghorami</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Excel Stock Broking Pvt. Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Option Trader</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/sayan.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Sayan Majumder</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Excel Stock Broking Pvt. Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Option Trader</h6>
                     </div>

                     <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/vikas-srivastava.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Vikash Srivastava</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Tradebulls Securities Pvt. Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Financial Analyst</h6>
                     </div>
					 
					 
					 
					 
					 
					 
					 
					 <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/tanishq-surana.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Tanishq Surana</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Tradebulls Securities Pvt. Ltd.</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Equity Advisor</h6>
                     </div>
					 
					 <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/shibam-saha.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Shibam Saha</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>Sanjeev kejriwal & Associates</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">Assistant Executive</h6>
                     </div>
					 
					 <div class="placements-box">
                        <img src="/assets/frontend/stock-market-courses/images/atique-islam.webp" alt="Profile" class="img-fluid profile-img">
                        <h3 class="title-text">Atique Islam</h3>
                        <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid d-inline">
                        <h4>Company</h4>
                        <h6>SMC Global Securities Limited</h6>

                        <h4>Designation</h4>
                        <h6 class="mb-0">RM-Sales</h6>
                     </div>
					
		 
					 
					 
					 
					 
                  </div>
                  <div class="col-lg-12 text-center text-lg-right mt-5">
                     <a href="#banner-form" class="dfm-btn">Apply Now</a>
                  </div>
               </div>
            </div>
        </div>
    </div>


    <div class="section-dfm-brand" id="recruiter">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="section-preheading">Our Recruiter</h2>
                    <img src="/assets/frontend/stock-market-courses/images/page-icon-1.svg" alt="" class="img-fluid">
                    <h3 class="section-heading">Our Alumni <span>Works At</span></h3>
                </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="carousel-dfm-container">
                     <ul class="slide-dfm-track">
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-1.webp" alt="Placeholder 1"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-2.webp" alt="Placeholder 2"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-3.webp" alt="Placeholder 3"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-4.webp" alt="Placeholder 4"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-5.webp" alt="Placeholder 5"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-6.webp" alt="Placeholder 6"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-7.webp" alt="Placeholder 7"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-8.webp" alt="Placeholder 8"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-9.webp" alt="Placeholder 9"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-10.webp" alt="Placeholder 7"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-11.webp" alt="Placeholder 8"></li>
                           <li class="dfm-slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-12.webp" alt="Placeholder 9"></li>
                     </ul>
                  </div>
               </div>
               <div class="col-lg-12 text-center mt-5">
                  <a href="#banner-form" class="dfm-btn">Apply Now</a>
               </div>
            </div>
        </div>
   </div>



   <div class="section-dfm-location" id="location">
      <div class="location-left"></div>
      <div class="location-right" style="background-image: url(/assets/frontend/stock-market-courses/images/dfm-location-img.svg);"></div>
      <div class="container">
         <div class="row">
            <div class="col-lg-7">
                <div class="location-text-bar" style="background-image: url(/assets/frontend/stock-market-courses/images/dfm-landing-location-img.svg);">
                    <h2 class="text-white mb-5">ICA Edu Skills | Financial Market Training Institute</h2>

                    <ul class="location-contact">
                        <li class="li"><a href=""><img src="/assets/frontend/stock-market-courses/images/map-location-icon.svg" alt="icon" class="highlights-icon">2nd Floor, 4, Brabourne Rd Radha Bazar, near Tea board Bus Stand, Dalhousie, Lal Bazar, Kolkata, West Bengal 700001</a></li>
                        <li class="li"><a href="mailto:info@icajobguarantee.com"><img src="/assets/frontend/stock-market-courses/images/mail-icon.svg" alt="icon" class="highlights-icon">info@icajobguarantee.com</a></li>
                        <li class="li"><a href="tel:+08450006000"><img src="/assets/frontend/stock-market-courses/images/phone-icon-ica.svg" alt="icon" class="highlights-icon">08450006000</a></li>
                    </ul>
                </div>
            </div>
         </div>
      </div>
   </div>





      <footer>
        <section id="dfm-footer-area" class="dfm-footer-area">
            <div class="container">
                <div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="copy-right-text">
                            <p class="text-secondary">© 2025 - ICA Edu Skills Pvt. Ltd. All rights reserved</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="copy-right-menu-item float-right ul-li">
                                <ul>
                                    <li><a href="#" class="text-secondary">License</a></li>
                                    <li><a href="#" class="text-secondary">Privacy &amp; Policy</a></li>
                                    <li><a href="#" class="text-secondary">Term Of Service</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
      </footer>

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
    <script src="{{ url('assets/js/lightbox.js') }}"></script>
    <script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
    <script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
    <script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/js/waypoints.min.js') }}"></script>
    <script src="{{ url('assets/js/jquery-ui.js') }}"></script>
    <script src="{{ url('/assets/frontend/stock-market-courses/js/main.js') }}"></script>
</body>
</html>