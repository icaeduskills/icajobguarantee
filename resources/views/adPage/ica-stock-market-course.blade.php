@extends('layouts.ad-main')

@section('content')

<!-- Start of Header section

   ============================================= -->

<header>

   <div id="main-menu"  class="main-menu-container header-style-2">

      <div class="header-top">

         <div class="container-fluid">

            <div class="row">

               <div class="col-md-7">

               </div>

               <div class="col-md-5 top-right-bar">

                  <div class="header-top-bar ul-li">

                     <ul>

                        <li><a href="tel:+08450006000"><i class="fas fa-phone-square"></i> 08450006000</a></li>

                        <li><a target="_blank" href="https://wa.me/9147421932?text=Hello%2C%20I%20would%20like%20to%20know%20more%20about%20the%20stock%20market%20course.%20Please%20guide%20me."><i class='fas fa-comment-alt'></i> Chat With Us</a></li>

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

                  <a class="navbar-brand text-uppercase" href="javascript:void(0)"><img src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills"></a>

               </div>

               <!-- /.navbar-header -->						

               <!-- Collect the nav links, forms, and other content for toggling -->

               <nav class="navbar-menu float-right">

                  <div class="nav-menu ul-li">

                     <ul>

                        <li class="">

                           <a href="#placements">Placements</a>

                        </li>

                        <li class="">

                           <a href="#trainers">Trainers</a>

                        </li>

                        <li class="">

                           <a href="#classroom">Gallery</a>

                        </li>

                        <li class="">

                           <a href="#modules">Modules</a>

                        </li>

                        <li class="">

                           <a href="#course-details">Course Details</a>

                        </li>

                        <li class="">

                           <a href="#career">Career</a>

                        </li>

                        <li class="">

                           <a href="#recruiters">Recruiters</a>

                        </li>						

                     </ul>

                  </div>

               </nav>

               <div class="mobile-menu">

                  <div class="logo"><a href="javascript:void(0)"><img src="{{ url('assets/img/logo/logo.png') }}" alt="Logo"></a></div>

                  <nav>

                     <ul>

                        <li class="">

                           <a href="#placements">Placements</a>

                        </li>

                        <li class="">

                           <a href="#trainers">Trainers</a>

                        </li>

                        <li class="">

                           <a href="#gallery">Gallery</a>

                        </li>

                        <li class="">

                           <a href="#modules">Modules</a>

                        </li>

                        <li class="">

                           <a href="#course-details">Course Details</a>

                        </li>

                        <li class="">

                           <a href="#career">Career</a>

                        </li>

                        <li class="">

                           <a href="#recruiters">Recruiters</a>

                        </li>						

                     </ul>

                  </nav>

               </div>

            </div>

         </div>

      </div>

   </div>

</header>


<div class="stock-main-banner" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/stock-banner.webp);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 text-center">
                <h2 class="mb-4 fs-1 fw-bold banner-heading">Stock Market Courses</h2>
                <h6>Become a Certified GST Professional in top MNCs. Learn GST return filing, GST using Tally, & practice GSTN with a real-life projects.</h6>

               <div class="make-career">
                  <h5>Create Wealth | Grow Wealth | Make A Career</h5>
                  <h6>Whatever your goal is, we will prepare you accordingly</h6>
               </div>

               <div class="row">
                  <div class="col-lg-4">
                     <div class="stock-banner-option">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/check-icon.svg" alt="" class="img-fluid">
                        <p>Stock Trading Training Futures & Options Trading Training</p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="stock-banner-option">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/check-icon.svg" alt="" class="img-fluid">
                        <p>Stock Investment Training Mutual Fund Training Bond Market Training</p>
                     </div>
                  </div>
                  <div class="col-lg-4">
                     <div class="stock-banner-option">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/check-icon.svg" alt="" class="img-fluid">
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



   <section class="stock-features">
      <div class="container">
         <div class="row">
            <div class="col-lg-3">
               <div class="feature-card">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/certifications.svg" alt="icon" class="feature-icon">
                  <h3>4</h3>
                  <p>Certifications</p>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="feature-card">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/book.svg" alt="icon" class="feature-icon">
                  <h3>Classes</h3>
                  <p>Offline | Online</p>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="feature-card">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shield.svg" alt="icon" class="feature-icon">
                  <h3>Trading</h3>
                  <p>Simulation</p>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="feature-card">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/building.svg" alt="icon" class="feature-icon">
                  <h3>Placement</h3>
                  <p>Assistance</p>
               </div>
            </div>
         </div>
      </div>
   </section>

   <section class="stock-courses">
      <div class="container">
         <div class="row">
            <div class="col-lg-7">
               <h2 class="section-preheading">Training Section</h2>
               <h3 class="section-heading">Explore the <span>Financial Market Courses</span></h3>
            </div>
            <div class="col-lg-5">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               
               <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                  <li class="nav-item" role="presentation">
                     <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Diploma in Financial Markets (DFM)</button>
                  </li>
                  <li class="nav-item" role="presentation">
                     <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Stock Market Course In Kolkata (DFM - Level 1)</button>
                  </li>
                  </ul>
                  <div class="tab-content" id="pills-tabContent">
                  <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                     
                     <div id="financial-market-course4" class="tab-content-1 pt35" style="display: block;">
                              <div class="course-details-content">
                                 <div class="affiliate-market-guide mb65">
                                    <div class="affiliate-market-accordion">
                                       <div id="accordion" class="panel-group">
                                                                                                                              <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_0">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_0" aria-expanded="false" aria-controls="collapse_financial-market-course_0">
                                                   <span>01</span> Financial Markets Beginner's Module
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 6 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_0" class="collapse" aria-labelledby="heading_financial-market-course_0" data-parent="#accordion" style="">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_1">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_1" aria-expanded="true" aria-controls="collapse_financial-market-course_1">
                                                   <span>02</span> Derivatives Market Dealers Module
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_1" class="collapse " aria-labelledby="heading_financial-market-course_1" data-parent="#accordion">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_2">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_2" aria-expanded="true" aria-controls="collapse_financial-market-course_2">
                                                   <span>03</span> Macro Economics
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_2" class="collapse " aria-labelledby="heading_financial-market-course_2" data-parent="#accordion">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_3">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_3" aria-expanded="true" aria-controls="collapse_financial-market-course_3">
                                                   <span>04</span> Fundamental Analysis
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_3" class="collapse " aria-labelledby="heading_financial-market-course_3" data-parent="#accordion">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_4">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_4" aria-expanded="true" aria-controls="collapse_financial-market-course_4">
                                                   <span>05</span> Technical Analysis
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_4" class="collapse " aria-labelledby="heading_financial-market-course_4" data-parent="#accordion">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_5">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_5" aria-expanded="true" aria-controls="collapse_financial-market-course_5">
                                                   <span>06</span> Currency, Commodity &amp; Fixed Income
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 3 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_5" class="collapse " aria-labelledby="heading_financial-market-course_5" data-parent="#accordion">
                                                <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Currency Market
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Commodity Market
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Fixed Income Market
                                                   </div>
                                                                                                     
                                                </div>
                                             </div>
                                          </div>
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_6">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_6" aria-expanded="true" aria-controls="collapse_financial-market-course_6">
                                                   <span>07</span> Mutual Funds
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 6 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_6" class="collapse " aria-labelledby="heading_financial-market-course_6" data-parent="#accordion">
                                                <div class="panel-body">
                                                                                                      <div class="">
                                                      <strong> Lecture 1 : </strong> Mutual Funds Basics
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 2 : </strong> Types of Mutual Funds
                                                   </div>
                                                                                                      <div class="">
                                                      <strong> Lecture 3 : </strong> Offer Document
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_7">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_7" aria-expanded="true" aria-controls="collapse_financial-market-course_7">
                                                   <span>08</span> Life Insurance
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 5 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_7" class="collapse " aria-labelledby="heading_financial-market-course_7" data-parent="#accordion">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_8">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_8" aria-expanded="true" aria-controls="collapse_financial-market-course_8">
                                                   <span>09</span> Financial Planning
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 6 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_8" class="collapse " aria-labelledby="heading_financial-market-course_8" data-parent="#accordion">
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
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_financial-market-course_9">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_financial-market-course_9" aria-expanded="true" aria-controls="collapse_financial-market-course_9">
                                                   <span>10</span> Soft Skills
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span> Hours</span>
                                                      <span> 5 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_financial-market-course_9" class="collapse " aria-labelledby="heading_financial-market-course_9" data-parent="#accordion">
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
                              </div>
                           </div>
                  </div>
                  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                    
                     
                           <div id="stock-market-course-in-kolkata4" class="tab-content-1 pt35" style="display: block;">
                              <div class="course-details-content">
                                 <div class="affiliate-market-guide mb65">
                                    <div class="affiliate-market-accordion">
                                       <div id="accordion" class="panel-group">
                                                                                                                              <div class="panel">
                                             <div class="panel-title" id="heading_stock-market-course-in-kolkata_0">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_stock-market-course-in-kolkata_0" aria-expanded="true" aria-controls="collapse_stock-market-course-in-kolkata_0">
                                                   <span>01</span> Financial Markets Beginner's Module
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span>50 Hours</span>
                                                      <span> 6 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_stock-market-course-in-kolkata_0" class="collapse " aria-labelledby="heading_stock-market-course-in-kolkata_0" data-parent="#accordion">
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
                                                                                                      <div>
                                                                                                         </div>
                                                </div>
                                             </div>
                                          </div>
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_stock-market-course-in-kolkata_1">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_stock-market-course-in-kolkata_1" aria-expanded="true" aria-controls="collapse_stock-market-course-in-kolkata_1">
                                                   <span>02</span> Derivatives Market Dealers Module
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span>50 Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_stock-market-course-in-kolkata_1" class="collapse " aria-labelledby="heading_stock-market-course-in-kolkata_1" data-parent="#accordion">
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
                                                                                                      <div>
                                                                                                         </div>
                                                </div>
                                             </div>
                                          </div>
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_stock-market-course-in-kolkata_2">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_stock-market-course-in-kolkata_2" aria-expanded="true" aria-controls="collapse_stock-market-course-in-kolkata_2">
                                                   <span>03</span> Macro Economics
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span>50 Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_stock-market-course-in-kolkata_2" class="collapse " aria-labelledby="heading_stock-market-course-in-kolkata_2" data-parent="#accordion">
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
                                                                                                      <div>
                                                                                                         </div>
                                                </div>
                                             </div>
                                          </div>
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_stock-market-course-in-kolkata_3">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_stock-market-course-in-kolkata_3" aria-expanded="true" aria-controls="collapse_stock-market-course-in-kolkata_3">
                                                   <span>04</span> Fundamental Analysis
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span>50 Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_stock-market-course-in-kolkata_3" class="collapse " aria-labelledby="heading_stock-market-course-in-kolkata_3" data-parent="#accordion">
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
                                                                                                      <div>
                                                                                                         </div>
                                                </div>
                                             </div>
                                          </div>
                                                                                                                                                                        <div class="panel">
                                             <div class="panel-title" id="heading_stock-market-course-in-kolkata_4">
                                                <div class="ac-head">
                                                   <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapse_stock-market-course-in-kolkata_4" aria-expanded="true" aria-controls="collapse_stock-market-course-in-kolkata_4">
                                                   <span>05</span> Technical Analysis
                                                   </button>
                                                   <!-- <div class="course-by">
                                                      BY: <b>TONI KROSS</b> 
                                                      
                                                      </div> -->
                                                   <div class="leanth-course">
                                                      <span>20 Hours</span>
                                                      <span> 4 Lecture</span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div id="collapse_stock-market-course-in-kolkata_4" class="collapse " aria-labelledby="heading_stock-market-course-in-kolkata_4" data-parent="#accordion">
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
                                                                                                      <div>
                                                                                                         </div>
                                                </div>
                                             </div>
                                          </div>
                                                                                                                           </div>
                                    </div>
                                 </div>
                                 <!-- /market guide -->
                              </div>
                           </div>
                  </div>
               </div>  
            </div>
            <div class="col-lg-5">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
      </div>
   </section>


   <section class="section-experts">
      <div class="container">
         <div class="row">
            <div class="col-lg-7">
               <h2 class="section-preheading">Our Trainers</h2>
               <h3 class="section-heading">Learn from the <span>Market Experts</span></h3>
            </div>
            <div class="col-lg-5">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-4 my-4">
               <div class="experts-bar">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/trainer-1.png" alt="" class="img-fluid">
                  <p><strong>Industry Experience :</strong> Capital Markets educator having 23 years of experience in stock broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in Corporate Banking of RBL Bank.</p>
                  <h5>Mr. Anish Gandhi</h5>
               </div>
            </div>
            <div class="col-lg-4 my-4">
               <div class="experts-bar">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/trainer-2.png" alt="" class="img-fluid">
                  <p><strong>Industry Experience :</strong> Capital Markets educator having 23 years of experience in stock broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in Corporate Banking of RBL Bank.</p>
                  <h5>Mr. Anish Gandhi</h5>
               </div>
            </div>
            <div class="col-lg-4 my-4">
               <div class="experts-bar">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/trainer-3.png" alt="" class="img-fluid">
                  <p><strong>Industry Experience :</strong> Capital Markets educator having 23 years of experience in stock broking and trading. Worked in Depository Services of HDFC Bank Limited and as Vice President in Corporate Banking of RBL Bank.</p>
                  <h5>Mr. Anish Gandhi</h5>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
      </div>
   </section>

      <div class="section-highlights">
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-7">
                  <h2 class="section-preheading">Key Highlights</h2>
                  <h3 class="section-heading">Career Opportunities <span>(100% Placement Assistance *)</span></h3>
               </div>
               <div class="col-lg-5">
                  <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                     <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-5 mb-4">
                  <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/ica-stock.webp" alt="" class="img-fluid">
               </div>
               <div class="col-lg-7 mb-4">
                  <div class="row">
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Dealer-Equity-Derivatives.png" alt="icon" class="highlights-icon">
                           <h3>Dealer - Equity or Derivatives</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Relationship-Manager-Executive.png" alt="icon" class="highlights-icon">
                           <h3>Relationship Manager or Executive</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Financial-Advisor-or-Planner.png" alt="icon" class="highlights-icon">
                           <h3>Financial Advisor or Planner</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Mutual-Fund-Specialist.png" alt="icon" class="highlights-icon">
                           <h3>Mutual Fund Specialist</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Business-Development-Executive.png" alt="icon" class="highlights-icon">
                           <h3>Dealer - Equity or Derivatives</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Client-Acquisition-Executive.png" alt="icon" class="highlights-icon">
                           <h3>Relationship Manager or Executive</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Retail-Investor.png" alt="icon" class="highlights-icon">
                           <h3>Financial Advisor or Planner</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Retail-Trader.png" alt="icon" class="highlights-icon">
                           <h3>Mutual Fund Specialist</h3>
                        </div>
                     </div>
                     <div class="col-lg-4">
                        <div class="highlights-card mb-4">
                           <img src="https://www.icajobguarantee.com/assets/img/icons/Sub-Broker.png" alt="icon" class="highlights-icon">
                           <h3>Mutual Fund Specialist</h3>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-12">
                  <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                     <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <section class="stock-certificates">
         <div class="container">
            <div class="row">
               <div class="col-lg-7">
                  <h2 class="section-preheading">Students' Certificates</h2>
                  <h3 class="section-heading">Our Students <span>Who Got A Certificate</span> from NSE Academy</h3>
               </div>
               <div class="col-lg-5">
                  <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                     <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
                  </div>
               </div>
            </div>
            <div class="row">
               <div class="col-lg-6">
                  <div class="certificates-img">
                     <a href="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/krish-wadha.webp" data-lightbox="certificates">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/krish-wadha.webp" alt="certificates Image">
                     </a>
                  </div>
               </div>
               <div class="col-lg-6">
                  <div class="certificates-img">
                     <a href="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rishav-dugar.webp" data-lightbox="certificates">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rishav-dugar.webp" alt="certificates Image">
                     </a>
                  </div>
               </div>
               <div class="col-lg-12">
                  <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                     <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
                  </div>
               </div>
            </div>
         </div>
      </section>

   <div class="section-placements" id=>
      <div class="container">
         <div class="row align-items-center justify-content-between">
            <div class="col-lg-7">
               <h2 class="section-preheading">Students' Placements</h2>
               <h3 class="section-heading">Our Students <span>Who Got A Job</span> In The Financial Market</h3>
            </div>
            <div class="col-lg-5">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <div class="owl-carousel placements-slider">
                  <!-- Item 1 -->
                  <div class="placements-box">
                  <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/rohit-biswas.webp" alt="Profile" class="img-fluid">
                  </div>
                  <h3 class="title-text">Rohit Biswas</h3>
                  <div class="line"></div>
                  <h4>Company</h4>
                  <h6>HDFC Securities</h6>

                  <h4>Designation</h4>
                  <h6 class="mb-0">Digital Relationship Manager</h6>
                  </div>

                  <!-- Item 2 -->
                  <div class="placements-box">
                  <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" alt="Profile" class="img-fluid">
                  </div>
                  <h3 class="title-text">Shivum Chakraborty</h3>
                  <div class="line"></div>
                  <h4>Company</h4>
                  <h6>Stock Analyst</h6>

                  <h4>Designation</h4>
                  <h6 class="mb-0">HDFC Securities</h6>
                  </div>

                  <!-- Item 3 -->
                  <div class="placements-box">
                  <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/md-shamsher.webp" alt="Profile" class="img-fluid">
                  </div>
                  <h3 class="title-text">Md Shamshed Ahmed</h3>
                  <div class="line"></div>
                  <h4>Company</h4>
                  <h6>Sharekhan</h6>

                  <h4>Designation</h4>
                  <h6 class="mb-0">Sales Executive</h6>
                  </div>

                  <!-- Item 4 -->
                  <div class="placements-box">
                  <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                     <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/subrata-dutta.webp" alt="Profile" class="img-fluid">
                  </div>
                  <h3 class="title-text">Subrata Dutta</h3>
                  <div class="line"></div>
                  <h4>Company</h4>
                  <h6>Tradebulls Secrities Pvt.Ltd.</h6>

                  <h4>Designation</h4>
                  <h6 class="mb-0">Financial Analyst</h6>
                  </div>

                  <!-- Item 5 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/dhruv-jaiswal.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Dhruv Jaiswal</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>VC Corporate Advisore Pvt.Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Financial Analyst</h6>
                  </div>

                  <!-- Item 6 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/asish-kr-singh.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Ashish Kumar Singh</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>Shine Capital Advisors Pvt. Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Mutual Fund Advisor</h6>
                  </div>

                  <!-- Item 7 -->
                  <!-- <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/akash-sarkar.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Dhruv Jaiswal</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>VC Corporate Advisore Pvt.Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Financial Analyst</h6>
                  </div> -->
                  <!-- Item 8 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/bijoy-mondal.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Bijay Mandal</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>HDFC Securities</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Stock Analyst</h6>
                  </div>
                  <!-- Item 9 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/harsh-doshi.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Harsh Doshi</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>Kotak Securities</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Assistant Manager</h6>
                  </div>
                  <!-- Item 10 -->
                  <!-- <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/siddhartha.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Dhruv Jaiswal</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>VC Corporate Advisore Pvt.Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Financial Analyst</h6>
                  </div> -->
                  <!-- Item 11 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/abhijit-dey.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Abhijit Dey</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>VC Corporate Advisors Pvt.Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Equity Advisor</h6>
                  </div>
                  <!-- Item 12 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/alok.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Aloke Ghorami</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>Excel Stock Broking Pvt. Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Option Trader</h6>
                  </div>
                  <!-- Item 13 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/sayan.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Sayan Majumder</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>Excel Stock Broking Pvt. Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Option Trader</h6>
                  </div>
                  <!-- Item 14 -->
                  <div class="placements-box">
                     <div class="profile-img" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/profile-img-obj.svg);">
                        <img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/vikas-srivastava.webp" alt="Profile" class="img-fluid">
                     </div>
                     <h3 class="title-text">Vikash Srivastava</h3>
                     <div class="line"></div>
                     <h4>Company</h4>
                     <h6>Tradebulls Securities Pvt. Ltd.</h6>

                     <h4>Designation</h4>
                     <h6 class="mb-0">Financial Analyst</h6>
                  </div>
               </div>
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
      </div>
   </div>

   <!-- <section class="stock-gallery">
      <div class="container">
         <div class="row">
            <div class="col-lg-7">
               <h2 class="section-preheading">Galleries</h2>
               <h3 class="section-heading">Classroom <span>Views</span></h3>
            </div>
            <div class="col-lg-5">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <div class="gallery-img">
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
                  <a href="https://placehold.co/600x400" data-lightbox="gallery">
                     <img src="https://placehold.co/300x300" alt="Gallery Image">
                  </a>
               </div>
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
      </div>
   </section> -->

   
   <div class="section-brand">
      <div class="container">
         <div class="row">
            <div class="col-lg-7">
               <h2 class="section-preheading">Our Recruiter</h2>
               <h3 class="section-heading">Our Alumni <span>Works At</span></h3>
            </div>
            <div class="col-lg-5">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-lg">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <div class="carousel-container">
                  <ul class="slide-track">
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-1.webp" alt="Placeholder 1"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-2.webp" alt="Placeholder 2"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-3.webp" alt="Placeholder 3"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-4.webp" alt="Placeholder 4"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-5.webp" alt="Placeholder 5"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-6.webp" alt="Placeholder 6"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-7.webp" alt="Placeholder 7"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-8.webp" alt="Placeholder 8"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-9.webp" alt="Placeholder 9"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-10.webp" alt="Placeholder 7"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-11.webp" alt="Placeholder 8"></li>
                     <li class="slide"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logo-12.webp" alt="Placeholder 9"></li>
                  </ul>
               </div>
            </div>
            <div class="col-lg-12">
               <div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font btn-small">
                  <a href="#banner-form">Learn more <i class="fas fa-caret-right"></i></a>
               </div>
            </div>
         </div>
      </div>
   </div>


   <div class="section-location">
      <div class="location-left" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/logation-img-left.webp);"></div>
      <div class="location-right" style="background-image: url(https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/location-right-img.webp);"></div>
      <div class="container">
         <div class="row">
            <div class="col-lg-6">
               <h2 class="text-white mb-5">ICA Edu Skills | Financial Market Training Institute</h2>

               <ul class="location-contact">
                  <li class="li"><a href=""><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/map-location-icon.svg" alt="icon" class="highlights-icon">2nd Floor, 4, Brabourne Rd Radha Bazar, near Tea board Bus Stand, Dalhousie, Lal Bazar, Kolkata, West Bengal 700001</a></li>
                  <li class="li"><a href="tel:+08450006000"><img src="https://www.icajobguarantee.com/assets/frontend/stock-market-courses/images/phone-icon-ica.svg" alt="icon" class="highlights-icon">08450006000</a></li>
               </ul>

            </div>
         </div>
      </div>
   </div>




<!-- End our Recruiters section

   ============================================= -->





@endsection

@section('script')

<!-- ============================================================== -->

<!-- CHARTS -->

@endsection