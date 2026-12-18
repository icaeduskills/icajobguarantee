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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700;900&display=swap" rel="stylesheet"/>

    <!-- Owl Carousel -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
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
    <link href="{{ url('assets/frontend/data-analytics-courses/css/main.css') }}" rel="stylesheet" />
    

</head>
<body>



<!-- Work By Soumen -->
<header class="custom-header-style shadow-sm">
    <div id="main-menu"  class="main-menu-container header-style-2 landing-menu">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand" href="#"><img src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills"></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav ml-auto">
                        <a class="nav-link active" href="#home">Home</a>
                        <a class="nav-link" href="#placements">Placements</a>
                        <a class="nav-link" href="#syllabus">Syllabus</a>
                        <a class="nav-link" href="#classroom">Classroom</a>
                        <a class="nav-link" href="#faq">FAQs</a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>	


<div class="main-banner" id="home" style="background-image: url({{ url('assets/frontend/data-analytics-courses/img/data-analytics-courses-banner.webp') }});">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-xl-6">
                <h1 class="mb-4 banner-heading">Become a Job Ready <span>Data Analyst</span> in Just 6 Months</h1>
                <p class="banner-sub-heading">Learn Excel, SQL, Python, Power BI, Tableau and AI-powered analytics through live projects, and receive placement assistance to launch your analytics career.</p>
                
                <!-- <div class="info-banner mt-4">
                    <div class="info-item">100% Job Guarantee</div>
                    <div class="info-item">4 Certifications</div>
                    <div class="info-item">10 Simulation Software</div>
                </div> -->

                <ul class="hbar mt-5">
                    <li><b>01</b> 6-month industry-ready program</li>
                    <li><b>02</b> Placement assistance</li>
                    <li><b>03</b> Real business projects</li>
                    <li><b>04</b> Industry-recognised certification</li>
                </ul>

            </div>
            <div class="col-md-5">
                <div class="highlighted-content-wrapper text-center banner-left-form">
                    <div class="ad_banner_form_wrapeer bg-white" >
                        <div class="register-fomr-title text-center">
                            <h3 class="bold-font" style="font-size: 23px!important;">Get Course Details </h3>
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



<section class="career-outcomes">
    <div class="container">
        <div class="career-heading">
            <h5>Career Outcomes</h5>
            <h2>Roles this Program Prepares You to Apply For</h2>
            <p>Analytics job titles vary by company, but the underlying skill set is shared. These are the roles our curriculum is mapped to.</p>
        </div>
        <ul class="roles">
            <li>
                <span>Core</span>
                <h3>Data Analyst</h3>
                <p>Collect, clean, analyse and visualise business data for decision-making.</p>
            </li>
            <li>
                <span>Core</span>
                <h3>Business Analyst</h3>
                <p>Bridge business requirements with technology and improve organisational processes.</p>
            </li>
            <!-- <li>
                <span>Reporting</span>
                <h3>MIS Analyst</h3>
                <p>Create automated reports, dashboards and management information systems.</p>
            </li> -->
            <li>
                <span>Reporting</span>
                <h3>Reporting Analyst</h3>
                <p>Prepare business reports and performance metrics for stakeholders.</p>
            </li>
            <!-- <li>
                <span>BI</span>
                <h3>Power BI Developer</h3>
                <p>Develop interactive dashboards using Power BI and business intelligence tools.</p>
            </li> -->
            <li>
                <span>BI</span>
                <h3>Dashboard Developer</h3>
                <p>Design visually engaging dashboards that communicate key insights.</p>
            </li>
            <li>
                <span>Operations</span>
                <h3>Operations Analyst</h3>
                <p>Improve operational efficiency through data-driven analysis and reporting.</p>
            </li>
            <li>
                <span>Advisory</span>
                <h3>Junior Data Consultant</h3>
                <p>Support organisations with analytics, reporting and data transformation projects.</p>
            </li>
        </ul>
    </div>
</section>


<section class="toolstack-section">
    <div class="container">

        <div class="toolstack-heading">
            <p class="rowmark">Toolstack</p>

            <h2>Tools you will actually build with</h2>

            <p class="desc">
                Not demos. Every tool below is used to produce a deliverable that goes into your portfolio.
            </p>
        </div>

        <ul class="toolstack-list">
            <li>
                <span class="tool-icon">XL</span>
                <div class="tool-content">
                    <h5>Excel</h5>
                    <p>Basic → Advanced</p>
                </div>
            </li>

            <li>
                <span class="tool-icon">SQL</span>
                <div class="tool-content">
                    <h5>SQL</h5>
                    <p>Queries &amp; Joins</p>
                </div>
            </li>

            <li>
                <span class="tool-icon">PY</span>
                <div class="tool-content">
                    <h5>Python</h5>
                    <p>Pandas &amp; NumPy</p>
                </div>
            </li>

            <li>
                <span class="tool-icon">BI</span>
                <div class="tool-content">
                    <h5>Power BI</h5>
                    <p>DAX &amp; Dashboards</p>
                </div>
            </li>

            <li>
                <span class="tool-icon">TB</span>
                <div class="tool-content">
                    <h5>Tableau</h5>
                    <p>Visual Analytics</p>
                </div>
            </li>

            <li>
                <span class="tool-icon">AI</span>
                <div class="tool-content">
                    <h5>AI Analytics</h5>
                    <p>Prompt Assisted</p>
                </div>
            </li>
        </ul>

    </div>
</section>



<!-- <section class="section-stape">
    <div class="container">
        <div class="stape-row">
            <div class="stape-left">
                <div class="sticky-image">
                    <img src="{{ url('assets/frontend/data-analytics-courses/img/follow-our-steps.webp')}}" alt="Steps Image" class="img-fluid">
                </div>
            </div>
            
            <div class="stape-right">
                <span class="pre-title">SKILLS VALIDATION</span>
                <h2>
                    <span>Follow our steps</span><br>
                    We will help you.
                </h2>
                <div class="step-line">
                    <div class="skill-step">
                        <div class="step-number">01</div>

                        <div class="step-text">
                            <h4>Select a job role</h4>
                            <p>Choose the suitable job role according to your hiring requirement.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">02</div>

                        <div class="step-text">
                            <h4>Align the skill requirements</h4>
                            <p>Select the required skills and competencies for the selected role.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">03</div>

                        <div class="step-text">
                            <h4>Select the time for test</h4>
                            <p>Schedule the assessment according to candidate availability.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">04</div>
                        <div class="step-text">
                            <h4>Download exam link & share with candidate</h4>
                            <p>Generate the assessment link and send it directly to candidates.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">05</div>

                        <div class="step-text">
                            <h4>Report – The Best Fitment</h4>
                            <p>Receive detailed reports and shortlist the best candidates.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">06</div>

                        <div class="step-text">
                            <h4>Align the skill requirements</h4>
                            <p>Select the required skills and competencies for the selected role.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">07</div>

                        <div class="step-text">
                            <h4>Select the time for test</h4>
                            <p>Schedule the assessment according to candidate availability.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">08</div>
                        <div class="step-text">
                            <h4>Download exam link & share with candidate</h4>
                            <p>Generate the assessment link and send it directly to candidates.</p>
                        </div>
                    </div>
                    <div class="skill-step">
                        <div class="step-number">09</div>

                        <div class="step-text">
                            <h4>Report – The Best Fitment</h4>
                            <p>Receive detailed reports and shortlist the best candidates.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->


<section class="section-curriculum" id="syllabus">

    <div class="container">

        <div class="curriculum-heading">
            <span>Curriculum</span>
            <h2>Five Phases, Built In Teaching Order</h2>
            <p>Each phase closes with a graded deliverable, so you have work to show before the program ends.</p>
        </div>

    <div id="curriculumAccordion">

    <!-- Phase 1 -->

    <div class="card">

        <div class="card-header">

        <button class="btn btn-link" data-toggle="collapse" data-target="#phase1" aria-expanded="true">

            <div class="phase-title">
            <span class="phase-no">PHASE 1</span>
            Excel & Advanced Excel
            </div>

            <div class="accordion-icon">
                <i class="fas fa-plus"></i>
            </div>

        </button>

    </div>

    <div id="phase1" class="collapse show" data-parent="#curriculumAccordion">
        <div class="card-body">
            <ul>
                <li>Data entry discipline, cleaning and validation</li>
                <li>Lookup family, logical and text functions, conditional aggregation</li>
                <li>Pivot tables, pivot charts, slicers and dashboard layout</li>
                <li>Power Query for repeatable data preparation</li>
                <li>What-if analysis, Goal Seek, Solver basics</li>
            </ul>
        </div>
    </div>
    </div>
    <!-- Phase 2 -->

    <div class="card">

    <div class="card-header">

    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#phase2">

    <div class="phase-title">
    <span class="phase-no">PHASE 2</span>
    SQL & Database Fundamentals
    </div>

    <div class="accordion-icon">
    <i class="fas fa-plus"></i>
    </div>

    </button>

    </div>

    <div id="phase2" class="collapse" data-parent="#curriculumAccordion">

    <div class="card-body">

    <ul>
    <li>Relational database concepts, keys, normalisation basics</li>
    <li>SELECT, filtering, sorting, grouping and aggregation</li>
    <li>Joins across multiple tables, set operators</li>
    <li>Subqueries, CTEs and window functions</li>
    <li>Writing queries that answer a business question, not just return rows</li>
    </ul>

    </div>

    </div>

    </div>

    <!-- Phase 3 -->

    <div class="card">

    <div class="card-header">

    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#phase3">

    <div class="phase-title">
    <span class="phase-no">PHASE 3</span>
    Python For Analytics
    </div>

    <div class="accordion-icon">
    <i class="fas fa-plus"></i>
    </div>

    </button>

    </div>

    <div id="phase3" class="collapse" data-parent="#curriculumAccordion">

    <div class="card-body">

    <ul>
    <li>Python fundamentals for data work</li>
    <li>NumPy and Pandas: loading, reshaping, merging, grouping</li>
    <li>Handling missing, duplicate and inconsistent data</li>
    <li>Exploratory data analysis and summary statistics</li>
    <li>Visualisation with Matplotlib and Seaborn</li>
    </ul>

    </div>

    </div>

    </div>

    <!-- Phase 4 -->

    <div class="card">

    <div class="card-header">

    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#phase4">

    <div class="phase-title">
    <span class="phase-no">PHASE 4</span>
    Power BI & Tableau
    </div>

    <div class="accordion-icon">
    <i class="fas fa-plus"></i>
    </div>

    </button>

    </div>

    <div id="phase4" class="collapse" data-parent="#curriculumAccordion">

    <div class="card-body">

    <ul>
    <li>Connecting and transforming data sources</li>
    <li>Data modelling, relationships and star schema thinking</li>
    <li>DAX measures, calculated columns, time intelligence</li>
    <li>Tableau worksheets, calculated fields, parameters and dashboard actions</li>
    <li>Dashboard design and publishing for stakeholders</li>
    </ul>

    </div>

    </div>

    </div>

    <!-- Phase 5 -->

    <div class="card">

    <div class="card-header">

    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#phase5">

    <div class="phase-title">
    <span class="phase-no">PHASE 5</span>
    Capstone Project & Interview Preparation
    </div>

    <div class="accordion-icon">
    <i class="fas fa-plus"></i>
    </div>
    </button>
    </div>
    <div id="phase5" class="collapse" data-parent="#curriculumAccordion">
    <div class="card-body">
        <ul>
            <li>End-to-end capstone on a real business dataset</li>
            <li>Portfolio assembly with documented project write-ups</li>
            <li>Analytics resume and LinkedIn profile build</li>
            <li>Technical mock interviews on Excel, SQL and BI</li>
            <li>Case-based and HR interview practice with structured feedback</li>
        </ul>
    </div>

    </div>

    </div>

    </div>
    </div>

</section>








<section class="industry-demand">

    <div class="container">

        <div class="industry-heading">
            <span>Industry Demand</span>
            <h2>Why Data Analytics, And Why Now</h2>

            <p>
                Analytics is not one industry's skill. It is the reporting layer every industry runs on.
                Here is what an analyst actually does inside each sector.
            </p>
        </div>

        <div class="industry-list">

            <div class="industry-item">
                <div class="industry-left">
                    <div class="industry-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h5>Banking &amp; Finance</h5>
                </div>

                <div class="industry-content">
                    Portfolio reporting, collections and delinquency dashboards, branch performance tracking, risk and audit.
                </div>
            </div>

            <div class="industry-item">
                <div class="industry-left">
                    <div class="industry-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h5>Retail &amp; E-commerce</h5>
                </div>

                <div class="industry-content">
                    Category and SKU performance, basket analysis, pricing and promotion impact, inventory and returns reporting.
                </div>
            </div>

            <div class="industry-item">
                <div class="industry-left">
                    <div class="industry-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <h5>Healthcare</h5>
                </div>

                <div class="industry-content">
                    Patient volume and occupancy trends, claims and billing reconciliation, operational throughput reporting.
                </div>
            </div>

            <div class="industry-item">
                <div class="industry-left">
                    <div class="industry-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h5>IT &amp; Services</h5>
                </div>

                <div class="industry-content">
                    Project utilisation and billing dashboards, delivery SLA tracking, client reporting packs, resource planning.
                </div>
            </div>

            <div class="industry-item">
                <div class="industry-left">
                    <div class="industry-icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <h5>Manufacturing</h5>
                </div>

                <div class="industry-content">
                    Production output and downtime analysis, quality reject tracking, procurement and supply chain reporting.
                </div>
            </div>

            <div class="industry-item">
                <div class="industry-left">
                    <div class="industry-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h5>Every Function</h5>
                </div>

                <div class="industry-content">
                    Sales, marketing, HR, finance and operations teams all maintain their own reporting. Analytics travels with you across roles.
                </div>
            </div>

        </div>

    </div>

</section>


<div class="section-gallery" id="classroom">
    <div class="container">

        <div class="row mb-5">
            <div class="col-lg-7">
                <span class="section-preheading">Gallery</span>
                <h2 class="section-heading">Classroom Views</h2>
            </div>
        </div>

        <div class="row">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="gallery-card">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/5.webp') }}" alt="" class="img-fluid trainers-img">
                    <div class="gallery-icon">
                        <i class="fas fa-expand-alt"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="gallery-card">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/10.webp') }}" alt="" class="img-fluid trainers-img">
                    <div class="gallery-icon">
                        <i class="fas fa-expand-alt"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="gallery-card">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/13.webp') }}" alt="" class="img-fluid trainers-img">
                    <div class="gallery-icon">
                        <i class="fas fa-expand-alt"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="gallery-card">
                    <img src="{{ url('assets/frontend/yuva-pratibha-scholarship/images/14.webp') }}" alt="" class="img-fluid trainers-img">
                    <div class="gallery-icon">
                        <i class="fas fa-expand-alt"></i>
                    </div>
                </div>
            </div>

        </div>

    </div>
</div>



      <!-- <section id="trainers" class="testimonial_2_section py-5">
  <div class="container">
    
    <div class="section-title text-center mb-5">
      <span>Our Trainers</span>
      <h3 class="font-weight-bold">Learn from Industry Experts</h3>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="student-qoute h-100">
            <div class="course-pic text-center">
                <div class="circle-img">
                <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/toshali-banerjee.jpg" alt="Toshali Banerjee">
                </div>
            </div>
            <p class="bio-text"><strong>Industry Experience:</strong> B.Sc in Pure Science + 2 yrs exp. as Computer Faculty. Trains students in Business Apps, Excel, Tally for industry-ready skills and improved job placements in a competitive market.</p>
            <div class="student-name-designation text-center mt-auto">
                <span class="st-name font-weight-bold">Toshali Banerjee</span>
            </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="student-qoute h-100">
            <div class="course-pic text-center">
                <div class="circle-img">
                <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/vibhanshu-sarkar.jpg" alt="Vibhanshu Sarkar">
                </div>
            </div>
            <p class="bio-text"><strong>Industry Experience:</strong> Semi Qualified cost accountant and Master in Commerce. 8 years experience in academics, Tax Consultant and GST Practitioner. Worked with numerous clients to optimize their tax strategies.</p>
            <div class="student-name-designation text-center mt-auto">
                <span class="st-name font-weight-bold">Vibhanshu Sarkar</span>
            </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="student-qoute h-100">
            <div class="course-pic text-center">
                <div class="circle-img">
                <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/debajyoti-kundu.jpg" alt="Debajyoti Kundu">
                </div>
            </div>
            <p class="bio-text"><strong>Industry Experience:</strong> M.Com + 10 yrs exp. as faculty and mentor. Microsoft Excel Certified Trainer teaching Tally, Ms. Excel, Advanced Excel, practical MIS Reporting. Enhances skills of young aspirants for industry readiness.</p>
            <div class="student-name-designation text-center mt-auto">
                <span class="st-name font-weight-bold">Debajyoti Kundu</span>
            </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="student-qoute h-100">
            <div class="course-pic text-center">
                <div class="circle-img">
                <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/projata-dey-chatterjee.jpg" alt="Projata Dey Chatterjee">
                </div>
            </div>
            <p class="bio-text"><strong>Industry Experience:</strong> 14 yrs exp. in education: English Facilitator, Business Communication Faculty, Mentor, Academic Manager. Sharp skills in identifying potential, teaching, and grooming students for Industry-Readiness.</p>
            <div class="student-name-designation text-center mt-auto">
                <span class="st-name font-weight-bold">Projata Dey Chatterjee</span>
            </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
            <div class="student-qoute h-100">
            <div class="course-pic text-center">
                <div class="circle-img">
                <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/md-naved.jpg" alt="Md Naved">
                </div>
            </div>
            <p class="bio-text"><strong>Industry Experience:</strong> B. Com (Hons) and Microsoft Certified Trainer with over 14 years of expertise in Software Training like Tally, Excel &amp; Advanced Excel. And also have a loads of Corporate Training Experience.</p>
            <div class="student-name-designation text-center mt-auto">
                <span class="st-name font-weight-bold">Md Naved</span>
            </div>
            </div>
        </div>

      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="student-qoute h-100">
          <div class="course-pic text-center">
            <div class="circle-img">
              <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/rajat-ghosh.jpg" alt="Rajat Ghosh">
            </div>
          </div>
          <p class="bio-text"><strong>Industry Experience:</strong> 25 yrs exp. in Computer Academics. 19 yrs as Sr. Computer Faculty at ICA Edu Skills. Corporate Trainer, Tally Prime, Advanced Excel, MIS expert. Thousands of students succeed in corporate roles.</p>
          <div class="student-name-designation text-center mt-auto">
            <span class="st-name font-weight-bold">Rajat Ghosh</span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-4">
        <div class="student-qoute h-100">
          <div class="course-pic text-center">
            <div class="circle-img">
              <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/arith-das.jpg" alt="Arith Das">
            </div>
          </div>
          <p class="bio-text"><strong>Industry Experience:</strong> B.Com (H) 1 yr teaching experience. Expertise: Business Computer Apps, Excel, Tally Prime. Equips students for job market success with interactive, hands-on teaching, making them industry-ready.</p>
          <div class="student-name-designation text-center mt-auto">
            <span class="st-name font-weight-bold">Arith Das</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section> -->



<section class="section-certificates">
    <div class="container">                
        <div class="row justify-content-center">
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





<section class="section-comparison">

    <div class="container">

        <div class="comparison-heading">
        <span>The Difference</span>
        <h2>Why Students Choose ICA</h2>
        </div>

        <div class="comparison-table">

        <div class="comparison-row comparison-header">
            <div>Parameter</div>
            <div>Typical Course</div>
            <div>ICA Edu Skills</div>
        </div>

        <div class="comparison-row">
            <div class="comparison-title">Learning Style</div>
            <div class="comparison-bad"><i class="fas fa-times-circle"></i>Theory only</div>
            <div class="comparison-good"><i class="fas fa-check-circle"></i>Live business projects</div>
        </div>

        <div class="comparison-row">
            <div class="comparison-title">Toolstack</div>
            <div class="comparison-bad"><i class="fas fa-times-circle"></i>Limited tools</div>
            <div class="comparison-good"><i class="fas fa-check-circle"></i>Excel + SQL + Python + Power BI + Tableau</div>
        </div>

        <div class="comparison-row">
            <div class="comparison-title">Proof of Skill</div>
            <div class="comparison-bad"><i class="fas fa-times-circle"></i>No portfolio</div>
            <div class="comparison-good"><i class="fas fa-check-circle"></i>Documented project portfolio</div>
        </div>

        <div class="comparison-row">
            <div class="comparison-title">Interview Readiness</div>
            <div class="comparison-bad"><i class="fas fa-times-circle"></i>Limited interview prep</div>
            <div class="comparison-good"><i class="fas fa-check-circle"></i>Resume Build + Technical & HR Mock Interviews</div>
        </div>

        <div class="comparison-row">
            <div class="comparison-title">After The Course</div>
            <div class="comparison-bad"><i class="fas fa-times-circle"></i>Certificate only</div>
            <div class="comparison-good"><i class="fas fa-check-circle"></i>Certification + Placement Assistance</div>
        </div>

        </div>

    </div>

</section>




<section class="section-who-program">

    <div class="container">

        <div class="section-title">
            <span>Eligibility Fit</span>
            <h2>Who This Program Is Built For</h2>
            <p>
                Whether you're a student, graduate or working professional,
                this program is designed to help you build practical data analytics skills.
            </p>
        </div>

        <div class="who-grid">

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-calculator"></i>
                </div>
                <h5>Commerce</h5>
                <p>B.Com graduates moving beyond accounts into reporting.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h5>Management</h5>
                <p>BBA students adding a hard technical skill.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-laptop-code"></i>
                </div>
                <h5>Technical</h5>
                <p>Engineers who want an analytics entry point.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h5>Postgraduate</h5>
                <p>MBA aspirants strengthening their professional profile.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h5>Experienced</h5>
                <p>Working professionals formalising Excel and BI skills.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-right-left"></i>
                </div>
                <h5>Transition</h5>
                <p>Career switchers entering analytics from another field.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-rocket"></i>
                </div>
                <h5>Entry Level</h5>
                <p>Fresh graduates starting their first job search.</p>
            </div>

            <div class="who-item">
                <div class="who-icon">
                    <i class="fas fa-redo-alt"></i>
                </div>
                <h5>Restart</h5>
                <p>Anyone returning after a career break.</p>
            </div>

        </div>

    </div>

</section>




<section class="section-launch-career">

    <div class="container">

        <div class="launch-box">

            <div class="launch-content">

                <span class="launch-tag">Next Step</span>

                <h2>Launch Your Career In Data Analytics</h2>

                <p>
                    Learn in-demand analytics skills, build real projects,
                    and prepare for interviews with placement assistance.
                </p>

            </div>

            <div class="launch-stats">

                <div class="stat-box">
                    <h3>6 Lakh+</h3>
                    <span>Students Trained</span>
                </div>

                <div class="stat-box">
                    <h3>100+</h3>
                    <span>Centres</span>
                </div>

                <div class="stat-box">
                    <h3>70K+</h3>
                    <span>Registered Employers</span>
                </div>

                <div class="stat-box">
                    <h3>10K+</h3>
                    <span>Campus Interviews</span>
                </div>

                <div class="stat-box">
                    <h3>25+</h3>
                    <span>Years Of Experience</span>
                </div>

            </div>

        </div>

    </div>

</section>




<section class="new-add-faq-wrapper" id="faq">

    <div class="container">

        <div class="new-add-faq-wrapper-heading">
            <span class="new-add-faq-wrapper-subtitle">FAQs</span>
            <h2>Frequently Asked Questions</h2>
            <p>Find answers to the most commonly asked questions about our Data Analytics Course.</p>
        </div>

        <div class="new-add-faq-wrapper-accordion" id="newFaqAccordion">

            <!-- FAQ 1 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link" data-toggle="collapse" data-target="#faqOne">
                        How long is the program?
                    </button>
                </div>

                <div id="faqOne" class="collapse show" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        This is a <strong>6-month</strong>, phase-wise program covering Excel, SQL, Python, Power BI, Tableau, a capstone project and interview preparation.
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqTwo">
                        Is coding required?
                    </button>
                </div>

                <div id="faqTwo" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        Yes. You'll learn Python (Pandas, NumPy) for data analysis along with Excel, SQL and BI tools. No prior programming experience is required.
                    </div>
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqThree">
                        Can non-commerce students join?
                    </button>
                </div>

                <div id="faqThree" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        Yes. Students from Commerce, Science, Arts or Engineering backgrounds can enroll.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqFour">
                        Is placement guaranteed?
                    </button>
                </div>

                <div id="faqFour" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        ICA provides placement assistance including resume building, mock interviews and employer connections. Final selection depends on your interview performance.
                    </div>
                </div>
            </div>

            <!-- FAQ 5 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqFive">
                        What salary can I expect?
                    </button>
                </div>

                <div id="faqFive" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        Salary depends on the company, city, role and your interview performance. ICA does not guarantee a fixed salary package.
                    </div>
                </div>
            </div>

            <!-- FAQ 6 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqSix">
                        Will I receive a certificate?
                    </button>
                </div>

                <div id="faqSix" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        Yes. You will receive a course completion certificate after successfully completing the course and assessments.
                    </div>
                </div>
            </div>

            <!-- FAQ 7 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqSeven">
                        Is this course available online?
                    </button>
                </div>

                <div id="faqSeven" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        Yes. You can choose Classroom or Live Online batches with the same curriculum, projects and placement support.
                    </div>
                </div>
            </div>

            <!-- FAQ 8 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqEight">
                        Do I need a laptop or prior software experience?
                    </button>
                </div>

                <div id="faqEight" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        A laptop is recommended for practice. No previous software knowledge is required because every module starts from the basics.
                    </div>
                </div>
            </div>

            <!-- FAQ 9 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqNine">
                        Is EMI available?
                    </button>
                </div>

                <div id="faqNine" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        Yes. No-cost EMI options are available. Please contact our admission counsellor for current offers.
                    </div>
                </div>
            </div>

            <!-- FAQ 10 -->
            <div class="card">
                <div class="card-header">
                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#faqTen">
                        How is this different from YouTube or Coursera?
                    </button>
                </div>

                <div id="faqTen" class="collapse" data-parent="#newFaqAccordion">
                    <div class="card-body">
                        This program includes live faculty sessions, real business projects, capstone projects, resume building, mock interviews and placement assistance—going beyond self-paced video learning.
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
                <p>© Copyright 2026 by icajobguarantee</p>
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
<script src="{{ url('/assets/frontend/data-analytics-courses/js/main.js') }}"></script>
<script src="{{ url('/assets/js/ad-script.js') }}"></script>
</body>
</html>