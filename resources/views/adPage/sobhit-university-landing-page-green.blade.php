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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Zalando+Sans+Expanded:ital,wght@0,200..900;1,200..900&display=swap" rel="stylesheet">
   

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <link href="https://www.icajobguarantee.com/assets/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css">

    <link href="{{ url('assets/css/ads.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">


    <link href="{{ url('assets/frontend/shobhit-university/css/main.css') }}" rel="stylesheet" />

    <link
    rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

</head>

<body>

<nav class="navbar bg-body-tertiary fixed-top bg-white border border-1">
  <div class="container">
    <a class="navbar-brand">
      <img src="{{ url('assets/frontend/shobhit-university/images/shobhit-logo.png') }}" alt="" class="img-fluid">
    </a>
    <form class="d-flex">
      <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-dark d-none d-lg-block" type="submit">Enquire now</a>
    </form>
  </div>
</nav>


<div class="banner-section" style="background-image: url('/assets/frontend/shobhit-university/images/banner-back.webp');">
  <img src="{{ url('assets/frontend/shobhit-university/images/banner-bottom.svg') }}" alt="" class="banner-bottom">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6">
        <h1 class="banner-heading">55% of Students Remain Unemployed Even After Graduation.</h1>
        <p class="text-white mb-3">Will you spend 3 years just for a degree, or 3 years building a career?</p>
        <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-light">Build Career</a>
        <a href="#section-why" class="btn btn-shobhit-light" type="submit">I Need More Info</a>
      </div>
      <div class="col-lg-6 my-4">
        <img src="{{ url('assets/frontend/shobhit-university/images/banner-right.webp') }}" alt="" class="img-fluid">
      </div>
    </div>
  </div>
</div>



<section class="section-why" id="section-why">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6">
        <div class="my-5 text-center">
          <h2>The Harsh Reality of Regular Graduation</h2>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-3">
        <div class="courses-box">
          <div class="courses-icon"><i class="ri-git-repository-line"></i></div>
          <h4>Irrelevant Subjects</h4>
          <p>You spend 3 years learning things that the industry never asks for.</p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="courses-box">
          <div class="courses-icon"><i class="ri-git-repository-line"></i></div>
          <h4>Too Much Theory, No Practice</h4>
          <p>Zero exposure to real-world tools, software, or projects.</p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="courses-box">
          <div class="courses-icon"><i class="ri-git-repository-line"></i></div>
          <h4>No Paid Internship</h4>
          <p>Students graduate without any industry experience.</p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="courses-box">
          <div class="courses-icon"><i class="ri-git-repository-line"></i></div>
          <h4>Placement Uncertainty</h4>
          <p>No assured career support after graduation.</p>
        </div>
      </div>
      </div>
      <div class="row justify-content-center">
      <div class="col-lg-3">
        <div class="courses-box">
          <div class="courses-icon"><i class="ri-git-repository-line"></i></div>
          <h4>High Cost, Low ROI</h4>
          <p>Families spend lakhs, but students still remain jobless.</p>
        </div>
      </div>
      <div class="col-lg-3">
        <div class="courses-box">
          <div class="courses-icon"><i class="ri-git-repository-line"></i></div>
          <h4>Exam Stress & Tuitions</h4>
          <p>Endless exams, coaching fees, and pressure – with little outcome.</p>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-9 text-center mt-5">
        <p style="line-height: 1.5;"> If this sounds familiar, you’re not alone. That’s why we designed a BBA program that fixes all of these problems. </p>
      </div>
    </div>
  </div>
</section>

<!-- Main Section -->
  <section class="custom-section">
    <div class="container">

      <!-- Title -->
      <h1 class="section-title">Introducing India’s Most Career-Focused Online BBA in Finance & Accounts</h1>
      <p class="text-black mb-3">Built by ICA Edu Skills & Shobhit University to make you job-ready, not just degree-ready.</p>
      <!--<p class="section-text">-->
      <!--  Learn the most industry-demanding Accounting Courses (CIA) in India for aspiring students and professionals.-->
      <!--  These Certified Industrial Accountant (CIA) courses cover most of the topics with practical training modules-->
      <!--  on accounts, GST, Income Tax, TallyPrime, SAP FICO, MS Office with Advanced Excel to support you with a-->
      <!--  placement facility.-->
      <!--</p>-->

      <!-- Course Objective -->
      <h2 class="objective-title">Why This Course Is Different</h2>
      <ul class="custom-list">
        <li><b>First 1.5 Years →</b> CIA Plus Program (ICA Edu Skill's Flagship Job Guarantee Program)</li>
        <li><b>Next 1.5 Years →</b> Advanced modules + 1 Year Paid Internship</li>
        <li><b>Placement →</b> Assured placement after course completion</li>
        <li><b>Hands-On Exposure →</b> 10 simulation software + live projects</li>
        <li><b>Cost-Effective →<b> Lower fee than regular BBA, with earning potential during internship</li>
        <li><b>Loan Facility →</b> Education Loan available with zero cost EMI</li>
      </ul>

      <h2 class="objective-title">Course Summary</h2>
      <h4>The Online BBA in Finance & Accounts (by ICA Edu Skills & Shobhit University) is a 3-year career-focused program designed to replace outdated theory with practical, job-ready training.</h4>
      <ul class="custom-list">
        <li><b>Duration:</b> 3 Years (6 Semesters)</li>
        <li><b>Mode:</b> Online + Practical Exposure + Internship</li>
        <li><b>Eligibility:</b> 10+2 pass students (any stream)</li>
      </ul>

      <h2 class="objective-title">Key Modules</h2>
      <h4>Module Highlights</h4>
      <ul class="custom-list">
          <li>Business Computer Application</li>
          <li>Financial Accounting</li>
          <li>TallyPrime</li>
          <li>Adcanced Excel</li>
          <li>Accounts Finalisation</li>
          <li>Direct Tax with Simulation</li>
          <li>GST with Simulation</li>
          <li>AI in Accounting</li>
          <li>SAP FICO</li>
          <li>ZohoBooks</li>
          <li>Banking & Auditing</li>
          <li>Cost Accounting</li>
      </ul>

      <h4 class="mt-5">Contact Information</h4>
      <p>
        Need help? Reach out to us through the details provided here.
        You can add a contact form or address details in this section.
      </p>

      <!-- Why Choose Section -->
      <h3 class="why-title">Our Simulation Software</h3>
      <p class="why-subtext">
        Master the Tools That Employers Expect You to Know
      </p>

      <!-- Image -->
      <div class="image-box">
        <img src="../../public/upload/2024-09-17/10-simulation-software.webp" alt="Software Simulation">
      </div>

      <!-- Enquire Button -->
      <div class="text-center">
        <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-dark" type="submit">Enquire now</a>
      </div>
    </div>
  </section>


<section class="section-training-process">
  <div class="container">
    <div class="row mb-5">
      <div class="col-lg-12">
        <div class="my-4 text-center">
          <h2>The Roadmap to Your Assured Career</h2>
        </div>
      </div>
    </div>
    <div class="row d-block d-lg-none">
      <div class="col-lg-4">
        <div class="step-box">
            <img src="{{ url('assets/frontend/shobhit-university/images/presentation.webp') }}" alt="Training Icon">
            <h5 class="mt-3">Practical Training</h5>
            <p>Learn industry-relevant skills with live projects & 10 simulation software.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="step-box">
            <img src="{{ url('assets/frontend/shobhit-university/images/employee.webp') }}" alt="Training Icon">
            <h5 class="mt-3">Internship</h5>
            <p>Get 1 year of paid, hands-on experience while still studying.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="step-box">
            <img src="{{ url('assets/frontend/shobhit-university/images/job-offer.webp') }}" alt="Training Icon">
            <h5 class="mt-3">Placement</h5>
            <p>Assured placeement in top companies in Finance & Accounts.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="step-box">
            <img src="{{ url('assets/frontend/shobhit-university/images/certificate.webp') }}" alt="Training Icon">
            <h5 class="mt-3">Degree</h5>
            <p>Graduate with a recognized BBA from Shobhit University + 4 professional certifications.</p>
        </div>
      </div>
    </div>
    <div class="d-none d-lg-block">
      <div class="row">
        <div class="col-lg-4">
          <div class="step-box">
              <img src="{{ url('assets/frontend/shobhit-university/images/presentation.webp') }}" alt="Training Icon">
              <h5 class="mt-3">Practical Training</h5>
              <p>Learn industry-relevant skills with live projects & 10 simulation software.</p>
              <img src="{{ url('assets/frontend/shobhit-university/images/direction-arrow1.svg') }}" alt="Training Icon">
          </div>
        </div>
        <div class="col-lg-4">
          <div class="trainer-box">
              <img src="{{ url('assets/frontend/shobhit-university/images/training.svg') }}" alt="" class="img-fluid">
          </div>
        </div>
        <div class="col-lg-4">
          <div class="step-box">
              <img src="{{ url('assets/frontend/shobhit-university/images/certificate.webp') }}" alt="Training Icon">
              <h5 class="mt-3">Degree</h5>
              <p>Graduate with a recognized BBA from Shobhit University + 4 professional certifications.</p>
              <img src="{{ url('assets/frontend/shobhit-university/images/direction-arrow3.svg') }}" alt="Training Icon">
          </div>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-lg-9">
          <div class="row align-items-center">
            <div class="col-lg-4">
              <div class="step-box">
                  <img src="{{ url('assets/frontend/shobhit-university/images/employee.webp') }}" alt="Training Icon">
                  <h5 class="mt-3">Internship</h5>
                  <p>Get 1 year of paid, hands-on experience while still studying.</p>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="step-box">
                  <img src="{{ url('assets/frontend/shobhit-university/images/direction-arrow2.svg') }}" alt="Training Icon">
              </div>
            </div>
            <div class="col-lg-4">
              <div class="step-box">
                  <img src="{{ url('assets/frontend/shobhit-university/images/job-offer.webp') }}" alt="Training Icon">
                  <h5 class="mt-3">Placement</h5>
                  <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12 text-center">
        <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-dark mt-4">Build Career</a>
      </div>
    </div>
  </div>
</section>


<section class="section-sertifications">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-6 text-center mb-5">
        <h2 class="why-title">Industry Recognised Certifications</h2>
        <p>Stand Out with Credentials Employers Actually Value</p>
      </div>
    </div>
    
    <div class="row justify-content-center">
      <div class="col-lg-4 my-3">
        <img src="{{ url('assets/frontend/shobhit-university/images/CIA-Plus-Certificate.webp') }}" alt="" class="img-fluid border">
      </div>
      <div class="col-lg-4 my-3">
        <img src="{{ url('assets/frontend/shobhit-university/images/sap-certificate.png') }}" alt="" class="img-fluid border">
      </div>
      <div class="col-lg-4 my-3">
        <img src="{{ url('assets/frontend/shobhit-university/images/ms-office-course-certification.webp') }}" alt="" class="img-fluid border">
      </div>
      <div class="col-lg-4 my-3">
        <img src="{{ url('assets/frontend/shobhit-university/images/zoho-books-certification.webp') }}" alt="" class="img-fluid border">
      </div>
      <div class="col-lg-4 my-3">
        <img src="https://placehold.co/600x400" alt="" class="img-fluid border">
      </div>
    </div>

    <div class="row">
      <div class="col-lg-12 text-center">
        <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-dark mt-4">Build Career</a>
      </div>
    </div>

  </div>
</section>


<section class="testimonial-section">
    <div class="container">
      <h2>Testimonials</h2>

      <!-- Swiper -->
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">

          <!-- Slide 1 -->
          <div class="swiper-slide">
            <div class="testimonial-card">
              <div class="stars">★★★★★</div>
              <p class="testimonial-text">ICA’s SAP FICO course helped me master core finance modules in SAP. Hands-on training and real-case scenarios made learning smooth. Great for entering the job market with confidence.</p>
              <div class="user-info">
                <img src="{{ url('assets/frontend/shobhit-university/images/bebojyoti-bhattacharya.webp') }}" alt="User">
                <div>
                  <h6>Bebojyoti Bhattacharya</h6>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 2 -->
          <div class="swiper-slide">
            <div class="testimonial-card">
              <div class="stars">★★★★★</div>
              <p class="testimonial-text">ICA’s GST Certification Course gave me clarity on GST law, return filing, valuation, invoicing, and Tally entries through practical modules. 18 days, 8 modules—perfect for launching my tax career.</p>
              <div class="user-info">
                <img src="{{ url('assets/frontend/shobhit-university/images/ankita-das.webp') }}" alt="User">
                <div>
                  <h6>Ankita Das</h6>
                </div>
              </div>
            </div>
          </div>

          <!-- Slide 3 -->
          <div class="swiper-slide">
            <div class="testimonial-card">
              <div class="stars">★★★★☆</div>
              <p class="testimonial-text">
                ICA Edu Skills’ Zoho Books course covered invoicing, GST, vouchers, reconciliation and more, all through practical learning. The certification helped me confidently step into a finance role.
              </p>
              <div class="user-info">
                <img src="{{ url('assets/frontend/shobhit-university/images/dolly-pandit.webp') }}" alt="User">
                <div>
                  <h6>Dolly Pandit</h6>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Swiper Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Swiper Navigation -->
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
      </div>

      <!-- Enquire Now Button -->
        <div class="text-center">
          <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-dark mt-4">Enquire Now</a>
        </div>
    </div>
  </section>



  <section class="about-section">
    <div class="container">
      <div class="row align-items-center">
        
        <!-- Left Side: Images -->
        <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
          <div class="about-images">            
            <!-- Main Image -->
            <img src="{{ url('assets/frontend/shobhit-university/images/about-imgs.webp') }}" alt="Main University" class="main-image">
          </div>
        </div>

        <!-- Right Side: Content -->
        <div class="col-lg-6 col-md-12 about-content">
          <h6>About Us</h6>
          <h2>A Partnership to Build Future-Ready Graduates.</h2>
          <p>
            Shobhit University, a NAAC ‘A’ Grade accredited and UGC-recognized institution, is known for quality education and industry-aligned programs under NEP 2020.</p>
            <p>ICA Edu Skills, with 26+ years of expertise, has trained over 5 lakh students in Accounts, Finance & Taxation through hands-on learning and assured placements.
          </p>
          <p>
            Together, we bring you an Online BBA in Finance & Accounts that combines academic excellence with practical training, paid internship, and guaranteed career opportunities.
          </p>
          <a href="nav-link ps-lg-4 active" aria-current="page" data-fancybox data-src="#donateForm" href="javascript:;" class="btn btn-shobhit-dark">Enquire now</a>
        </div>

      </div>
    </div>
  </section>



    <section class="faq-section">
    <div class="container">
      <!-- Section Header -->
      <div class="faq-header">
        <h2>Frequently Asked Questions</h2>
        <p>Find answers to the most commonly asked questions below.</p>
      </div>

      <!-- Accordion -->
      <div class="accordion" id="faqAccordion">

        <!-- FAQ Item 1 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button w-100" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              Who can apply for this Online BBA program?
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Any student who has completed 10+2 in any stream (Commerce, Science, or Arts) is eligible to enroll.
            </div>
          </div>
        </div>

        <!-- FAQ Item 2 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button w-100 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              How is this BBA different from a regular BBA?
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Unlike regular programs, this BBA focuses only on industry-relevant subjects, offers hands-on training with 10 simulation software, includes a 1-year paid internship, and comes with assured placement.
            </div>
          </div>
        </div>

        <!-- FAQ Item 3 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button w-100 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
             Will I get a degree after completing this course?
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes. After 3 years, you will earn a BBA degree from Shobhit University, along with 4 additional professional certifications (ICA-NSDC, SAP FICO, Microsoft Office Specialist & ZohoBooks).
            </div>
          </div>
        </div>

        <!-- FAQ Item 4 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button w-100 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
              Is financial assistance available?
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes. Students can avail a Bank Loan Facility with zero interest, making the program financially accessible.
            </div>
          </div>
        </div>

        <!-- FAQ Item 5 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingFive">
            <button class="accordion-button w-100 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
              What if I don’t want to continue the full 3 years?
            </button>
          </h2>
          <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              This program is NEP 2020 aligned with multiple exit options:

After 1 year → Certificate

After 2 years → Diploma

After 3 years → Degree
            </div>
          </div>
        </div>

        

     </div>
  </div>
  </section>


  <div class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <h6>Copyright © 2025 All Rights Reserved, ICA EDU SKILLS</h6>
        </div>
      </div>
    </div>
  </div>


<div style="display: none;" id="donateForm">

        <div class="p-4 rounded position-relative">

            <div class="row align-items-center">

                <div class="col-lg-7 pe-lg-5">

                    <div class="d-flex align-items-center mb-3">

                        <div class="flex-shrink-0">

                            <img src="images/logo.png" alt="" class="donate-logo">

                        </div>

                        <div class="flex-grow-1 ms-3">

                            <h3 class="fs-2 text-dark fw-bold mb-0">Enquire Now</h3>

                        </div>

                    </div>

                    

                    <div class="donate-form">

                        <form action="">

                        

                            

                            <div class="row">

                                <div class="col-lg-6">

                                    <div class="form-floating mb-3">

                                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">

                                        <label for="floatingInput">First Name</label>

                                    </div>

                                </div>

                                <div class="col-lg-6">

                                    <div class="form-floating mb-3">

                                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">

                                        <label for="floatingInput">Last Name</label>

                                    </div>

                                </div>

                            </div>



                            <div class="form-floating mb-3">

                                <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com">

                                <label for="floatingInput">Email address</label>

                            </div>



                            <div class="mb-3">

                                <button type="submit" class="page-btn-primary">Donate Now<i class="ri-hand-heart-fill text-white ms-2"></i></button>

                            </div>

                        </form>

                    </div>

                </div>

                <div class="col-lg-5">

                    <img src="images/donate.png" alt="" class="img-fluid d-none d-lg-block">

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Main Script -->
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js"></script>

<script src="{{ url('assets/frontend/shobhit-university/js/main.js') }}"></script>

<script src="{{ url('assets/js/ad-script.js') }}"></script>

</body>

</html>