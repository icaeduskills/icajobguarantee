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
    <link href="https://www.icajobguarantee.com/assets/css/fontawesome-all.css" rel="stylesheet">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.carousel.min.css" />
    <link rel="stylesheet" href="https://www.myidcm.com/assets/frontend/vendors/owl-carousel/css/owl.theme.default.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/lightgallery@2.7.1/css/lightgallery-bundle.min.css"/>
    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="https://www.icajobguarantee.com/assets/css/responsive.css" rel="stylesheet">
    <link href="{{ url('assets/frontend/theme-v5/css/main.css') }}" rel="stylesheet" />
    

</head>
<body>



<!-- Work By Soumen -->

<header class="custom-header-style">
    <!-- <div id="main-menu"  class="main-menu-container header-style-2">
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
    </div> -->
    <nav class="navbar navbar-light bg-light fixed-top">
        <a class="navbar-brand">
            <img src="https://www.icajobguarantee.com/assets/images/logo.png" alt="" class="img-fluid">
        </a>
        <form class="form-inline d-none d-lg-block">
            <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2">
                <div class="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                    </svg>
                </div>
                <span>Reserve My Free Counselling Slot</span>
            </a>
        </form>
    </nav>

</header>	

<div class="main-banner d-flex align-items-lg-center align-items-md-start" style="background-image: url({{ url('assets/frontend/theme-v5/images/landing-banner-back.svg') }});">
    <div class="obj-banner-top"><img src="{{ url('assets/frontend/theme-v5/images/obj-banner.svg') }}" alt="Video" class="img-fluid"></div>
    <div class="obj-banner-bottom"><img src="{{ url('assets/frontend/theme-v5/images/obj-banner.svg') }}" alt="Video" class="img-fluid"></div>
    <div class="banner-right-bar"><img src="{{ url('assets/frontend/theme-v5/images/banner-right-1.png') }}" alt="Video" class="img-fluid"></div>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-xl-7 col-md-12">
                <h2 class="mb-4 banner-heading">3 out of 5 graduates in India are still <span>Unemployed!</span></h2>
                <h6 class="text-white mb-3 mt-3">Don’t let your name join the list. Start your accounting career with ICA</h6>
                <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn mt-4">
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
</div>



<div class="section-first-job">
   <div class="ice-left-bar"><img src="{{ url('assets/frontend/theme-v5/images/first-job.svg') }}" alt="Video" class="img-fluid first-job-bar"></div>
   <div class="ice-left-bar"><img src="{{ url('assets/frontend/theme-v5/images/first-job-md.svg') }}" alt="Video" class="img-fluid first-job-md"></div>
   <div class="ice-left-bar"><img src="{{ url('assets/frontend/theme-v5/images/first-job-sm.svg') }}" alt="Video" class="img-fluid first-job-sm-bar"></div>
</div>



<div class="section-job-ready">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 mb-3 text-center">
                <h2> ICA Turns Graduates into <br> <span>Job-Ready Professionals</span></h2>
                <h6>At ICA, you don’t just learn — you practice on 10 simulation software. Get trained by industry experts and start earning within 6 months.</h6>
                <img src="{{ url('assets/frontend/theme-v5/images/10-simulation-software.webp') }}" alt="" class="img-fluid simulation-images">
                <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4">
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
</div>

<div class="section-experience">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7 mb-3 text-center">
                <h2>Get Paid While You<br><span>Gain Real Experience</span></h2>
                <h6>No unpaid internships. ICA ensures you get <span class="fw-bold">hands on experience + a stipend</span> before your first job.</h6>
                <img src="{{ url('assets/frontend/theme-v5/images/gain-img.svg') }}" alt="" class="img-fluid">

                <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="17" x2="17" y2="7"></line>
                        <polyline points="7 7 17 7 17 17"></polyline>
                        </svg>
                    </div>
                    <span>Apply for Training + Internship</span>
                </a>
            </div>
        </div>
    </div>
</div>


<div class="section-certifications">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-lg-9 text-center mb-3">
            <h2 class="mb-3">4 Industry-Recognized Certifications That Validate Your Skills</h2>
            <h6>Your skills deserve proof — certifications that employers trust</h6>
         </div>
      </div>
      <div class="row">
         <div class="col-md-3 text-center mb-2">
            <img src="../../public/upload/2023-08-23/CIA-Plus-Certificate.webp" alt="" class="img-fluid simulation-images">
         </div>
         <div class="col-md-3 text-center mb-2">
            <img src="../../public/upload/2023-05-12/sap-certificate.png" alt="" class="img-fluid simulation-images">
         </div>
         <div class="col-md-3 text-center mb-2">
            <img src="../../public/upload/2024-05-24/ms-office-course-certification.webp" alt="" class="img-fluid simulation-images">
         </div>
         <div class="col-md-3 text-center mb-2">
            <img src="../../public/upload/2024-09-23/zoho-books-certification.webp" alt="" class="img-fluid simulation-images">
         </div>
         <div class="col-lg-12 text-center">
            <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4">
               <div class="icon">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <line x1="7" y1="17" x2="17" y2="7"></line>
                  <polyline points="7 7 17 7 17 17"></polyline>
                  </svg>
               </div>
               <span>Apply now to know more</span>
            </a>
         </div>
      </div>
   </div>
</div>


<div class="section-number">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <img src="{{ url('assets/frontend/theme-v5/images/number.svg') }}" alt="" class="img-fluid number-images">
            </div>
        </div>
    </div>
</div>


<div class="section-outcomes2">
  <div class="container">
    <div class="row justified-content-center">
      <div class="col-lg-11">
        <div class="text-center mb-5">
          <!-- <h6 class="text-white h5">Video story</h6> -->
          <h3 class="text-white h1">Our Students</h3>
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





<div class="section-courses">
    <div class="container">
        <div class="row box-center">
            <div class="col-lg-11">
                <div class="mb-5">
                    <h2 class="text-highlight fw-bold">Our Courses</h2>
                </div>

                <div class="row mt-4">
                    <!-- Card 1 -->
                    <div class="col-md-4 col-xs-12">
                    <div class="card rounded-4 overflow-hidden mb-3">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/certified-industrial--accountant-plus.webp" class="card-img-top" alt="">
                        <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Certified Industrial Accountant - Plus</h5>
                        <div class="d-flex justify-content-between small mb-3">
                            <span><i class="fas fa-clock"></i> 12 Months</span>
                            <span><i class="fas fa-book"></i> 7 Modules</span>
                        </div>
                        <a href="javascript:void(0)" onclick="showCourse('plus')" class="btn btn-landing w-100">View More</a>
                        </div>
                    </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4 col-xs-12">
                    <div class="card rounded-4 overflow-hidden mb-3">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-05/certified-industrial-accountant.webp" class="card-img-top" alt="">
                        <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Certified Industrial Accountant</h5>
                        <div class="d-flex justify-content-between small mb-3">
                            <span><i class="fas fa-clock"></i> 12 Months</span>
                            <span><i class="fas fa-book"></i> 7 Modules</span>
                        </div>
                        <a href="javascript:void(0)" onclick="showCourse('main')" class="btn btn-landing w-100 mt-4">View More</a>
                        </div>
                    </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4 col-xs-12">
                    <div class="card rounded-4 overflow-hidden mb-3">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/certified-industrial-accountant-express.webp" class="card-img-top" alt="">
                        <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Certified Industrial Accountant - Express</h5>
                        <div class="d-flex justify-content-between small mb-3">
                            <span><i class="fas fa-clock"></i> 12 Months</span>
                            <span><i class="fas fa-book"></i> 7 Modules</span>
                        </div>
                        <a href="javascript:void(0)" onclick="showCourse('express')" class="btn btn-landing w-100">View More</a>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- === COURSE DETAILS SECTIONS === -->

                <div id="course-plus" class="custom-container my-5">
                    <h1 class="main-title mb-4">Certified Industrial Accountant - Plus</h1>
                    <p class="intro-text mb-5">
                        Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.
                    </p>

                    <h2 class="objective-title mb-4">Course Objective</h2>
                    <ul>
                        <li>Learn techniques for Business Computer Applications that guide you on tools and software programs used in the workplace.</li>
                        <li>Shape your journey from beginners to high-paid professionals by learning account fundamentals, creating financial statements, and more.</li>
                        <li>Master yourself in Tally Prime by learning TDS, Payroll, and Inventory Management.</li>
                        <li>The course will equip you with business communication and interview skills.</li>
                        <li>Guide you through the direct taxation system in India, income tax, and tax laws.</li>
                        <li>Accounting Course helps you understand, GST, GST Return, and GST using Tally.</li>
                        <li>Get familiar with advanced accounting features, Accounts Reconciliation, and Journal Entries.</li>
                    </ul>
                    <h2 class="objective-title mb-4">Prerequisites</h2>
                    <p>No prior knowledge of accounting is needed to enroll in an Accounting Course. Anyone can join accounting classes after completing 12th.</p>
                    <h2 class="objective-title mb-4">Why Accounting Certification?</h2>
                    <p>Explore a rewarding career by joining an accounting Class, under expert guidance and industry-recognized certification.</p>
                    <ul>
                        <li>Stand Out: Beat the competitive job market with an advanced skill set in accounting.</li>
                        <li>Boost Your Salary: A better skill set keeps you one step ahead and allows you to earn more.</li>
                        <li>Master Your Craft: Gain expertise in specific accounting areas.</li>
                        <li>Advance Your Career: Allows you to grab the opportunity in leadership roles.</li>
                        <li>Future-Proof Your Skills: Stay updated with the latest trends in the industry.</li>
                    </ul>

                    <h2 class="objective-title mb-4">Who Should Enroll in the Accounting Course?</h2>
                    <p>The accounting course perfectly fits those, who are passionate about learning accounts and moving a career ahead in the accounting industry:</p>
                    <ul>
                        <li>One who is interested in learning accounts or managing their business accounts.</li>
                        <li>People who have already completed B.COM, or M.COM or have basic accounting knowledge.</li>
                        <li>Open an opportunity for CAs, CSs, and Tax practitioners to join accounting classes for advanced learning.<br /><br /></li>
                    </ul>
                    <h2 class="objective-title mb-4">What You Will Master in the Certificate Course On Accounting</h2>
                    <ul>
                        <li><strong>Business Computer Applications (BCA):</strong> The accounting class begins with the basic concept of BCA and teaches you about hardware, software, number &amp; conditional formatting, and Database design. This basic accounting process creates a strong base for the future.</li>
                    </ul>
                    <ul class="mb-5">
                        <li><strong>Accounting Fundamentals:</strong> This module teaches you the core accounting concepts. The complete section targets everything from fundamentals to bookkeeping systems, Stock Valuation, and depreciation.<br /><br /></li>
                        <li><strong>Financial Statement Creation:</strong> Learn how to prepare key financial statements like the Income Statement, Balance Sheet, and Cash Flow Statement. Use this knowledge to share valuable insights about the company's financial health in the workplace.<br /><br /></li>
                        <li><strong>Tally Prime Software:</strong> Unlock the opportunity to learn the most powerful accounting software. Get practical exposure to tasks like managing TDS, Payroll processing, Inventory Management, and GST return.<br /><br /></li>
                        <li><strong>Business Communication Skills:</strong> Effective communication is a key to success in any profession. These modules boost your accounting expertise by preparing you for an interview and future job interactions.<br /><br /></li>
                        <li><strong>Direct Taxation System:</strong> This module helps you to learn about income tax, filing procedures, tax law, and more. The module is completely scenario-based for in-depth understanding and better learning exposure.<br /><br /></li>
                        <li><strong>Mastering GST:</strong> Deep dive into the world of GST from its basic concept to return. Even learn the GST using Tally Prime to manage GST effectively.<br /><br /></li>
                        <li><strong>Advanced Accounting Techniques:</strong> Improve your skill sets with this section by learning accounts reconciliation, journal entries, and more. This ensures you manage accurate financial records efficiently.</li>
                    </ul>

                        <div class="">
                                    <div class="affiliate-market-guide mb65">
                                       <div class="affiliate-market-accordion">
                                          <div id="accordion" class="panel-group">
                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-2-0">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-2-0" aria-expanded="true" aria-controls="collapse-2-0">
                                                         <span>01</span> Business Computer Applications
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>48 Hours</span>
                                                            <span> 11 Lectures</span>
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
                                                         <span>02</span> Business Accounting
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>36 Hours</span>
                                                            <span> 12 Lectures</span>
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
                                                         <span>03</span> TallyPrime
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>51 Hours</span>
                                                            <span> 17 Lectures</span>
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
                                                         <span>04</span> Business Communication
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>45 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>05</span> Direct Tax
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>39 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>06</span> GST
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>27 Hours</span>
                                                            <span> 8 Lectures</span>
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
                                                         <span>07</span> Advanced Accounts
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>30 Hours</span>
                                                            <span> 6 Lectures</span>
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
                                                         <span>08</span> Additional Accounting Package
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>9 Hours</span>
                                                            <span> 1 Lectures</span>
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
                                                         <span>09</span> Advanced MS Excel
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>18 Hours</span>
                                                            <span> 12 Lectures</span>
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
                                                         <span>10</span> SAP
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>80 Hours</span>
                                                            <span> 8 Lectures</span>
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
                                                         <span>11</span> Banking and Auditing
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>12 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>12</span> MCA (including XBRL and LLP)
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>23 Hours</span>
                                                            <span> 8 Lectures</span>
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
                                                         <span>13</span> Ind AS
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>12 Hours</span>
                                                            <span> 8 Lectures</span>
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
                                                         <span>14</span> ZOHO Books
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>8 Hours</span>
                                                            <span> 5 Lectures</span>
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


                    <div class="row">
                        <div class="col-md-12 mt10 mb20 text-center">
                           <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4 text-center">
                              <div class="icon">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <line x1="7" y1="17" x2="17" y2="7"></line>
                                 <polyline points="7 7 17 7 17 17"></polyline>
                                 </svg>
                              </div>
                              <span>Enroll now</span>
                           </a>
                        </div>
                    </div>
                </div>

                <div id="course-main" class="custom-container my-5">
                    <h1 class="main-title mb-4">Certified Industrial Accountant</h1>
                    <p class="intro-text mb-5">Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.</p>

                    <h2 class="objective-title mb-4">Course Objective</h2>
                    <ul>
                        <li>Learn techniques for Business Computer Applications that guide you on tools and software programs used in the workplace.</li>
                        <li>Shape your journey from beginners to high-paid professionals by learning account fundamentals, creating financial statements, and more.</li>
                        <li>Master yourself in Tally Prime by learning TDS, Payroll, and Inventory Management.</li>
                        <li>The course will equip you with business communication and interview skills.</li>
                        <li>Guide you through the direct taxation system in India, income tax, and tax laws.</li>
                        <li>Accounting Course helps you understand, GST, GST Return, and GST using Tally.</li>
                        <li>Get familiar with advanced accounting features, Accounts Reconciliation, and Journal Entries.</li>
                    </ul>
                    <h2>Prerequisites</h2>
                    <p>No prior knowledge of accounting is needed to enroll in an Accounting Course. Anyone can join accounting classes after completing 12th.</p>

                    <h2>Why Accounting Certification?</h2>
                    <p>Explore a rewarding career by joining an accounting Class, under expert guidance and industry-recognized certification.</p>

                    <ul>
                        <li>Stand Out: Beat the competitive job market with an advanced skill set in accounting.</li>
                        <li>Boost Your Salary: A better skill set keeps you one step ahead and allows you to earn more.</li>
                        <li>Master Your Craft: Gain expertise in specific accounting areas.</li>
                        <li>Advance Your Career: Allows you to grab the opportunity in leadership roles.</li>
                        <li>Future-Proof Your Skills: Stay updated with the latest trends in the industry.</li>
                    </ul>


                    <div class="affiliate-market-guide mb65">
                                       <div class="affiliate-market-accordion">
                                          <div id="accordion" class="panel-group">
                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-1-0">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-1-0" aria-expanded="true" aria-controls="collapse-1-0">
                                                         <span>01</span> Business Computer Applications
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>48 Hours</span>
                                                            <span> 10 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-1-0" class="collapse " aria-labelledby="heading-1-0" data-parent="#accordion">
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
                                                         <span>02</span> Business Accounting
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>36 Hours</span>
                                                            <span> 12 Lectures</span>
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
                                                         <span>03</span> TallyPrime
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>51 Hours</span>
                                                            <span> 15 Lectures</span>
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
                                                         <span>04</span> Business Communication
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>45 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>05</span> Direct Tax
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>39 Hours</span>
                                                            <span> 10 Lectures</span>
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
                                                         <span>06</span> GST
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>27 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>07</span> Advanced Accounts
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>30 Hours</span>
                                                            <span> 6 Lectures</span>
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


                        <h2 class="objective-title mb-4">4 Certifications</h2>
                        <p>After getting certified in an accounting course, several career opportunities await the aspiring candidates to join. To get the right skill set, invest in your future now. Join the Accounting Certification Program today!</p>

                        <div class="row">
                            <div class="col-md-3 mt10 mb20 text-center">
                                <img src="../../public/upload/2023-08-23/CIA-Plus-Certificate.webp" alt="">
                            </div>
                            <div class="col-md-3 mt10 mb20 text-center">
                                <img src="../../public/upload/2023-05-12/sap-certificate.png" alt="">
                            </div>
                            <div class="col-md-3 mt10 mb20 text-center">
                                <img src="../../public/upload/2024-05-24/ms-office-course-certification.webp" alt="">
                            </div>
                            <div class="col-md-3 mt10 mb20 text-center">
                                <img src="../../public/upload/2024-09-23/zoho-books-certification.webp" alt="">
                            </div>
                        </div>


                        <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4">
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                <polyline points="7 7 17 7 17 17"></polyline>
                                </svg>
                            </div>
                            <span>Enroll now</span>
                        </a>

                </div>

                <div id="course-express" class="custom-container my-5">
                    <h1 class="main-title mb-4">Certified Industrial Accountant - Express</h1>
                    <p class="intro-text mb-5">Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.</p>

                    <h2 class="objective-title mb-4">Course Objective</h2>

                    <ul>
                        <li>Learn techniques for Business Computer Applications that guide you on tools and software programs used in the workplace.</li>
                        <li>Shape your journey from beginners to high-paid professionals by learning account fundamentals, creating financial statements, and more.</li>
                        <li>Master yourself in Tally Prime by learning TDS, Payroll, and Inventory Management.</li>
                        <li>The course will equip you with business communication and interview skills.</li>
                        <li>Guide you through the direct taxation system in India, income tax, and tax laws.</li>
                        <li>Accounting Course helps you understand, GST, GST Return, and GST using Tally.</li>
                        <li>Get familiar with advanced accounting features, Accounts Reconciliation, and Journal Entries.</li>
                    </ul>

                    <h2>Prerequisites</h2>
                    <p>No prior knowledge of accounting is needed to enroll in an Accounting Course. Anyone can join accounting classes after completing 12th.</p>

                    <h2>Why Accounting Certification?</h2>
                    <p>Explore a rewarding career by joining an accounting Class, under expert guidance and industry-recognized certification.</p>
                    <ul>
                        <li>Stand Out: Beat the competitive job market with an advanced skill set in accounting.</li>
                        <li>Boost Your Salary: A better skill set keeps you one step ahead and allows you to earn more.</li>
                        <li>Master Your Craft: Gain expertise in specific accounting areas.</li>
                        <li>Advance Your Career: Allows you to grab the opportunity in leadership roles.</li>
                        <li>Future-Proof Your Skills: Stay updated with the latest trends in the industry.</li>
                    </ul>

                    <div class="affiliate-market-guide mb65">
                                       <div class="affiliate-market-accordion">
                                          <div id="accordion" class="panel-group">
                                                                                                                                             <div class="panel">
                                                   <div class="panel-title" id="heading-3-0">
                                                      <div class="ac-head">
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-0" aria-expanded="true" aria-controls="collapse-3-0">
                                                         <span>01</span> Business Computer Application
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>48 Hours</span>
                                                            <span> 10 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-0" class="collapse " aria-labelledby="heading-3-0" data-parent="#accordion">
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
                                                         <button class="btn btn-link module_title collapsed" data-toggle="collapse" data-target="#collapse-3-1" aria-expanded="true" aria-controls="collapse-3-1">
                                                         <span>02</span> Business Accounting
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>36 Hours</span>
                                                            <span> 12 Lectures</span>
                                                         </div>
                                                      </div>
                                                   </div>
                                                   <div id="collapse-3-1" class="collapse " aria-labelledby="heading-3-1" data-parent="#accordion">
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
                                                         <span>03</span> TallyPrime
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>51 Hours</span>
                                                            <span> 17 Lectures</span>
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
                                                         <span>04</span> Business Communication
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>45 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>05</span> TDS
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>10.5 Hours</span>
                                                            <span> 9 Lectures</span>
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
                                                         <span>06</span> GST
                                                         </button>
                                                         <div class="leanth-course">
                                                            <span>27 Hours</span>
                                                            <span> 8 Lectures</span>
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


                    <h2 class="objective-title mb-4">4 Certifications</h2>
                    <p>After getting certified in an accounting course, several career opportunities await the aspiring candidates to join. To get the right skill set, invest in your future now. Join the Accounting Certification Program today!</p>

                    <div class="row">
                        <div class="col-md-3 mt10 mb20 text-center">
                            <img src="../../public/upload/2023-08-23/CIA-Plus-Certificate.webp" alt="">
                        </div>
                        <div class="col-md-3 mt10 mb20 text-center">
                            <img src="../../public/upload/2023-05-12/sap-certificate.png" alt="">
                        </div>
                        <div class="col-md-3 mt10 mb20 text-center">
                            <img src="../../public/upload/2024-05-24/ms-office-course-certification.webp" alt="">
                        </div>
                        <div class="col-md-3 mt10 mb20 text-center">
                            <img src="../../public/upload/2024-09-23/zoho-books-certification.webp" alt="">
                        </div>
                    </div>


                <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="17" x2="17" y2="7"></line>
                        <polyline points="7 7 17 7 17 17"></polyline>
                        </svg>
                    </div>
                    <span>Enroll now</span>
                </a>


                </div>


                <div class="container my-5 custom-container">
                    
                </div>



            </div>
        </div>
    </div>
</div>



<div class="section-opportunity">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4">
                <h2 class="mb-4">Every Month You Delay, <span>You Lose an Opportunity!</span></h2>
                <h6>Next hiring cycle starts soon. Delaying decisions can lead to missed opportunities</h6>
                <a  data-fancybox data-src="#leadFormPopup" href="javascript:;" class="discover-btn-2 mt-4">
                    <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="17" x2="17" y2="7"></line>
                        <polyline points="7 7 17 7 17 17"></polyline>
                        </svg>
                    </div>
                    <span>Get Job-Ready Now</span>
                </a>
            </div>
            <div class="col-lg-7 mb-4">
                <img src="{{ url('assets/frontend/theme-v5/images/lose-img.svg') }}" alt="" class="img-fluid number-images">
            </div>
        </div>
    </div>
</div>



<div class="landing-footer bg-secondary">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center pt-4">
                <p>© Copyright 2025 by icajobguarantee</p>
            </div>
        </div>
    </div>
</div>



<!-- Hidden Fancybox Content -->
<div style="display: none;" id="leadFormPopup">
  <div class="ad_banner_form_wrapeer">
    <div class="register-form-area text-left">
      <p class="text-center mb-3">Speak to our Expert Counsellor</p>

      <form id="banner_lead_capture_form" class="lead_form" action="{{ url('capture-lead') }}" method="POST">
        <div class="form_process">
          <div class="lead_steps step1 active"> 
            @include('common.leadCaptureFormField')

            <div class="form-group disclaimer text-left">
              <p style="margin:0">
                <input type="checkbox" checked style="margin-left:0;width:auto;vertical-align:middle;height:auto;"> 
                I agree to receive updates on 
                <i class="fa fa-whatsapp" style="color:green;"></i> whatsapp.
              </p>
              <p>
                <input type="checkbox" checked style="margin-left:0;width:auto;vertical-align:middle;height:auto;"> 
                I agree to <a href="/privacy-policy" target="_blank">Privacy Policy</a> & overriding DNC/NDNC request for Call/SMS.
              </p>
            </div>
          </div>

          @include('common.leadCaptureFormOtpField')
        </div>

        <div class="form_success" style="display:none">
          <div class="form-success-content text-center">
            <span class="success-icon"><i class="fas fa-check"></i></span>
            <h4>Thank You! Your Application Submitted Successfully</h4>
          </div>
        </div>
      </form>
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
<script src="{{ url('assets/js/ad-script.js') }}"></script>
<script src="{{ url('assets/frontend/theme-v5/js/main.js') }}"></script>
</body>
</html>