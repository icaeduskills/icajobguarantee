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
    <link href="https://www.icajobguarantee.com/assets/css/fontawesome-all.css" rel="stylesheet">
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />
    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="{{ url('assets/frontend/recession-free-career/css/custom.css') }}" rel="stylesheet" />
    
</head>
<body>



<!-- Work By Soumen -->

      <nav class="navbar navbar-light bg-light fixed-top">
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
      </nav>


      <div class="main-hero d-flex align-items-center">
         <div class="banner-images">
            <div class="banner-right-bar">
               <img src="{{ url('assets/frontend/recession-free-career/images/banner-right.webp') }}" alt="" class="banner-obj-3">
            </div>
         </div>
         <div class="container">
            <div class="row align-items-center">
               <div class="col-lg-6">
                  <h2><span>Build a Career</span><br>That Survives Recessions</h2>
                  <p class="text-white mt-3">Get a recession-proof accounting career with real skills, paid internship & guaranteed placement</p>
                  <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="discover-btn mt-4">
                     <div class="icon">
                           <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                           <line x1="7" y1="17" x2="17" y2="7"></line>
                           <polyline points="7 7 17 7 17 17"></polyline>
                           </svg>
                     </div>
                     <span>Book Free Career Counseling</span>
                  </a>
               </div>
            </div>
         </div>
      </div> 

      <div class="reality-check-sm py-5">
         <div class="container-fluid">
            <h2 class="text-center mb-5">Want a Reality Check?</h2>
            <table style="height: 431px; margin-left: auto; margin-right: auto; width: 100%; border-radius: 50px;">
               <tbody>
                  <tr style="height: 31px;">
                     <td style="
                        width: 79.0469px; 
                        height: 31px; 
                        background: linear-gradient(139deg, rgba(0,55,255,1) 21%, rgba(204, 7, 248, 1) 65%);
                        border: 3px solid #fff; 
                        border-top-left-radius: 63px; 
                        text-align:center;
                     ">
                        <img src="{{ url('assets/frontend/recession-free-career/images/office-building.webp') }}" alt="" style="width: 46px;">
                        <h2 style="color: #fff; font-size: 24px; margin-top: 10px; text-transform: uppercase;"><strong>Office</strong></h2>
                     </td>

                     <td style="
                        width: 72.9531px; 
                        height: 31px; 
                        background: linear-gradient(139deg, rgba(0,55,255,1) 21%, rgba(204, 7, 248, 1) 65%);
                        border: 3px solid #fff; 
                        text-align: center;
                        border-top-right-radius: 72px;
                     ">
                        <img src="{{ url('assets/frontend/recession-free-career/images/school.webp') }}" alt="" style="width: 46px;">
                        <h2 style="color: #fff; font-size: 24px; margin-top: 10px; text-transform: uppercase;"><strong>College</strong></h2>
                     </td>
                  </tr>
                  <tr style="height: 7px;">
                     <td style="width: 50%; height: 7px; background-color: #1a4bcd; border: 3px solid #fff; text-align:center; color: #fff;">Computer<strong> usage is 90%</strong></td>
                     <td style="width: 50%; height: 7px; background-color: #1a4bcd; border: 3px solid #fff; text-align:center; color: #fff;">Computer <strong>Usage Not Even 10%</strong></td>
                  </tr>
                  <tr style="height: 15px;">
                     <td style="width: 50%; height: 15px; background-color: #1a4bcd; border: 3px solid #fff; text-align:center; color: #fff;">Business runs on <strong>ERP, Excel &amp; Govt. portals</strong></td>
                     <td style="width: 50%; height: 15px; background-color: #1a4bcd; border: 3px solid #fff; text-align:center; color: #fff;">Mostly theory based <strong>learning on paper</strong></td>
                  </tr>
                  <tr style="height: 19px;">
                     <td style="width: 50%; height: 19px; background-color: #1a4bcd; border: 3px solid #fff; text-align:center; color: #fff;">Currently <strong>AI is essential in all companies</strong></td>
                     <td style="width: 50%; height: 19px; background-color: #1a4bcd; border: 3px solid #fff; text-align:center; color: #fff;"><strong>No AI training</strong></td>
                  </tr>
               </tbody>
            </table>

            <h5 class="text-center mt-4">A degree gives credentials. But when companies demand digital proficiency + reliability, you need more than paper.</h5>

            <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="discover-btn-2 mt-5">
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


      


<section class="reality-check py-5">
  <div class="container">

    <h2 class="text-center title mb-5">Want a Reality Check?</h2>

    <div class="row text-center headings-row mb-4">
      <div class="col-6">
        <h3 class="sub-title">OFFICE</h3>
      </div>
      <div class="col-6">
        <h3 class="sub-title">COLLEGE</h3>
      </div>
    </div>

    <div class="row align-items-start">
      <div class="col-md-6">
        <div class="gradient-box mb-30">
            <div class="icon-wrap">
               <img src="{{ url('assets/frontend/recession-free-career/images/ofice-icon.svg') }}" alt="icon">
            </div>
            <div class="text-content">
               Computer <strong>usage is 90%</strong>
            </div>
         </div>
      </div>

      <!-- RIGHT SIDE - COLLEGE -->
      <div class="col-md-6">
        <div class="gradient-box mt-30">
            <div class="icon-wrap">
               <img src="{{ url('assets/frontend/recession-free-career/images/collage-icon.svg') }}" alt="icon">
            </div>
            <div class="text-content">
               Computer <strong>Usage Not Even 10%</strong>
            </div>
         </div>
      </div>

      <div class="col-md-6">
        <div class="gradient-box mb-30">
            <div class="icon-wrap">
               <img src="{{ url('assets/frontend/recession-free-career/images/ofice-icon.svg') }}" alt="icon">
            </div>
            <div class="text-content">
               Business runs on <strong>ERP, Excel & Govt. portals</strong>
            </div>
         </div>
      </div>

      <!-- RIGHT SIDE - COLLEGE -->
      <div class="col-md-6">
        <div class="gradient-box mt-30">
            <div class="icon-wrap">
               <img src="{{ url('assets/frontend/recession-free-career/images/collage-icon.svg') }}" alt="icon">
            </div>
            <div class="text-content">
               Mostly theory based <strong>learning on paper</strong>
            </div>
         </div>
      </div>

      <div class="col-md-6">
        <div class="gradient-box mb-30">
            <div class="icon-wrap">
               <img src="{{ url('assets/frontend/recession-free-career/images/ofice-icon.svg') }}" alt="icon">
            </div>

            <div class="text-content">
               Currently <strong>AI is essential in all companies</strong>
            </div>
         </div>
      </div>

      <!-- RIGHT SIDE - COLLEGE -->
      <div class="col-md-6">
        <div class="gradient-box mt-30">
            <div class="icon-wrap">
               <img src="{{ url('assets/frontend/recession-free-career/images/collage-icon.svg') }}" alt="icon">
            </div>
            <div class="text-content">
               <strong>No AI training</strong>
            </div>
         </div>
      </div>

      <div class="col-lg-12 text-center">
            <p class="bottom-text text-center mt-4">
               A degree gives credentials. But when companies demand digital proficiency + reliability, 
               you need more than paper.
            </p>
         <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="discover-btn-2 mt-5">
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
</section>






      <div class="section-courses pt-5">
         <div class="container">
            <div class="row">
               <div class="col-lg-12 text-center">
                  <h2 class="text-highlight mb-5"><strong>Our Solution for Recession Proof Career</strong></h2>
               </div>
            </div>
            <div class="row justified-content-center">
               <div class="col-sm-6 my-2">
                  <div class="card rounded-4 overflow-hidden mb-3 border">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/certified-industrial--accountant-plus.webp" class="card-img-top" alt="">
                     <div class="card-body bg-light">
                        <h5 class="card-title mb-2 fs-6 fw-semibold">Certified Industrial Accountant - Plus</h5>
                        <div class="d-flex justify-content-between small mb-3">
                           <span><i class="fas fa-clock"></i> 12 Months</span>
                           <span><i class="fas fa-book"></i> 7 Modules</span>
                        </div>
                        <div class="row">
                           <div class="col-lg-6 pr-0 my-2">
                              <a onclick="showCourse('plus')" class="btn btn-landing btn-block">View More</a>
                           </div>
                           <div class="col-lg-6 pr-0 my-2">
                              <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="btn btn-landing btn-block">Download brochure</a>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="col-sm-6 my-2">
                  <div class="card rounded-4 overflow-hidden mb-3 border">
                     <img src="https://www.icajobguarantee.com/public/upload/2024-02-05/certified-industrial-accountant.webp" class="card-img-top" alt="">
                     <div class="card-body bg-light">
                     <h5 class="card-title mb-2 fs-6 fw-semibold">Certified Industrial Accountant</h5>
                     <div class="d-flex justify-content-between small mb-3">
                           <span><i class="fas fa-clock"></i> 12 Months</span>
                           <span><i class="fas fa-book"></i> 7 Modules</span>
                     </div>

                     <div class="row">
                           <div class="col-lg-6 pr-0 my-2">
                              <a onclick="showCourse('main')" class="btn btn-landing btn-block">View More</a>
                           </div>
                           <div class="col-lg-6 pr-0 my-2">
                              <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="btn btn-landing btn-block">Download brochuree</a>
                           </div>
                     </div>
                  </div>
               </div>
            </div>


            <!-- ================== COURSE DETAILS ================= -->

            <div id="course-plus" class="course-box">
                  <h2>Certified Industrial Accountant - Plus</h2>
                  <p>Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.</p>

                  <h3>Course Objective</h3>
                  <ul>
                     <li>Learn techniques for Business Computer Applications that guide you on tools and software programs used in the workplace.</li>
                     <li>Shape your journey from beginners to high-paid professionals by learning account fundamentals, creating financial statements, and more.</li>
                     <li>Master yourself in Tally Prime by learning TDS, Payroll, and Inventory Management.</li>
                     <li>The course will equip you with business communication and interview skills.</li>
                     <li>Guide you through the direct taxation system in India, income tax, and tax laws.</li>
                     <li>Accounting Course helps you understand, GST, GST Return, and GST using Tally.</li>
                     <li>Get familiar with advanced accounting features, Accounts Reconciliation, and Journal Entries.</li>
                  </ul>

                  <h3>Prerequisites</h3>
                  <p>No prior knowledge of accounting is needed to enroll in an Accounting Course. Anyone can join accounting classes after completing 12th.</p>

                  <h3>Why Accounting Certification?</h3>
                  <p>Explore a rewarding career by joining an accounting Class, under expert guidance and industry-recognized certification.</p>
                  <ul>
                     <li>Stand Out: Beat the competitive job market with an advanced skill set in accounting.</li>
                     <li>Boost Your Salary: A better skill set keeps you one step ahead and allows you to earn more.</li>
                     <li>Master Your Craft: Gain expertise in specific accounting areas.</li>
                     <li>Advance Your Career: Allows you to grab the opportunity in leadership roles.</li>
                     <li>Future-Proof Your Skills: Stay updated with the latest trends in the industry.</li>
                  </ul>

                  <h3>Who Should Enroll in the Accounting Course?</h3>
                  <p>The accounting course perfectly fits those, who are passionate about learning accounts and moving a career ahead in the accounting industry:</p>

                  <ul>
                     <li>One who is interested in learning accounts or managing their business accounts.</li>
                     <li>People who have already completed B.COM, or M.COM or have basic accounting knowledge.</li>
                     <li>Open an opportunity for CAs, CSs, and Tax practitioners to join accounting classes for advanced learning.<br><br></li>
                  </ul>

                  <h3 class="mb-3">What You Will Master in the Certificate Course On Accounting</h3>

                  <ul>
                     <li><strong>Business Computer Applications (BCA):</strong>The accounting class begins with the basic concept of BCA and teaches you about hardware, software, number & conditional formatting, and Database design. This basic accounting process creates a strong base for the future.</li>

                     <li><strong>Accounting Fundamentals:</strong>This module teaches you the core accounting concepts. The complete section targets everything from fundamentals to bookkeeping systems, Stock Valuation, and depreciation.</li>
                     <li><strong>Financial Statement Creation:</strong> Learn how to prepare key financial statements like the Income Statement, Balance Sheet, and Cash Flow Statement. Use this knowledge to share valuable insights about the company's financial health in the workplace.</li>

                     <li><strong>Tally Prime Software:</strong> Unlock the opportunity to learn the most powerful accounting software. Get practical exposure to tasks like managing TDS, Payroll processing, Inventory Management, and GST return.</li>

                     <li><strong>Business Communication Skills:</strong> Effective communication is a key to success in any profession. These modules boost your accounting expertise by preparing you for an interview and future job interactions.</li>

                     <li><strong>Direct Taxation System:</strong> This module helps you to learn about income tax, filing procedures, tax law, and more. The module is completely scenario-based for in-depth understanding and better learning exposure.</li>

                     <li><strong>Mastering GST:</strong> Deep dive into the world of GST from its basic concept to return. Even learn the GST using Tally Prime to manage GST effectively.</li>

                     <li><strong>Advanced Accounting Techniques:</strong> Improve your skill sets with this section by learning accounts reconciliation, journal entries, and more. This ensures you manage accurate financial records efficiently.</li>
                  </ul>

                  <div class="curriculum-box shadow-sm p-2">
                     <div id="accordion">
                        <!-- 01 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c1">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">01</div>
                                    <div class="module-title">Business Computer Applications</div>
                                 </div>

                                 <div class="module-right">
                                    <span>48 HOURS</span>
                                    <span>11 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>

                           <div id="c1" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Hardware & Software</li>
                                    <li><strong>Lecture 2 :</strong> Working with Windows 10</li>
                                    <li><strong>Lecture 3 :</strong> File & Folder Management</li>
                                    <li><strong>Lecture 4 :</strong> Introduction to MS Word 2016</li>
                                    <li><strong>Lecture 5 :</strong> Page Set up</li>
                                    <li><strong>Lecture 6 :</strong> Formatting Documents</li>
                                    <li><strong>Lecture 7 :</strong> Tables</li>
                                    <li><strong>Lecture 8 :</strong> Header & Footer</li>
                                    <li><strong>Lecture 9 :</strong> Number & Conditional Formatting</li>
                                    <li><strong>Lecture 10 :</strong> Database design</li>
                                    <li><strong>Lecture 11 :</strong> Google Drive</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>

                                 <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>

                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>Organizing data, structuring, and reporting</li>
                                    <li>MIS using spreadsheets</li>
                                    <li>Writing e-mails and drafting various documents</li>
                                    <li>Management Presentation</li>
                                    <li>Digitizing of stand</li>
                                 </ul>

                              </div>
                           </div>
                        </div>

                        <!-- 02 -->
                        <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c2">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">02</div>
                                 <div class="module-title">Business Accounting</div>
                              </div>
                              <div class="module-right">
                                 <span>36 HOURS</span>
                                 <span>12 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>

                        <div id="c2" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Introduction</li>
                                    <li><strong>Lecture 2 :</strong> Accounting Concepts</li>
                                    <li><strong>Lecture 3 :</strong> Capital & Revenue Transactions</li>
                                    <li><strong>Lecture 4 :</strong> Accounts Documents</li>
                                    <li><strong>Lecture 5 :</strong> Journal Entries</li>
                                    <li><strong>Lecture 6 :</strong> Depreciation</li>
                                    <li><strong>Lecture 7 :</strong> Stock Valuation</li>
                                    <li><strong>Lecture 8 :</strong> Year-end Adjustments</li>
                                    <li><strong>Lecture 9 :</strong> Final Accounts</li>
                                    <li><strong>Lecture 10 :</strong> Rectification of Errors</li>
                                    <li><strong>Lecture 11 :</strong> BRS</li>
                                    <li><strong>Lecture 12 :</strong> Projects on the preparation of Books of Accounts Online Journal Entry Test - JET</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>

                                 <p>Explore the world of the professional accountant and take your first step towards the career in Accounting.This module is developed in conjunction with leading academics and industry veterans, to guarantee superior content without exception.</p>

                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>Preparation of Financial Statements.</li>
                                    <li>Recording of day-to-day accounting transactions.</li>
                                    <li>Clarity on accounting fundamentals.</li>
                                    <li>Banking and vendor/customer ledger reconciliation</li>
                                 </ul>
                           </div>
                        </div>
                        </div>

                        <!-- 03 -->
                        <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c3">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">03</div>
                                 <div class="module-title">TallyPrime</div>
                              </div>
                              <div class="module-right">
                                 <span>51 HOURS</span>
                                 <span>17 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>

                        <div id="c3" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Company creation</li>
                                    <li><strong>Lecture 2 :</strong> Cost Centre & Cost Category</li>
                                    <li><strong>Lecture 3 :</strong> Accounting</li>
                                    <li><strong>Lecture 4 :</strong> Inventory</li>
                                    <li><strong>Lecture 5 :</strong> Bill of Materials (BOM)</li>
                                    <li><strong>Lecture 6 :</strong> Purchase & Sales Cycle</li>
                                    <li><strong>Lecture 7 :</strong> Basic concepts of GST</li>
                                    <li><strong>Lecture 8 :</strong> GST using Tally</li>
                                    <li><strong>Lecture 9 :</strong> Generation of Returns</li>
                                    <li><strong>Lecture 10 :</strong> TDS</li>
                                    <li><strong>Lecture 11 :</strong> PF</li>
                                    <li><strong>Lecture 12 :</strong> Backup and Restore</li>
                                    <li><strong>Lecture 13 :</strong> Backup and Restore</li>
                                    <li><strong>Lecture 14 :</strong> ESI</li>
                                    <li><strong>Lecture 15 :</strong> Payroll</li>
                                    <li><strong>Lecture 16 :</strong> Security</li>
                                    <li><strong>Lecture 17 :</strong> Reports</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>

                                 <p>Tally Prime is widely used end to end complete accounting platform.</p>

                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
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

                        <!-- 04 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c4">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">04</div>
                                    <div class="module-title">Business Communication</div>
                                 </div>
                                 <div class="module-right">
                                    <span>45 HOURS</span>
                                    <span>9 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c4" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Assertive Communication</li>
                                    <li><strong>Lecture 2 :</strong> Non-verbal Communication</li>
                                    <li><strong>Lecture 3 :</strong> Presentation Skills</li>
                                    <li><strong>Lecture 4 :</strong> Interview Skills</li>
                                    <li><strong>Lecture 5 :</strong> Sell Your Skills</li>
                                    <li><strong>Lecture 6 :</strong> (Cover Letter, Resume Designing)</li>
                                    <li><strong>Lecture 7 :</strong> People Skills (Workplace Behavior)</li>
                                    <li><strong>Lecture 8 :</strong> E-mail Étiquette</li>
                                    <li><strong>Lecture 9 :</strong> Goal Setting and Time Management</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>It is said “If there is one skill that you need to build if you want to become a leader – It is Communication”</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>Communication and behavioral skills</li>
                                    <li>Time Management</li>
                                    <li>Presentation and Public Speaking</li>
                                    <li>Workplace and e-mail etiquette</li>
                                 </ul>


                              </div>
                           </div>
                        </div>

                        <!-- 05 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c5">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">05</div>
                                    <div class="module-title">Direct Tax</div>
                                 </div>
                                 <div class="module-right">
                                    <span>45 HOURS</span>
                                    <span>9 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c5" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Goal Setting and Time Management, Basic concepts of Income Tax</li>
                                    <li><strong>Lecture 2 :</strong> Income from Salaries</li>
                                    <li><strong>Lecture 3 :</strong> Income from House Property</li>
                                    <li><strong>Lecture 4 :</strong> Profits and Gains of Business or Profession</li>
                                    <li><strong>Lecture 5 :</strong> Income from Capital Gains &amp; Other Sources</li>
                                    <li><strong>Lecture 6 :</strong> Deductions under Chapter VI-A</li>
                                    <li><strong>Lecture 7 :</strong> Computation of Taxable Income</li>
                                    <li><strong>Lecture 8 :</strong> Application for PAN | E-filing of Income Tax Return | TDS – concepts &amp; provisions</li>
                                    <li><strong>Lecture 9 :</strong> E-TDS</li>
                                    <li><strong>Lecture 10 :</strong> Project on TDS</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>The module helps in understanding the Income Tax law being practice in India.</p>
                                 <p>Scenario-based learning with hands-on practical lessons making the subject simple to understand.</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>An Overview of the direct taxation system of India</li>
                                    <li>Computation of income tax</li>
                                    <li>Efficiency in tax planning</li>
                                    <li>Awareness on the compliance of tax laws</li>
                                    <li>Filing of income tax and TDS returns</li>
                                 </ul>

                              </div>
                           </div>
                        </div>

                        <!-- 06 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c6">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">06</div>
                                    <div class="module-title">GST</div>
                                 </div>
                                 <div class="module-right">
                                    <span>45 HOURS</span>
                                    <span>9 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c6" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Basic concepts of GST</li>
                                    <li><strong>Lecture 2 :</strong> Levy &amp; Collection of Tax</li>
                                    <li><strong>Lecture 3 :</strong> Valuation</li>
                                    <li><strong>Lecture 4 :</strong> Payment of Tax</li>
                                    <li><strong>Lecture 5 :</strong> Returns</li>
                                    <li><strong>Lecture 6 :</strong> GST using Tally</li>
                                    <li><strong>Lecture 7 :</strong> Practice on GSTN</li>
                                    <li><strong>Lecture 8 :</strong> Project on GST</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>ICA takes pride in incorporating GST in the curriculum along with the nation. With a readiness of more than a year before GST launch, the course has completed live simulated platform made available for practice of students from Registration to Return Filing. Courseware embraces all aspects of regular Accounting Transactions, Documentation and maintaining seamless records in Tally or any other Accounting software.</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 
                                 <ul class="course-point">
                                    <li>Detailed overview of the indirect taxation system of India</li>
                                    <li>Input Tax Credit utilization</li>
                                    <li>GST registration and compliance</li>
                                    <li>Filing of various GST returns</li>
                                    <li>E-way bills and e-invoicing</li>
                                 </ul>

                              </div>
                           </div>
                        </div>


                        <!-- 07 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c7">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">07</div>
                                    <div class="module-title">Advanced Accounts</div>
                                 </div>
                                 <div class="module-right">
                                    <span>30 HOURS</span>
                                    <span>6 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c7" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Accounts Reconciliation</li>
                                    <li><strong>Lecture 2 :</strong> Advanced Journal Entries</li>
                                    <li><strong>Lecture 3 :</strong> Accounting for Digital Transactions (Credit Card, Debit Card, Paytm etc.)</li>
                                    <li><strong>Lecture 4 :</strong> Company Final Accounts</li>
                                    <li><strong>Lecture 5 :</strong> Online Finalisation of Accounts</li>
                                    <li><strong>Lecture 6 :</strong> Analysis of Financial Statements</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>This module is beyond the recording of day-to-day accounting transactions. It helps in the overall professional growth of aspiring working professionals to be an Accounts Manager.</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>

                                 <ul class="course-point">
                                    <li>Finalization of Accounts</li>
                                    <li>Book close adjustments</li>
                                    <li>Provisioning</li>
                                    <li>Cash Flow Management</li>
                                 </ul>

                              </div>
                           </div>
                        </div>


                        <!-- 08 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c8">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">08</div>
                                    <div class="module-title">Additional Accounting Package</div>
                                 </div>
                                 <div class="module-right">
                                    <span>30 HOURS</span>
                                    <span>6 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c8" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Busy / QuickBooks</li>
                                 </ul>

                              </div>
                           </div>
                        </div>

                        <!-- 09 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c9">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">08</div>
                                    <div class="module-title">Advanced MS Excel</div>
                                 </div>
                                 <div class="module-right">
                                    <span>18 HOURS</span>
                                    <span>12 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c9" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Advance Number Formatting</li>
                                    <li><strong>Lecture 2 :</strong> Advance Conditional Formatting</li>
                                    <li><strong>Lecture 3 :</strong> Match &amp; Index</li>
                                    <li><strong>Lecture 4 :</strong> Financial Functions</li>
                                    <li><strong>Lecture 5 :</strong> Array Formulas</li>
                                    <li><strong>Lecture 6 :</strong> PowerPivot</li>
                                    <li><strong>Lecture 7 :</strong> Power View</li>
                                    <li><strong>Lecture 8 :</strong> Power Map</li>
                                    <li><strong>Lecture 9 :</strong> Power Query</li>
                                    <li><strong>Lecture 10 :</strong> Dashboard</li>
                                    <li><strong>Lecture 11 :</strong> Macro</li>
                                    <li><strong>Lecture 12 :</strong> Google Drive</li>
                                 </ul>
                              </div>
                           </div>
                        </div>


                        <!-- 10 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c10">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">10</div>
                                    <div class="module-title">SAP</div>
                                 </div>
                                 <div class="module-right">
                                    <span>18 HOURS</span>
                                    <span>12 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c10" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> SAP ERP Overview Navigation</li>
                                    <li><strong>Lecture 2 :</strong> Procure to Pay Process</li>
                                    <li><strong>Lecture 3 :</strong> Order to Cash Process</li>
                                    <li><strong>Lecture 4 :</strong> General Ledger Accounting</li>
                                    <li><strong>Lecture 5 :</strong> Accounts Payable Business Process</li>
                                    <li><strong>Lecture 6 :</strong> Accounts Receivable Business Process</li>
                                    <li><strong>Lecture 7 :</strong> Bank Related Accounting Business Process</li>
                                    <li><strong>Lecture 8 :</strong> Financial Statement Creation Business Process</li>
                                 </ul>
                              </div>
                           </div>
                        </div>

                        <!-- 11 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c11">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">11</div>
                                    <div class="module-title">Banking and Auditing</div>
                                 </div>
                                 <div class="module-right">
                                    <span>18 HOURS</span>
                                    <span>12 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c11" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Introduction to Banking</li>
                                    <li><strong>Lecture 2 :</strong> Deposits</li>
                                    <li><strong>Lecture 3 :</strong> Loans &amp; Advances</li>
                                    <li><strong>Lecture 4 :</strong> Payment Mechanism</li>
                                    <li><strong>Lecture 5 :</strong> Banking Instruments</li>
                                    <li><strong>Lecture 6 :</strong> Introduction to Auditing</li>
                                    <li><strong>Lecture 7 :</strong> Conducting an Audit</li>
                                    <li><strong>Lecture 8 :</strong> Audit Report</li>
                                    <li><strong>Lecture 9 :</strong> Audit Project</li>
                                 </ul>
                              </div>
                           </div>
                        </div>


                        <!-- 12 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c12">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">12</div>
                                    <div class="module-title">MCA (including XBRL and LLP)</div>
                                 </div>
                                 <div class="module-right">
                                    <span>23 HOURS</span>
                                    <span>8 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c12" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Formation of a Company</li>
                                    <li><strong>Lecture 2 :</strong> Loans &amp; Advances</li>
                                    <li><strong>Lecture 3 :</strong> Accounts &amp; Audit</li>
                                    <li><strong>Lecture 4 :</strong> Meetings, Minutes &amp; Resolution</li>
                                    <li><strong>Lecture 5 :</strong> MCA 21</li>
                                    <li><strong>Lecture 6 :</strong> E-Filing</li>
                                    <li><strong>Lecture 7 :</strong> XBRL</li>
                                    <li><strong>Lecture 8 :</strong> LLP</li>
                                 </ul>
                              </div>
                           </div>
                        </div>


                        <!-- 13 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c13">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">13</div>
                                    <div class="module-title">Ind AS</div>
                                 </div>
                                 <div class="module-right">
                                    <span>12 HOURS</span>
                                    <span>8 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c13" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Introduction</li>
                                    <li><strong>Lecture 2 :</strong> Presentation of Financial Statements</li>
                                    <li><strong>Lecture 3 :</strong> Inventories</li>
                                    <li><strong>Lecture 4 :</strong> Statement of Cash Flows</li>
                                    <li><strong>Lecture 5 :</strong> Property, Plant and Equipment</li>
                                    <li><strong>Lecture 6 :</strong> Revenue Impairment of Assets</li>
                                    <li><strong>Lecture 7 :</strong> Intangible Assets</li>
                                    <li><strong>Lecture 8 :</strong> Ind AS based Schedule III</li>
                                 </ul>
                              </div>
                           </div>
                        </div>

                        <!-- 14 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c14">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">14</div>
                                    <div class="module-title">ZOHO Books</div>
                                 </div>
                                 <div class="module-right">
                                    <span>12 HOURS</span>
                                    <span>8 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c14" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Introduction to ZOHO Books</li>
                                    <li><strong>Lecture 2 :</strong> Company Settings in ZOHO</li>
                                    <li><strong>Lecture 3 :</strong> Voucher Entry in ZOHO</li>
                                    <li><strong>Lecture 4 :</strong> Purchase & Sale Invoice in ZOHO</li>
                                    <li><strong>Lecture 5 :</strong> GST In ZOHO</li>
                                 </ul>
                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>ZOHO is a software suite designed for business. Among these we are training our students in ZOHO Books. ZOHO Books is a financial platform for a growing business.</p>
                              </div>
                           </div>
                        </div>

                        <!-- ADD SAME PATTERN FOR 05 - 14 -->
                        <!-- If you want I can generate full 14 items for you instantly -->

                     </div>
                  </div>






            </div>

            <div id="course-main" class="course-box">
                  <h3>Certified Industrial Accountant</h3>
                  <p>Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.</p>
                  <h3>Course Objective</h3>
                  
                  <ul>
                     <li>Learn techniques for Business Computer Applications that guide you on tools and software programs used in the workplace.</li>
                     <li>Shape your journey from beginners to high-paid professionals by learning account fundamentals, creating financial statements, and more.</li>
                     <li>Master yourself in Tally Prime by learning TDS, Payroll, and Inventory Management.</li>
                     <li>The course will equip you with business communication and interview skills.</li>
                     <li>Guide you through the direct taxation system in India, income tax, and tax laws.</li>
                     <li>Accounting Course helps you understand, GST, GST Return, and GST using Tally.</li>
                     <li>Get familiar with advanced accounting features, Accounts Reconciliation, and Journal Entries.</li>
                  </ul>

                  <h3>Prerequisites</h3>
                  <p>No prior knowledge of accounting is needed to enroll in an Accounting Course. Anyone can join accounting classes after completing 12th.</p>

                  <h3>Why Accounting Certification?</h3>
                  <p>Explore a rewarding career by joining an accounting Class, under expert guidance and industry-recognized certification.</p>
                  <ul>
                     <li>Stand Out: Beat the competitive job market with an advanced skill set in accounting.</li>
                     <li>Boost Your Salary: A better skill set keeps you one step ahead and allows you to earn more.</li>
                     <li>Master Your Craft: Gain expertise in specific accounting areas.</li>
                     <li>Advance Your Career: Allows you to grab the opportunity in leadership roles.</li>
                     <li>Future-Proof Your Skills: Stay updated with the latest trends in the industry.</li>
                  </ul>

                  <div id="accordion">
                        <!-- 01 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c1">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">01</div>
                                    <div class="module-title">Business Computer Applications</div>
                                 </div>

                                 <div class="module-right">
                                    <span>48 HOURS</span>
                                    <span>10 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>

                           <div id="c1" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li>Lecture 1: Hardware & Software</li>
                                    <li>Lecture 2: Working with Windows 10</li>
                                    <li>Lecture 3: File & Folder Management</li>
                                    <li>Lecture 4: Introduction to MS Word 2016</li>
                                    <li>Lecture 5: Page Set up, Drafting & Formatting Documents</li>
                                    <li>Lecture 6: Tables</li>
                                    <li>Lecture 7: Header & Footer</li>
                                    <li>Lecture 8: Number & Conditional Formatting</li>
                                    <li>Lecture 9: Database design</li>
                                    <li>Lecture 10: Google Drive</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>

                                 <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>

                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <p>Organizing data, structuring, and reporting,MIS using spreadsheets,Writing e-mails and drafting various documents,Management Presentation,Digitizing of standard office environments (G-Suite)</p>

                              </div>
                           </div>
                        </div>

                        <!-- 02 -->
                        <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c2">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">02</div>
                                 <div class="module-title">Business Accounting</div>
                              </div>
                              <div class="module-right">
                                 <span>36 HOURS</span>
                                 <span>12 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>

                        <div id="c2" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Introduction</li>
                                    <li><strong>Lecture 2 :</strong> Accounting Concepts</li>
                                    <li><strong>Lecture 3 :</strong> Capital & Revenue Transactions</li>
                                    <li><strong>Lecture 4 :</strong> Accounts Documents</li>
                                    <li><strong>Lecture 5 :</strong> Journal Entries</li>
                                    <li><strong>Lecture 6 :</strong> Depreciation</li>
                                    <li><strong>Lecture 7 :</strong> Stock Valuation</li>
                                    <li><strong>Lecture 8 :</strong> Year-end Adjustments</li>
                                    <li><strong>Lecture 9 :</strong> Final Accounts</li>
                                    <li><strong>Lecture 10 :</strong> Rectification of Errors</li>
                                    <li><strong>Lecture 11 :</strong> BRS</li>
                                    <li><strong>Lecture 12 :</strong> Projects on the preparation of Books of Accounts Online Journal Entry Test - JET</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>

                                 <p>Explore the world of the professional accountant and take your first step towards the career in Accounting.This module is developed in conjunction with leading academics and industry veterans, to guarantee superior content without exception.</p>

                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>Preparation of Financial Statements.</li>
                                    <li>Recording of day-to-day accounting transactions.</li>
                                    <li>Clarity on accounting fundamentals.</li>
                                    <li>Banking and vendor/customer ledger reconciliation</li>
                                 </ul>
                           </div>
                        </div>
                        </div>

                        <!-- 03 -->
                        <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c3">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">03</div>
                                 <div class="module-title">TallyPrime</div>
                              </div>
                              <div class="module-right">
                                 <span>51 HOURS</span>
                                 <span>17 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>

                        <div id="c3" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Company creation</li>
                                    <li><strong>Lecture 2 :</strong> Cost Centre & Cost Category</li>
                                    <li><strong>Lecture 3 :</strong> Accounting</li>
                                    <li><strong>Lecture 4 :</strong> Inventory</li>
                                    <li><strong>Lecture 5 :</strong> Bill of Materials (BOM)</li>
                                    <li><strong>Lecture 6 :</strong> Purchase & Sales Cycle</li>
                                    <li><strong>Lecture 7 :</strong> Basic concepts of GST</li>
                                    <li><strong>Lecture 8 :</strong> GST using Tally</li>
                                    <li><strong>Lecture 9 :</strong> Generation of Returns</li>
                                    <li><strong>Lecture 10 :</strong> TDS</li>
                                    <li><strong>Lecture 11 :</strong> PF</li>
                                    <li><strong>Lecture 12 :</strong> Backup and Restore</li>
                                    <li><strong>Lecture 13 :</strong> Backup and Restore</li>
                                    <li><strong>Lecture 14 :</strong> ESI</li>
                                    <li><strong>Lecture 15 :</strong> Payroll</li>
                                    <li><strong>Lecture 16 :</strong> Security</li>
                                    <li><strong>Lecture 17 :</strong> Reports</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>

                                 <p>Tally Prime is widely used end to end complete accounting platform.</p>

                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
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

                        <!-- 04 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c4">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">04</div>
                                    <div class="module-title">Business Communication</div>
                                 </div>
                                 <div class="module-right">
                                    <span>45 HOURS</span>
                                    <span>9 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c4" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Assertive Communication</li>
                                    <li><strong>Lecture 2 :</strong> Non-verbal Communication</li>
                                    <li><strong>Lecture 3 :</strong> Presentation Skills</li>
                                    <li><strong>Lecture 4 :</strong> Interview Skills</li>
                                    <li><strong>Lecture 5 :</strong> Sell Your Skills</li>
                                    <li><strong>Lecture 6 :</strong> (Cover Letter, Resume Designing)</li>
                                    <li><strong>Lecture 7 :</strong> People Skills (Workplace Behavior)</li>
                                    <li><strong>Lecture 8 :</strong> E-mail Étiquette</li>
                                    <li><strong>Lecture 9 :</strong> Goal Setting and Time Management</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>It is said “If there is one skill that you need to build if you want to become a leader – It is Communication”</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>Communication and behavioral skills</li>
                                    <li>Time Management</li>
                                    <li>Presentation and Public Speaking</li>
                                    <li>Workplace and e-mail etiquette</li>
                                 </ul>


                              </div>
                           </div>
                        </div>

                        <!-- 05 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c5">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">05</div>
                                    <div class="module-title">Direct Tax</div>
                                 </div>
                                 <div class="module-right">
                                    <span>45 HOURS</span>
                                    <span>9 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c5" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Goal Setting and Time Management, Basic concepts of Income Tax</li>
                                    <li><strong>Lecture 2 :</strong> Income from Salaries</li>
                                    <li><strong>Lecture 3 :</strong> Income from House Property</li>
                                    <li><strong>Lecture 4 :</strong> Profits and Gains of Business or Profession</li>
                                    <li><strong>Lecture 5 :</strong> Income from Capital Gains &amp; Other Sources</li>
                                    <li><strong>Lecture 6 :</strong> Deductions under Chapter VI-A</li>
                                    <li><strong>Lecture 7 :</strong> Computation of Taxable Income</li>
                                    <li><strong>Lecture 8 :</strong> Application for PAN | E-filing of Income Tax Return | TDS – concepts &amp; provisions</li>
                                    <li><strong>Lecture 9 :</strong> E-TDS</li>
                                    <li><strong>Lecture 10 :</strong> Project on TDS</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>The module helps in understanding the Income Tax law being practice in India.</p>
                                 <p>Scenario-based learning with hands-on practical lessons making the subject simple to understand.</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 <ul class="course-point">
                                    <li>An Overview of the direct taxation system of India</li>
                                    <li>Computation of income tax</li>
                                    <li>Efficiency in tax planning</li>
                                    <li>Awareness on the compliance of tax laws</li>
                                    <li>Filing of income tax and TDS returns</li>
                                 </ul>

                              </div>
                           </div>
                        </div>

                        <!-- 06 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c6">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">06</div>
                                    <div class="module-title">GST</div>
                                 </div>
                                 <div class="module-right">
                                    <span>45 HOURS</span>
                                    <span>9 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c6" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Basic concepts of GST</li>
                                    <li><strong>Lecture 2 :</strong> Levy &amp; Collection of Tax</li>
                                    <li><strong>Lecture 3 :</strong> Valuation</li>
                                    <li><strong>Lecture 4 :</strong> Payment of Tax</li>
                                    <li><strong>Lecture 5 :</strong> Returns</li>
                                    <li><strong>Lecture 6 :</strong> GST using Tally</li>
                                    <li><strong>Lecture 7 :</strong> Practice on GSTN</li>
                                    <li><strong>Lecture 8 :</strong> Project on GST</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>ICA takes pride in incorporating GST in the curriculum along with the nation. With a readiness of more than a year before GST launch, the course has completed live simulated platform made available for practice of students from Registration to Return Filing. Courseware embraces all aspects of regular Accounting Transactions, Documentation and maintaining seamless records in Tally or any other Accounting software.</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>
                                 
                                 <ul class="course-point">
                                    <li>Detailed overview of the indirect taxation system of India</li>
                                    <li>Input Tax Credit utilization</li>
                                    <li>GST registration and compliance</li>
                                    <li>Filing of various GST returns</li>
                                    <li>E-way bills and e-invoicing</li>
                                 </ul>

                              </div>
                           </div>
                        </div>


                        <!-- 07 -->
                        <div class="card">
                           <div class="card-header p-0">
                              <a class="btn btn-link collapsed" data-toggle="collapse" href="#c7">
                                 <div class="module-row">
                                 <div class="module-left">
                                    <div class="module-number">07</div>
                                    <div class="module-title">Advanced Accounts</div>
                                 </div>
                                 <div class="module-right">
                                    <span>30 HOURS</span>
                                    <span>6 LECTURES</span>
                                    <i class="fas fa-chevron-down module-arrow"></i>
                                 </div>
                                 </div>
                              </a>
                           </div>
                           <div id="c7" class="collapse" data-parent="#accordion">
                              <div class="accordion-body">
                                 
                                 <ul class="course-point mb-4">
                                    <li><strong>Lecture 1 :</strong> Accounts Reconciliation</li>
                                    <li><strong>Lecture 2 :</strong> Advanced Journal Entries</li>
                                    <li><strong>Lecture 3 :</strong> Accounting for Digital Transactions (Credit Card, Debit Card, Paytm etc.)</li>
                                    <li><strong>Lecture 4 :</strong> Company Final Accounts</li>
                                    <li><strong>Lecture 5 :</strong> Online Finalisation of Accounts</li>
                                    <li><strong>Lecture 6 :</strong> Analysis of Financial Statements</li>
                                 </ul>

                                 <h3 class="benefit-box">Module Benefit</h3>
                                 <p>This module is beyond the recording of day-to-day accounting transactions. It helps in the overall professional growth of aspiring working professionals to be an Accounts Manager.</p>
                                 <h4 class="mb-4">Learning Outcomes:</h4>

                                 <ul class="course-point">
                                    <li>Finalization of Accounts</li>
                                    <li>Book close adjustments</li>
                                    <li>Provisioning</li>
                                    <li>Cash Flow Management</li>
                                 </ul>

                              </div>
                           </div>
                        </div>

                        <!-- ADD SAME PATTERN FOR 05 - 14 -->
                        <!-- If you want I can generate full 14 items for you instantly -->

                     </div>


            </div>

            <div id="course-express" class="course-box">
                  <h3>Certified Industrial Accountant - Express</h3>
                  <p>Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals. These Certified Industrial Accountant (CIA) courses covers most of the topics with practical training modules on Accounts, GST, Income Tax, TallyPrime, SAP FICO, Ms Office with Advanced Excel to support you with a placement facility.</p>
                  <h3>Course Objective</h3>
                  <ul>
                     <li>Learn techniques for Business Computer Applications that guide you on tools and software programs used in the workplace.</li>
                     <li>Shape your journey from beginners to high-paid professionals by learning account fundamentals, creating financial statements, and more.</li>
                     <li>Master yourself in Tally Prime by learning TDS, Payroll, and Inventory Management.</li>
                     <li>The course will equip you with business communication and interview skills.</li>
                     <li>Guide you through the direct taxation system in India, income tax, and tax laws.</li>
                     <li>Accounting Course helps you understand, GST, GST Return, and GST using Tally.</li>
                     <li>Get familiar with advanced accounting features, Accounts Reconciliation, and Journal Entries.</li>
                  </ul>
                  <h3>Prerequisites</h3>
                  <p>No prior knowledge of accounting is needed to enroll in an Accounting Course. Anyone can join accounting classes after completing 12th.</p>

                  <h3>Why Accounting Certification?</h3>
                  <p>Explore a rewarding career by joining an accounting Class, under expert guidance and industry-recognized certification.</p>
                  <ul>
                     <li>Stand Out: Beat the competitive job market with an advanced skill set in accounting.</li>
                     <li>Boost Your Salary: A better skill set keeps you one step ahead and allows you to earn more.</li>
                     <li>Master Your Craft: Gain expertise in specific accounting areas.</li>
                     <li>Advance Your Career: Allows you to grab the opportunity in leadership roles.</li>
                     <li>Future-Proof Your Skills: Stay updated with the latest trends in the industry.</li>
                  </ul>

                  <div id="accordion">
                     <!-- 01 -->
                     <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c1">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">01</div>
                                 <div class="module-title">Business Computer Applications</div>
                              </div>

                              <div class="module-right">
                                 <span>48 HOURS</span>
                                 <span>10 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>

                        <div id="c1" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              <ul class="course-point mb-4">
                                 <li>Lecture 1: Hardware & Software</li>
                                 <li>Lecture 2: Working with Windows 10</li>
                                 <li>Lecture 3: File & Folder Management</li>
                                 <li>Lecture 4: Introduction to MS Word 2016</li>
                                 <li>Lecture 5: Page Set up, Drafting & Formatting Documents</li>
                                 <li>Lecture 6: Tables</li>
                                 <li>Lecture 7: Header & Footer</li>
                                 <li>Lecture 8: Number & Conditional Formatting</li>
                                 <li>Lecture 9: Database design</li>
                                 <li>Lecture 10: Google Drive</li>
                              </ul>

                              <h3 class="benefit-box">Module Benefit</h3>

                              <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>

                              <h4 class="mb-4">Learning Outcomes:</h4>
                              <p>Organizing data, structuring, and reporting,MIS using spreadsheets,Writing e-mails and drafting various documents,Management Presentation,Digitizing of standard office environments (G-Suite)</p>

                           </div>
                        </div>
                     </div>

                     <!-- 02 -->
                     <div class="card">
                     <div class="card-header p-0">
                        <a class="btn btn-link collapsed" data-toggle="collapse" href="#c2">
                           <div class="module-row">
                           <div class="module-left">
                              <div class="module-number">02</div>
                              <div class="module-title">Business Accounting</div>
                           </div>
                           <div class="module-right">
                              <span>36 HOURS</span>
                              <span>12 LECTURES</span>
                              <i class="fas fa-chevron-down module-arrow"></i>
                           </div>
                           </div>
                        </a>
                     </div>

                     <div id="c2" class="collapse" data-parent="#accordion">
                        <div class="accordion-body">
                              <ul class="course-point mb-4">
                                 <li><strong>Lecture 1 :</strong> Introduction</li>
                                 <li><strong>Lecture 2 :</strong> Accounting Concepts</li>
                                 <li><strong>Lecture 3 :</strong> Capital & Revenue Transactions</li>
                                 <li><strong>Lecture 4 :</strong> Accounts Documents</li>
                                 <li><strong>Lecture 5 :</strong> Journal Entries</li>
                                 <li><strong>Lecture 6 :</strong> Depreciation</li>
                                 <li><strong>Lecture 7 :</strong> Stock Valuation</li>
                                 <li><strong>Lecture 8 :</strong> Year-end Adjustments</li>
                                 <li><strong>Lecture 9 :</strong> Final Accounts</li>
                                 <li><strong>Lecture 10 :</strong> Rectification of Errors</li>
                                 <li><strong>Lecture 11 :</strong> BRS</li>
                                 <li><strong>Lecture 12 :</strong> Projects on the preparation of Books of Accounts Online Journal Entry Test - JET</li>
                              </ul>

                              <h3 class="benefit-box">Module Benefit</h3>

                              <p>Explore the world of the professional accountant and take your first step towards the career in Accounting.This module is developed in conjunction with leading academics and industry veterans, to guarantee superior content without exception.</p>

                              <h4 class="mb-4">Learning Outcomes:</h4>
                              <ul class="course-point">
                                 <li>Preparation of Financial Statements.</li>
                                 <li>Recording of day-to-day accounting transactions.</li>
                                 <li>Clarity on accounting fundamentals.</li>
                                 <li>Banking and vendor/customer ledger reconciliation</li>
                              </ul>
                        </div>
                     </div>
                     </div>

                     <!-- 03 -->
                     <div class="card">
                     <div class="card-header p-0">
                        <a class="btn btn-link collapsed" data-toggle="collapse" href="#c3">
                           <div class="module-row">
                           <div class="module-left">
                              <div class="module-number">03</div>
                              <div class="module-title">TallyPrime</div>
                           </div>
                           <div class="module-right">
                              <span>51 HOURS</span>
                              <span>17 LECTURES</span>
                              <i class="fas fa-chevron-down module-arrow"></i>
                           </div>
                           </div>
                        </a>
                     </div>

                     <div id="c3" class="collapse" data-parent="#accordion">
                        <div class="accordion-body">
                           
                              <ul class="course-point mb-4">
                                 <li><strong>Lecture 1 :</strong> Company creation</li>
                                 <li><strong>Lecture 2 :</strong> Cost Centre & Cost Category</li>
                                 <li><strong>Lecture 3 :</strong> Accounting</li>
                                 <li><strong>Lecture 4 :</strong> Inventory</li>
                                 <li><strong>Lecture 5 :</strong> Bill of Materials (BOM)</li>
                                 <li><strong>Lecture 6 :</strong> Purchase & Sales Cycle</li>
                                 <li><strong>Lecture 7 :</strong> Basic concepts of GST</li>
                                 <li><strong>Lecture 8 :</strong> GST using Tally</li>
                                 <li><strong>Lecture 9 :</strong> Generation of Returns</li>
                                 <li><strong>Lecture 10 :</strong> TDS</li>
                                 <li><strong>Lecture 11 :</strong> PF</li>
                                 <li><strong>Lecture 12 :</strong> Backup and Restore</li>
                                 <li><strong>Lecture 13 :</strong> Backup and Restore</li>
                                 <li><strong>Lecture 14 :</strong> ESI</li>
                                 <li><strong>Lecture 15 :</strong> Payroll</li>
                                 <li><strong>Lecture 16 :</strong> Security</li>
                                 <li><strong>Lecture 17 :</strong> Reports</li>
                              </ul>

                              <h3 class="benefit-box">Module Benefit</h3>

                              <p>Tally Prime is widely used end to end complete accounting platform.</p>

                              <h4 class="mb-4">Learning Outcomes:</h4>
                              <ul class="course-point">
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

                     <!-- 04 -->
                     <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c4">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">04</div>
                                 <div class="module-title">Business Communication</div>
                              </div>
                              <div class="module-right">
                                 <span>45 HOURS</span>
                                 <span>9 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>
                        <div id="c4" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              
                              <ul class="course-point mb-4">
                                 <li><strong>Lecture 1 :</strong> Assertive Communication</li>
                                 <li><strong>Lecture 2 :</strong> Non-verbal Communication</li>
                                 <li><strong>Lecture 3 :</strong> Presentation Skills</li>
                                 <li><strong>Lecture 4 :</strong> Interview Skills</li>
                                 <li><strong>Lecture 5 :</strong> Sell Your Skills</li>
                                 <li><strong>Lecture 6 :</strong> (Cover Letter, Resume Designing)</li>
                                 <li><strong>Lecture 7 :</strong> People Skills (Workplace Behavior)</li>
                                 <li><strong>Lecture 8 :</strong> E-mail Étiquette</li>
                                 <li><strong>Lecture 9 :</strong> Goal Setting and Time Management</li>
                              </ul>

                              <h3 class="benefit-box">Module Benefit</h3>
                              <p>It is said “If there is one skill that you need to build if you want to become a leader – It is Communication”</p>
                              <h4 class="mb-4">Learning Outcomes:</h4>
                              <ul class="course-point">
                                 <li>Communication and behavioral skills</li>
                                 <li>Time Management</li>
                                 <li>Presentation and Public Speaking</li>
                                 <li>Workplace and e-mail etiquette</li>
                              </ul>


                           </div>
                        </div>
                     </div>

                     <!-- 05 -->
                     <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c5">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">05</div>
                                 <div class="module-title">TDS</div>
                              </div>
                              <div class="module-right">
                                 <span>10.5 HOURS</span>
                                 <span>9 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>
                        <div id="c5" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              
                              <ul class="course-point mb-4">
                                 <li>Lecture 1: Basic concepts of TDS</li>
                                 <li>Lecture 2: TDS Rates</li>
                                 <li>Lecture 3: Payment of TDS</li>
                                 <li>Lecture 4: Filing of TDS Return</li>
                                 <li>Lecture 5: TDS Certificate | Accounting Treatment of TDS</li>
                                 <li>Lecture 6: TDS using Tally</li>
                                 <li>Lecture 7: Computation of Taxable Income</li>
                                 <li>Lecture 8: E-TDS Return</li>
                                 <li>Lecture 9: Project on TDS</li>
                              </ul>
                           </div>
                        </div>
                     </div>

                     <!-- 06 -->
                     <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c6">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">06</div>
                                 <div class="module-title">GST</div>
                              </div>
                              <div class="module-right">
                                 <span>27 HOURS</span>
                                 <span>8 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>
                        <div id="c6" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              
                              <ul class="course-point mb-4">
                                 <li>Lecture 1: Basic concepts of GST</li>
                                 <li>Lecture 2: Levy & Collection of Tax</li>
                                 <li>Lecture 3: Valuation</li>
                                 <li>Lecture 4: Payment of Tax</li>
                                 <li>Lecture 5: Returns</li>
                                 <li>Lecture 6: GST using Tally</li>
                                 <li>Lecture 7: Practice on GSTN</li>
                                 <li>Lecture 8: Project on GST</li>
                              </ul>

                              <h3 class="benefit-box">Module Benefit</h3>
                              <p>Business Computer Application (BCA) module helps the student to understand the use of standard software programs used in workplace.</p>
                              <h4 class="mb-4">Learning Outcomes:</h4>
                              
                              <ul class="course-point">
                                 <li>Organizing data, structuring, and reporting</li>
                                 <li>MIS using spreadsheets</li>
                                 <li>Writing e-mails and drafting various documents</li>
                                 <li>Management Presentation</li>
                                 <li>Digitizing of standard office environments (G-Suite)</li>
                              </ul>

                              <p>ICA takes pride in incorporating GST in the curriculum along with the nation. With a readiness of more than a year before GST launch, the course has completed live simulated platform made available for practice of students from Registration to Return Filing. Courseware embraces all aspects of regular Accounting Transactions, Documentation and maintaining seamless records in Tally or any other Accounting software.</p>

                              <h4 class="mb-4">Learning Outcomes:</h4>
                              <ul class="course-point">
                                 <li>Detailed overview of the indirect taxation system of India</li>
                                 <li>Input Tax Credit utilization</li>
                                 <li>GST registration and compliance</li>
                                 <li>Filing of various GST returns</li>
                                 <li>E-way bills and e-invoicing</li>
                              </ul>



                           </div>
                        </div>
                     </div>

                     <!-- 07 -->
                     <div class="card">
                        <div class="card-header p-0">
                           <a class="btn btn-link collapsed" data-toggle="collapse" href="#c7">
                              <div class="module-row">
                              <div class="module-left">
                                 <div class="module-number">07</div>
                                 <div class="module-title">Advanced Accounts</div>
                              </div>
                              <div class="module-right">
                                 <span>30 HOURS</span>
                                 <span>6 LECTURES</span>
                                 <i class="fas fa-chevron-down module-arrow"></i>
                              </div>
                              </div>
                           </a>
                        </div>
                        <div id="c7" class="collapse" data-parent="#accordion">
                           <div class="accordion-body">
                              
                              <ul class="course-point mb-4">
                                 <li><strong>Lecture 1 :</strong> Accounts Reconciliation</li>
                                 <li><strong>Lecture 2 :</strong> Advanced Journal Entries</li>
                                 <li><strong>Lecture 3 :</strong> Accounting for Digital Transactions (Credit Card, Debit Card, Paytm etc.)</li>
                                 <li><strong>Lecture 4 :</strong> Company Final Accounts</li>
                                 <li><strong>Lecture 5 :</strong> Online Finalisation of Accounts</li>
                                 <li><strong>Lecture 6 :</strong> Analysis of Financial Statements</li>
                              </ul>

                              <h3 class="benefit-box">Module Benefit</h3>
                              <p>This module is beyond the recording of day-to-day accounting transactions. It helps in the overall professional growth of aspiring working professionals to be an Accounts Manager.</p>
                              <h4 class="mb-4">Learning Outcomes:</h4>

                              <ul class="course-point">
                                 <li>Finalization of Accounts</li>
                                 <li>Book close adjustments</li>
                                 <li>Provisioning</li>
                                 <li>Cash Flow Management</li>
                              </ul>

                           </div>
                        </div>
                     </div>

                     <!-- ADD SAME PATTERN FOR 05 - 14 -->
                     <!-- If you want I can generate full 14 items for you instantly -->

                  </div>

            </div>

         </div>
      </div>


      <section class="section-trainers">
         <div class="container">
            <div class="row">
               <div class="col-lg-12 text-center">
                  <h2 class="mb-5 fw-light">Why This Is <span class="fw-bold">Recession-Proof?</span></h2>
               </div>
               <div class="col-lg-4 my-4">
                  <div class="trainers-bar">
                     <img src="{{ url('assets/frontend/recession-free-career/images/trainers-bar-obj.png') }}" alt="" class="trainers-bar-obj-top">
                     <img src="{{ url('assets/frontend/recession-free-career/images/trainers-bar-obj-1.png') }}" alt="" class="trainers-bar-obj-bottom">
                     <img src="{{ url('assets/frontend/recession-free-career/images/tax-compliance.webp') }}" alt="" class="img-fluid trainers-img">
                     <h4 class="trainers-name">Companies always need accounts, tax filing, compliance</h4>
                  </div>
               </div>
               <div class="col-lg-4 my-4">
                  <div class="trainers-bar">
                     <img src="{{ url('assets/frontend/recession-free-career/images/trainers-bar-obj.png') }}" alt="" class="trainers-bar-obj-top">
                     <img src="{{ url('assets/frontend/recession-free-career/images/trainers-bar-obj-1.png') }}" alt="" class="trainers-bar-obj-bottom">
                     <img src="{{ url('assets/frontend/recession-free-career/images/save.png') }}" alt="" class="img-fluid trainers-img">
                     <h4 class="trainers-name">GST, statutory compliances are always mandatory</h4>
                  </div>
               </div>
               <div class="col-lg-4 my-4">
                  <div class="trainers-bar">
                     <img src="{{ url('assets/frontend/recession-free-career/images/trainers-bar-obj.png') }}" alt="" class="trainers-bar-obj-top">
                     <img src="{{ url('assets/frontend/recession-free-career/images/trainers-bar-obj-1.png') }}" alt="" class="trainers-bar-obj-bottom">
                     <img src="{{ url('assets/frontend/recession-free-career/images/profit-and.webp') }}" alt="" class="img-fluid trainers-img">
                     <h4 class="trainers-name">Finalizations, audits, P&L requires even in downturn</h4>
                  </div>
               </div>
               <div class="col-lg-12 text-center">
                  <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="discover-btn-2 mt-5">
                     <div class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="7" y1="17" x2="17" y2="7"></line>
                        <polyline points="7 7 17 7 17 17"></polyline>
                        </svg>
                     </div>
                     <span>Book Free Career Counseling</span>
                  </a>
               </div>
            </div>
         </div>
      </section>

      <div class="section-simulation">
         <div class="container">
            <div class="row justify-content-center">
                  <div class="col-lg-7 text-center">
                     <h2>Simulation Software</h2>
                     <h4 class="section-preheading">You don’t learn about accounting You perform accounting like employees in companies do.</h4>
                        <img src="{{ url('assets/frontend/recession-free-career/images/10-simulation-software.webp') }}" alt="" class="img-fluid mt-5">
                  </div>
            </div>
         </div>
      </div>


      <div class="section-certifications">
         <div class="container">
            <div class="row align-items-center justify-content-between">
                  <div class="col-lg-12 text-center">
                     <h2 class="section-heading fw-bold">4 Industry-Recognized Certifications</h3>
                  </div>
            </div>
            <div class="row certification-row">
                  <div class="col-lg-3 col-md-6 my-4">
                     <img src="{{ url('assets/frontend/recession-free-career/images/cia-plus-certificate.jpg') }}" alt="" class="img-fluid cert-img">
                  </div>
                  <div class="col-lg-3 col-md-6 my-4">
                     <img src="{{ url('assets/frontend/recession-free-career/images/zoho-books-certification.webp') }}" alt="" class="img-fluid cert-img">
                  </div>
                  <div class="col-lg-3 col-md-6 my-4">
                     <img src="{{ url('assets/frontend/recession-free-career/images/ms-office.jpg') }}" alt="" class="img-fluid cert-img">
                  </div>
                  <div class="col-lg-3 col-md-6 my-4">
                     <img src="{{ url('assets/frontend/recession-free-career/images/sap-certificate.jpg') }}" alt="" class="img-fluid cert-img">
                  </div>
            </div>
         </div>
      </div>

      <div class="section-placement">
         <div class="container">
            <div class="row">
               <div class="col-lg-12">
                  <div class="promo-container">
                     <div class="german-section">
                           <h2 class="title text-white">Paid Internship & Guaranteed Placement</h2>
                           <p class="subtitle text-white">Internship adds real work exposure & we support you until you get hired</p>
                           <ul class="features-list">
                              <li><span class="checkmark">&#10003;</span>30 Placement Offices</li>
                              <li><span class="checkmark">&#10003;</span>70000+ Registered Employers</li>
                              <li><span class="checkmark">&#10003;</span>Any Time Job Card (ATJ Card)</li>
                           </ul>
                           <a onclick="lead_capture_form_btn(1,'')"  href="javascript:;" class="discover-btn">
                              <div class="icon">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                 <line x1="7" y1="17" x2="17" y2="7"></line>
                                 <polyline points="7 7 17 7 17 17"></polyline>
                                 </svg>
                              </div>
                              <span>Book Free Career Counseling</span>
                           </a>
                     </div>
                     <div class="image-section">
                           <img src="{{ url('assets/frontend/recession-free-career/images/placement.webp') }}" alt="Promotional Image for Courses">
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>


      <section>
         <div class="container">
               <div class="row">
               <div class="col-lg-12 text-center">
                  <h2>Our Recruiters</h2>
                  <div class="logo-slider">
                        <div class="logo-track">
                           <!-- Duplicate your logos twice for seamless looping -->
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-1.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-2.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-3.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-4.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-5.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-6.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-7.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-8.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-9.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-10.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-11.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-12.webp') }}" alt=""></div>

                           <!-- Repeat again for infinite loop -->
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-1.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-2.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-3.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-4.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-5.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-6.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-7.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-8.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-9.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-10.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-11.webp') }}" alt=""></div>
                           <div class="img-slide"><img src="{{ url('assets/frontend/recession-free-career/images/logo-12.webp') }}" alt=""></div>
                        </div>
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
                  <h3 class="text-highlight fw-bold">Still Not Convinced? Hear from <span>our Students</span></h3>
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


      <section class="faq-section">
         <div class="container">

            <h2 class="text-highlight mb-5 text-center">Frequently Asked Questions</h2>

            <div id="faqAccordion">

               <!-- 1 -->
               <div class="card">
               <div class="card-header" id="headingOne">
                  <button class="btn" data-toggle="collapse" data-target="#faq1" aria-expanded="true">
                     What is this course about?
                     <i class="fas fa-minus"></i>
                  </button>
               </div>
               <div id="faq1" class="collapse show" data-parent="#faqAccordion">
                  <div class="card-body">
                     This course provides complete practical and theoretical knowledge in the selected field.
                  </div>
               </div>
               </div>

               <!-- 2 -->
               <div class="card">
               <div class="card-header" id="headingTwo">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq2">
                     Is this course suitable for beginners?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq2" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     Yes, this course is beginner-friendly and designed for step-by-step learning.
                  </div>
               </div>
               </div>

               <!-- 3 -->
               <div class="card">
               <div class="card-header">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq3">
                     Do I get a certificate after completion?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq3" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     Yes, you will receive a valid certificate after successful completion.
                  </div>
               </div>
               </div>

               <!-- 4 -->
               <div class="card">
               <div class="card-header">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq4">
                     Are live classes included?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq4" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     Yes, we provide both recorded and live interactive sessions.
                  </div>
               </div>
               </div>

               <!-- 5 -->
               <div class="card">
               <div class="card-header">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq5">
                     What is the duration of the course?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq5" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     The duration generally ranges from 3 to 6 months depending on the course.
                  </div>
               </div>
               </div>

               <!-- 6 -->
               <div class="card">
               <div class="card-header">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq6">
                     Is placement assistance provided?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq6" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     Yes, we provide 100% placement assistance and interview preparation.
                  </div>
               </div>
               </div>

               <!-- 7 -->
               <div class="card">
               <div class="card-header">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq7">
                     Do I need any prior experience?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq7" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     No prior knowledge is required, basic computer skills are enough.
                  </div>
               </div>
               </div>

               <!-- 8 -->
               <div class="card">
               <div class="card-header">
                  <button class="btn collapsed" data-toggle="collapse" data-target="#faq8">
                     How can I enroll in this course?
                     <i class="fas fa-plus"></i>
                  </button>
               </div>
               <div id="faq8" class="collapse" data-parent="#faqAccordion">
                  <div class="card-body">
                     You can enroll through our website or by contacting our team directly.
                  </div>
               </div>
               </div>

            </div>
         </div>
      </section>



      <div class="landing-footer bg-secondary">
         <div class="container">
            <div class="row">
                  <div class="col-lg-12 text-center pt-4">
                     <p class="text-white">© Copyright 2025 by icajobguarantee</p>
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
<script src="{{ url('assets/js/lightbox.js') }}"></script>
<script src="{{ url('assets/js/jquery.meanmenu.js') }}"></script>
<script src="{{ url('assets/js/scrollreveal.min.js') }}"></script>
<script src="{{ url('assets/js/jquery.counterup.min.js') }}"></script>
<script src="{{ url('assets/js/waypoints.min.js') }}"></script>
<script src="{{ url('assets/js/jquery-ui.js') }}"></script>
<script src="{{ url('assets/js/ad-script.js') }}"></script>
<script src="{{ url('assets/frontend/theme-v5/js/main.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
</body>
</html>