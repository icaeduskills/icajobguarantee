@extends('layouts.main')

    @section('content')

<body>

<div class="aex-lp">





<!-- ================= SITE HEADER ================= -->

<!-- <header class="aex-site-header">

  <div class="aex-util-bar">

    <div class="aex-wrap">

      <div class="aex-util-left">

        <a href="mailto:info@icajobguarantee.com">✉ info@icajobguarantee.com</a>

        <a href="https://www.icajobguarantee.com/contact-us">☎ Call Us</a>

      </div>

      <div class="aex-util-right">

        <a href="https://franchise.icajobguarantee.com">Franchise</a>

        <a href="https://www.skillvarsity.in">University</a>

      </div>

    </div>

  </div>



  <nav class="aex-mainnav" id="mainnav" aria-label="Primary">

    <div class="aex-wrap">

      <a class="aex-nav-logo" href="https://www.icajobguarantee.com" aria-label="ICA Edu Skills home">

        <img src="https://www.icajobguarantee.com/assets/images/logo.png" alt="ICA Edu Skills">

      </a>



      <ul class="aex-nav-links" id="navLinks">

        <li class="aex-has-dd">

          <a href="https://www.icajobguarantee.com/courses">Courses <span class="aex-caret"></span></a>

          <ul class="aex-dd-menu">

            <li><a href="https://www.icajobguarantee.com/category/accounting-courses">Accounting Courses</a></li>

            <li><a href="https://www.icajobguarantee.com/category/data-science-courses">Data Analytics Courses</a></li>

            <li><a href="https://www.icajobguarantee.com/category/financial-market-courses">Finance Courses</a></li>

            <li><a href="https://www.icajobguarantee.com/category/skill-development-courses">Skill Development Courses</a></li>

            <li><a class="aex-dd-featured" href="https://www.icajobguarantee.com/courses/advanced-excel-course">★ Advanced Excel Course</a></li>

          </ul>

        </li>

        <li><a href="https://www.icajobguarantee.com/centers">Centers</a></li>

        <li><a href="https://www.icajobguarantee.com/bba-in-finance-and-accounting">Degree Course</a></li>

        <li><a href="https://www.icajobguarantee.com/placements">Placements</a></li>

        <li><a href="https://www.icajobguarantee.com/education">Education</a></li>

        <li><a href="https://franchise.icajobguarantee.com">Franchise</a></li>

        <li><a href="https://www.skillvarsity.in">University</a></li>

      </ul>



      <div class="aex-nav-right">

        <a class="aex-nav-phone" href="tel:+918450006000">+91 8450006000</a>

        <a href="#apply" class="aex-btn aex-btn-amber aex-btn-small">Enroll Now</a>

        <button class="aex-nav-toggle" id="navToggle" aria-label="Open menu" aria-expanded="false">

          <span></span><span></span><span></span>

        </button>

      </div>

    </div>

  </nav>

  <div class="aex-nav-spacer" id="navSpacer"></div>

</header> -->

<div class="course-hero-banner"	style="background-image: url({{ url('assets/images/excel-banner-images.webp') }});">
  <div class="container">
    <div class="row align-items-center justify-content-between">
        <div class="col-lg-6">
            <h1>Advance Excel Course <span>with NSDC Certification</span></h1>
            <p>The Advanced Excel Course is an NSDC-certified program covering formulas, pivot tables, dashboards, and financial modelling, with 90% hands-on training from day one. Graduates receive an industry-recognised certification trusted by employers across India.</p>
            <ul>
            <li>21,043 students trained</li>
            <li>19,339 course ratings</li>
            <li>12 days · 18 hours</li>
            <li>NSDC certified</li>
            </ul>
        </div>
        <div class="col-lg-5 col-md-7">

            <div class="highlighted-content-wrapper text-center">

            <div class="ad_banner_form_wrapeer bg-white mb-2" >

                <div class="register-fomr-title text-center">

                    <h3 class="bold-font mb-4" style="font-size: 23px!important;">Book Your Free Counselling Session </h3>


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

<section class="section-level-wrapper">
    <div class="container">
        <div class="row">

            <!-- Eligibility -->
            <div class="col-lg-3 col-md-6">
                <div class="level-fact-item">
                    <div class="level-fact-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="level-fact-content">
                        <span>Eligibility</span>
                        <strong>12th Pass / Graduate</strong>
                    </div>
                </div>
            </div>

            <!-- Level -->
            <div class="col-lg-3 col-md-6">
                <div class="level-fact-item">
                    <div class="level-fact-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="level-fact-content">
                        <span>Level</span>
                        <strong>Intermediate → Advanced</strong>
                    </div>
                </div>
            </div>

            <!-- Delivery Mode -->
            <div class="col-lg-3 col-md-6">
                <div class="level-fact-item">
                    <div class="level-fact-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <div class="level-fact-content">
                        <span>Delivery Mode</span>
                        <strong>Classroom / Online / Hybrid</strong>
                    </div>
                </div>
            </div>

            <!-- Format -->
            <div class="col-lg-3 col-md-6">
                <div class="level-fact-item">
                    <div class="level-fact-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="level-fact-content">
                        <span>Format</span>
                        <strong>12 Lectures + Doubt Clearing</strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>




<section class="section-objectives-wrapper">
    <div class="container">

        <div class="objectives-wrapper">

            <!-- Section Heading -->
            <div class="objectives-head">

                <span class="objectives-eyebrow">
                    Course Objectives
                </span>

                <h2>
                    What this course is actually for
                </h2>

                <p>
                    The Advanced Excel Course is built around outcomes, not features.
                    By the end of this advanced excel program you can do the following
                    on real datasets — not textbook samples.
                </p>

            </div>

            <!-- Objectives Box -->
            <div class="objectives-content">

                <div class="objectives-tag">
                    <i class="fas fa-bookmark"></i>
                    NAMED RANGE = CareerReadySkills
                </div>

                <ul class="objectives-list">

                    <li>
                        <span class="objective-icon">
                            <i class="fas fa-check"></i>
                        </span>
                        <span>
                            Apply advanced formulas and functions without looking
                            each one up mid-task
                        </span>
                    </li>

                    <li>
                        <span class="objective-icon">
                            <i class="fas fa-check"></i>
                        </span>
                        <span>
                            Build and read PivotTables and PivotCharts the way
                            an analyst does
                        </span>
                    </li>

                    <li>
                        <span class="objective-icon">
                            <i class="fas fa-check"></i>
                        </span>
                        <span>
                            Automate repetitive spreadsheet work instead of
                            repeating it by hand
                        </span>
                    </li>

                    <li>
                        <span class="objective-icon">
                            <i class="fas fa-check"></i>
                        </span>
                        <span>
                            Apply every skill to real, messy datasets — not
                            textbook examples
                        </span>
                    </li>

                    <li>
                        <span class="objective-icon">
                            <i class="fas fa-check"></i>
                        </span>
                        <span>
                            Make the call on decisions backed by your own
                            analysis, not guesswork
                        </span>
                    </li>

                </ul>

            </div>

        </div>

    </div>
</section>




<section class="section-audience-wrapper">
    <div class="container">

        <!-- Section Heading -->
        <div class="audience-heading">
            <span class="audience-eyebrow">
                Who this is for
            </span>

            <h2>
                Built for anyone who touches a spreadsheet at work
            </h2>
        </div>

        <!-- Audience Cards -->
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <div class="audience-card">
                    <span class="audience-number">01</span>

                    <div class="audience-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>

                    <h3>Students</h3>

                    <p>
                        Students entering the workforce
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="audience-card">
                    <span class="audience-number">02</span>

                    <div class="audience-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>

                    <h3>Business Professionals</h3>

                    <p>
                        Business professionals
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="audience-card">
                    <span class="audience-number">03</span>

                    <div class="audience-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>

                    <h3>Marketing & Finance</h3>

                    <p>
                        Marketing & finance professionals
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="audience-card">
                    <span class="audience-number">04</span>

                    <div class="audience-icon">
                        <i class="fas fa-tasks"></i>
                    </div>

                    <h3>Project Managers</h3>

                    <p>
                        Project managers
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="audience-card">
                    <span class="audience-number">05</span>

                    <div class="audience-icon">
                        <i class="fas fa-database"></i>
                    </div>

                    <h3>Data Analysts</h3>

                    <p>
                        Data analysts
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="audience-card">
                    <span class="audience-number">06</span>

                    <div class="audience-icon">
                        <i class="fas fa-user"></i>
                    </div>

                    <h3>Admin & Operations</h3>

                    <p>
                        Admin & operations staff
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>



<section class="section-modules-wrapper">
    <div class="container">

        <!-- Section Header -->
        <div class="modules-header">
            <div class="modules-header-left">
                <span class="modules-label">
                    <i class="fas fa-table"></i>
                    Advanced Excel Syllabus
                </span>

                <h2>What you'll master, cell by cell</h2>
            </div>

            <div class="modules-header-right">
                <p>
                    The full Advanced Excel Course syllabus runs across 12 modules.
                    Every module is labelled the way you'll reference it inside the
                    sheet — a coordinate, not just a number.
                </p>
            </div>
        </div>


        <!-- =================================
             GROUP A
        ================================== -->

        <div class="module-track">

            <div class="module-track-label">
                <div class="module-letter">A</div>

                <div class="module-label-text">
                    <span>Column A</span>
                    <strong>Excel Foundations</strong>
                </div>
            </div>

            <div class="module-track-content">

                <div class="module-row">

                    <div class="module-code">
                        A1
                    </div>

                    <div class="module-main">
                        <h3>Database Design</h3>
                        <p>
                            Normalization, primary/foreign keys and data validation
                            for large, messy datasets.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        A2
                    </div>

                    <div class="module-main">
                        <h3>Number & Conditional Formatting</h3>
                        <p>
                            Custom number formats and rule-based formatting to
                            surface trends and outliers.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        A3
                    </div>

                    <div class="module-main">
                        <h3>Cell Reference</h3>
                        <p>
                            Relative, absolute and mixed references, plus named
                            ranges done properly.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>

            </div>

        </div>


        <!-- =================================
             GROUP B
        ================================== -->

        <div class="module-track">

            <div class="module-track-label">
                <div class="module-letter">B</div>

                <div class="module-label-text">
                    <span>Column B</span>
                    <strong>Formula & Function Expertise</strong>
                </div>
            </div>

            <div class="module-track-content">

                <div class="module-row">

                    <div class="module-code">
                        B1
                    </div>

                    <div class="module-main">
                        <h3>Lookup & Reference Functions</h3>
                        <p>
                            VLOOKUP, XLOOKUP, MATCH and INDEX to pull the right
                            data, every time.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        B2
                    </div>

                    <div class="module-main">
                        <h3>Logical Functions & Formatting</h3>
                        <p>
                            IF, AND, OR and nested formulas paired with formatting
                            that reacts to them.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        B3
                    </div>

                    <div class="module-main">
                        <h3>Financial Functions</h3>
                        <p>
                            PV, FV, PMT and IRR for loan schedules, investments
                            and return calculations.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>

            </div>

        </div>


        <!-- =================================
             GROUP C
        ================================== -->

        <div class="module-track">

            <div class="module-track-label">
                <div class="module-letter">C</div>

                <div class="module-label-text">
                    <span>Column C</span>
                    <strong>Data Analysis & Visualization</strong>
                </div>
            </div>

            <div class="module-track-content">

                <div class="module-row">

                    <div class="module-code">
                        C1
                    </div>

                    <div class="module-main">
                        <h3>Sort & Filter</h3>
                        <p>
                            Advanced filters that extract exactly the slice of
                            data you need, fast.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        C2
                    </div>

                    <div class="module-main">
                        <h3>Pivot Table & Pivot Chart</h3>
                        <p>
                            Summarize and group large datasets, then visualize
                            findings instantly.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>

            </div>

        </div>


        <!-- =================================
             GROUP D
        ================================== -->

        <div class="module-track">

            <div class="module-track-label">
                <div class="module-letter">D</div>

                <div class="module-label-text">
                    <span>Column D</span>
                    <strong>Advanced Skills & Applications</strong>
                </div>
            </div>

            <div class="module-track-content">

                <div class="module-row">

                    <div class="module-code">
                        D1
                    </div>

                    <div class="module-main">
                        <h3>Protection</h3>
                        <p>
                            Password and range-level protection to keep sensitive
                            sheets intact.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        D2
                    </div>

                    <div class="module-main">
                        <h3>Project on Excel</h3>
                        <p>
                            Gantt charts and resource tracking — Excel as a
                            lightweight project tool.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        D3
                    </div>

                    <div class="module-main">
                        <h3>Mail Merge</h3>
                        <p>
                            Automate personalized documents and email campaigns
                            from a single sheet.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>


                <div class="module-row">

                    <div class="module-code">
                        D4
                    </div>

                    <div class="module-main">
                        <h3>Google Drive</h3>
                        <p>
                            Cloud collaboration — access, edit and share workbooks
                            from anywhere.
                        </p>
                    </div>

                    <div class="module-duration">
                        <i class="far fa-clock"></i>
                        1.5 Hrs
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>



<!-- ================= SEE IT IN ACTION (custom screenshots) ================= -->

<section class="excel-action-section" id="inaction">

    <div class="container">

        <!-- Section Heading -->
        <div class="excel-section-heading">

            <span class="excel-eyebrow">
                See it in action
            </span>

            <h2>
                What each skill actually looks like on screen
            </h2>

            <p>Dashboards, pivot tables and financial models built during the Advanced Excel Course; see exactly what you'll create.</p>

        </div>


        <div class="row excel-gallery">


            <!-- =========================================
                 1. XLOOKUP
            ========================================== -->
            <div class="col-lg-6 col-md-6 mb-4">

                <div class="excel-window">

                    <div class="excel-titlebar">
                        <span class="excel-window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                        Employee_Lookup.xlsx
                    </div>


                    <div class="excel-ribbon">

                        <span class="excel-ribbon-active">Formulas</span>
                        <span>Data</span>
                        <span>Insert</span>
                        <span>Review</span>

                    </div>


                    <div class="excel-formula-bar">

                        <span class="excel-name-box">F2</span>

                        <span class="excel-fx">fx</span>

                        <span class="excel-formula">
                            =XLOOKUP(E2,A2:A9,C2:C9)
                        </span>

                    </div>


                    <div class="excel-sheet-body">

                        <div class="table-responsive">

                            <table class="excel-table">

                                <tr>
                                    <th></th>
                                    <th>A · ID</th>
                                    <th>B · Name</th>
                                    <th>C · Dept</th>
                                    <th>E · Search</th>
                                    <th>F · Result</th>
                                </tr>

                                <tr>
                                    <td>1</td>
                                    <td>EMP-104</td>
                                    <td>R. Nair</td>
                                    <td>Finance</td>

                                    <td rowspan="2">
                                        EMP-107
                                    </td>

                                    <td rowspan="2" class="excel-highlight">
                                        Ops
                                    </td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>EMP-107</td>
                                    <td>S. Iyer</td>
                                    <td>Ops</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>EMP-111</td>
                                    <td>A. Ghosh</td>
                                    <td>Sales</td>
                                    <td></td>
                                    <td></td>
                                </tr>

                            </table>

                        </div>

                    </div>


                    <div class="excel-caption">

                        <strong>
                            B1 · Lookup &amp; Reference Functions
                        </strong>

                        — one XLOOKUP formula replaces a manual search across the sheet.

                    </div>

                </div>

            </div>



            <!-- =========================================
                 2. CONDITIONAL FORMATTING
            ========================================== -->
            <div class="col-lg-6 col-md-6 mb-4">

                <div class="excel-window">

                    <div class="excel-titlebar">

                        <span class="excel-window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>

                        Sales_Performance.xlsx

                    </div>


                    <div class="excel-ribbon">

                        <span class="excel-ribbon-active">Home</span>
                        <span>Insert</span>
                        <span>Data</span>
                        <span>Review</span>

                    </div>


                    <div class="excel-formula-bar">

                        <span class="excel-name-box">D3</span>

                        <span class="excel-fx">fx</span>

                        <span class="excel-formula">
                            Conditional Formatting → Color Scale
                        </span>

                    </div>


                    <div class="excel-sheet-body">

                        <div class="table-responsive">

                            <table class="excel-table">

                                <tr>
                                    <th></th>
                                    <th>Region</th>
                                    <th>Target %</th>
                                </tr>

                                <tr>
                                    <td>1</td>
                                    <td>North</td>

                                    <td>
                                        <div class="excel-performance excel-low">
                                            61%
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>West</td>

                                    <td>
                                        <div class="excel-performance excel-medium">
                                            84%
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>South</td>

                                    <td>
                                        <div class="excel-performance excel-high">
                                            112%
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>East</td>

                                    <td>
                                        <div class="excel-performance excel-good">
                                            96%
                                        </div>
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>


                    <div class="excel-caption">

                        <strong>
                            A2 · Number &amp; Conditional Formatting
                        </strong>

                        — a color scale turns a column of numbers into an instant read.

                    </div>

                </div>

            </div>



            <!-- =========================================
                 3. PIVOT TABLE + CHART
            ========================================== -->
            <div class="col-lg-6 col-md-6 mb-4">

                <div class="excel-window">

                    <div class="excel-titlebar">

                        <span class="excel-window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>

                        Regional_Summary.xlsx

                    </div>


                    <div class="excel-ribbon">

                        <span class="excel-ribbon-active">Insert</span>
                        <span>PivotTable Analyze</span>
                        <span>Design</span>

                    </div>


                    <div class="excel-formula-bar">

                        <span class="excel-name-box">B14</span>

                        <span class="excel-fx">fx</span>

                        <span class="excel-formula">
                            Sum of Units (PivotTable field)
                        </span>

                    </div>


                    <div class="excel-sheet-body">

                        <div class="row no-gutters align-items-end">

                            <div class="col-6 pr-2">

                                <table class="excel-table">

                                    <tr>
                                        <th>Region</th>
                                        <th>Sum of Units</th>
                                    </tr>

                                    <tr>
                                        <td>Kolkata</td>
                                        <td class="excel-highlight">
                                            4,120
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>Delhi</td>
                                        <td>3,640</td>
                                    </tr>

                                    <tr>
                                        <td>Mumbai</td>
                                        <td>3,980</td>
                                    </tr>

                                    <tr>
                                        <td>Chennai</td>
                                        <td>2,910</td>
                                    </tr>

                                </table>

                            </div>


                            <div class="col-6 pl-2">

                                <div class="excel-mini-chart">

                                    <div style="height:82%;"></div>
                                    <div style="height:70%;"></div>
                                    <div style="height:78%;"></div>
                                    <div style="height:56%;"></div>

                                </div>

                            </div>

                        </div>

                    </div>


                    <div class="excel-caption">

                        <strong>
                            C2 · Pivot Table &amp; Pivot Chart
                        </strong>

                        — raw rows become a grouped summary and a chart in a few clicks.

                    </div>

                </div>

            </div>



            <!-- =========================================
                 4. FINANCIAL FUNCTIONS
            ========================================== -->
            <div class="col-lg-6 col-md-6 mb-4">

                <div class="excel-window">

                    <div class="excel-titlebar">

                        <span class="excel-window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>

                        Loan_Calculator.xlsx

                    </div>


                    <div class="excel-ribbon">

                        <span class="excel-ribbon-active">Formulas</span>
                        <span>Data</span>
                        <span>Review</span>

                    </div>


                    <div class="excel-formula-bar">

                        <span class="excel-name-box">B5</span>

                        <span class="excel-fx">fx</span>

                        <span class="excel-formula">
                            =PMT(B2/12,B3*12,B4)
                        </span>

                    </div>


                    <div class="excel-sheet-body">

                        <table class="excel-table">

                            <tr>
                                <td>Annual Rate</td>
                                <td class="excel-amber-highlight">
                                    8.5%
                                </td>
                            </tr>

                            <tr>
                                <td>Term (Years)</td>
                                <td class="excel-amber-highlight">
                                    5
                                </td>
                            </tr>

                            <tr>
                                <td>Principal</td>
                                <td class="excel-amber-highlight">
                                    2,50,000
                                </td>
                            </tr>

                            <tr>
                                <td>Monthly Payment</td>
                                <td class="excel-highlight">
                                    =PMT() result
                                </td>
                            </tr>

                        </table>

                    </div>


                    <div class="excel-caption">

                        <strong>
                            B3 · Financial Functions
                        </strong>

                        — PMT, PV, FV and IRR turn raw inputs into a working model.

                    </div>

                </div>

            </div>



            <!-- =========================================
                 5. GANTT / PROJECT
            ========================================== -->
            <div class="col-lg-6 col-md-6 mb-4">

                <div class="excel-window">

                    <div class="excel-titlebar">

                        <span class="excel-window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>

                        Launch_Plan.xlsx

                    </div>


                    <div class="excel-ribbon">

                        <span class="excel-ribbon-active">Home</span>
                        <span>Insert</span>
                        <span>View</span>

                    </div>


                    <div class="excel-formula-bar">

                        <span class="excel-name-box">A1</span>

                        <span class="excel-fx">fx</span>

                        <span class="excel-formula">
                            Conditional bar fill by task duration
                        </span>

                    </div>


                    <div class="excel-sheet-body">

                        <div class="excel-gantt">

                            <div class="excel-gantt-row">

                                <span class="excel-gantt-label">
                                    Research
                                </span>

                                <span class="excel-gantt-cell excel-gantt-active"></span>
                                <span class="excel-gantt-cell excel-gantt-active"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>

                            </div>


                            <div class="excel-gantt-row">

                                <span class="excel-gantt-label">
                                    Design
                                </span>

                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell excel-gantt-amber"></span>
                                <span class="excel-gantt-cell excel-gantt-amber"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>

                            </div>


                            <div class="excel-gantt-row">

                                <span class="excel-gantt-label">
                                    Build
                                </span>

                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell excel-gantt-active"></span>
                                <span class="excel-gantt-cell excel-gantt-active"></span>
                                <span class="excel-gantt-cell excel-gantt-active"></span>
                                <span class="excel-gantt-cell"></span>

                            </div>


                            <div class="excel-gantt-row">

                                <span class="excel-gantt-label">
                                    Launch
                                </span>

                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell"></span>
                                <span class="excel-gantt-cell excel-gantt-amber"></span>
                                <span class="excel-gantt-cell excel-gantt-amber"></span>

                            </div>

                        </div>

                    </div>


                    <div class="excel-caption">

                        <strong>
                            D2 · Project on Excel
                        </strong>

                        — a Gantt chart built entirely from formatted cells, no add-in required.

                    </div>

                </div>

            </div>



            <!-- =========================================
                 6. PROTECTION
            ========================================== -->
            <div class="col-lg-6 col-md-6 mb-4">

                <div class="excel-window">

                    <div class="excel-titlebar">

                        <span class="excel-window-dots">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>

                        Client_Master.xlsx

                    </div>


                    <div class="excel-ribbon">

                        <span class="excel-ribbon-active">Review</span>
                        <span>Home</span>
                        <span>Data</span>

                    </div>


                    <div class="excel-formula-bar">

                        <span class="excel-name-box">
                            Sheet1
                        </span>

                        <span class="excel-fx">
                            fx
                        </span>

                        <span class="excel-formula">
                            Review → Protect Sheet
                        </span>

                    </div>


                    <div class="excel-sheet-body excel-protection-area">

                        <table class="excel-table excel-blurred-table">

                            <tr>
                                <th>A</th>
                                <th>B</th>
                                <th>C</th>
                            </tr>

                            <tr>
                                <td>Client</td>
                                <td>Region</td>
                                <td>Status</td>
                            </tr>

                            <tr>
                                <td>Client</td>
                                <td>Region</td>
                                <td>Status</td>
                            </tr>

                        </table>


                        <div class="excel-protection-modal">

                            <h5>

                                <span class="excel-lock-icon">

                                    <svg width="14"
                                         height="14"
                                         viewBox="0 0 14 14">

                                        <rect x="3"
                                              y="6"
                                              width="8"
                                              height="6"
                                              rx="1"
                                              fill="#393185"/>

                                        <path d="M4.5 6V4.2a2.5 2.5 0 015 0V6"
                                              stroke="#393185"
                                              stroke-width="1.3"
                                              fill="none"/>

                                    </svg>

                                </span>

                                Protect Sheet

                            </h5>


                            <div class="excel-password-dots">

                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>
                                <span></span>

                            </div>


                            <a href="javascript:void(0);"
                               class="excel-protection-btn">

                                Apply Protection

                            </a>

                        </div>

                    </div>


                    <div class="excel-caption">

                        <strong>
                            D1 · Protection
                        </strong>

                        — password and range-level permissions keep sensitive sheets locked down.

                    </div>

                </div>

            </div>


        </div>

    </div>

</section>






<!-- <section id="inaction">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">See it in action</span>

      <h2>What each skill actually looks like on screen</h2>

      <p>Mocked‑up panels standing in for real in‑course screenshots — same idea, ready to be swapped for the real thing from an actual student project.</p>

    </div>



    <div class="aex-gallery">

      <div class="aex-xl-window">

        <div class="aex-xl-titlebar"><span class="aex-xl-dots"><span></span><span></span><span></span></span> Employee_Lookup.xlsx</div>

        <div class="aex-xl-ribbon"><span class="aex-on">Formulas</span><span>Data</span><span>Insert</span><span>Review</span></div>

        <div class="aex-xl-formulabar"><span class="aex-nb">F2</span><span class="aex-mono">fx</span><span class="aex-formula">=XLOOKUP(E2,A2:A9,C2:C9)</span></div>

        <div class="aex-xl-body">

          <table class="aex-xl-table">

            <tr><th></th><th>A · ID</th><th>B · Name</th><th>C · Dept</th><th>E · Search</th><th>F · Result</th></tr>

            <tr><td>1</td><td>EMP‑104</td><td>R. Nair</td><td>Finance</td><td rowspan="2">EMP‑107</td><td rowspan="2" class="aex-hl">Ops</td></tr>

            <tr><td>2</td><td>EMP‑107</td><td>S. Iyer</td><td>Ops</td></tr>

            <tr><td>3</td><td>EMP‑111</td><td>A. Ghosh</td><td>Sales</td><td></td><td></td></tr>

          </table>

        </div>

        <div class="aex-xl-caption"><b>B1 · Lookup & Reference Functions</b> — one XLOOKUP formula replaces a manual search across the sheet.</div>

      </div>


      <div class="aex-xl-window">

        <div class="aex-xl-titlebar"><span class="aex-xl-dots"><span></span><span></span><span></span></span> Sales_Performance.xlsx</div>

        <div class="aex-xl-ribbon"><span class="aex-on">Home</span><span>Insert</span><span>Data</span><span>Review</span></div>

        <div class="aex-xl-formulabar"><span class="aex-nb">D3</span><span class="aex-mono">fx</span><span class="aex-formula">Conditional Formatting → Color Scale</span></div>

        <div class="aex-xl-body">

          <table class="aex-xl-table" style="margin-bottom:8px;">

            <tr><th></th><th>Region</th><th>Target %</th></tr>

            <tr><td>1</td><td>North</td><td><div class="aex-xl-cf-bar" style="background:#C6553B;color:#fff;text-align:center;font-size:.68rem;line-height:20px;">61%</div></td></tr>

            <tr><td>2</td><td>West</td><td><div class="aex-xl-cf-bar" style="background:#E2A63B;color:#3a2a05;text-align:center;font-size:.68rem;line-height:20px;">84%</div></td></tr>

            <tr><td>3</td><td>South</td><td><div class="aex-xl-cf-bar" style="background:#1C6B44;color:#fff;text-align:center;font-size:.68rem;line-height:20px;">112%</div></td></tr>

            <tr><td>4</td><td>East</td><td><div class="aex-xl-cf-bar" style="background:#7FAE6B;color:#12240b;text-align:center;font-size:.68rem;line-height:20px;">96%</div></td></tr>

          </table>

        </div>

        <div class="aex-xl-caption"><b>A2 · Number & Conditional Formatting</b> — a color scale turns a column of numbers into an instant read.</div>

      </div>



      <div class="aex-xl-window">

        <div class="aex-xl-titlebar"><span class="aex-xl-dots"><span></span><span></span><span></span></span> Regional_Summary.xlsx</div>

        <div class="aex-xl-ribbon"><span class="aex-on">Insert</span><span>PivotTable Analyze</span><span>Design</span></div>

        <div class="aex-xl-formulabar"><span class="aex-nb">B14</span><span class="aex-mono">fx</span><span class="aex-formula">Sum of Units (PivotTable field)</span></div>

        <div class="aex-xl-body" style="display:flex;gap:12px;">

          <table class="aex-xl-table" style="flex:1;">

            <tr><th>Region</th><th>Sum of Units</th></tr>

            <tr><td>Kolkata</td><td class="aex-hl">4,120</td></tr>

            <tr><td>Delhi</td><td>3,640</td></tr>

            <tr><td>Mumbai</td><td>3,980</td></tr>

            <tr><td>Chennai</td><td>2,910</td></tr>

          </table>

          <div class="aex-xl-minichart" style="flex:1;">

            <div style="height:82%;"></div><div style="height:70%;"></div><div style="height:78%;"></div><div style="height:56%;"></div>

          </div>

        </div>

        <div class="aex-xl-caption"><b>C2 · Pivot Table & Pivot Chart</b> — raw rows become a grouped summary and a chart in a few clicks.</div>

      </div>




      <div class="aex-xl-window">

        <div class="aex-xl-titlebar"><span class="aex-xl-dots"><span></span><span></span><span></span></span> Loan_Calculator.xlsx</div>

        <div class="aex-xl-ribbon"><span class="aex-on">Formulas</span><span>Data</span><span>Review</span></div>

        <div class="aex-xl-formulabar"><span class="aex-nb">B5</span><span class="aex-mono">fx</span><span class="aex-formula">=PMT(B2/12,B3*12,B4)</span></div>

        <div class="aex-xl-body">

          <table class="aex-xl-table">

            <tr><td>Annual Rate</td><td class="aex-amberhl">8.5%</td></tr>

            <tr><td>Term (Years)</td><td class="aex-amberhl">5</td></tr>

            <tr><td>Principal</td><td class="aex-amberhl">2,50,000</td></tr>

            <tr><td>Monthly Payment</td><td class="aex-hl">=PMT() result</td></tr>

          </table>

        </div>

        <div class="aex-xl-caption"><b>B3 · Financial Functions</b> — PMT, PV, FV and IRR turn raw inputs into a working model.</div>

      </div>




      <div class="aex-xl-window">

        <div class="aex-xl-titlebar"><span class="aex-xl-dots"><span></span><span></span><span></span></span> Launch_Plan.xlsx</div>

        <div class="aex-xl-ribbon"><span class="aex-on">Home</span><span>Insert</span><span>View</span></div>

        <div class="aex-xl-formulabar"><span class="aex-nb">A1</span><span class="aex-mono">fx</span><span class="aex-formula">Conditional bar fill by task duration</span></div>

        <div class="aex-xl-body">

          <div class="aex-xl-gantt-row"><span class="aex-lbl">Research</span><div class="aex-xl-gantt-cell aex-bar"></div><div class="aex-xl-gantt-cell aex-bar"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div></div>

          <div class="aex-xl-gantt-row"><span class="aex-lbl">Design</span><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell aex-bar aex-amber"></div><div class="aex-xl-gantt-cell aex-bar aex-amber"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div></div>

          <div class="aex-xl-gantt-row"><span class="aex-lbl">Build</span><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell aex-bar"></div><div class="aex-xl-gantt-cell aex-bar"></div><div class="aex-xl-gantt-cell aex-bar"></div><div class="aex-xl-gantt-cell"></div></div>

          <div class="aex-xl-gantt-row"><span class="aex-lbl">Launch</span><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell"></div><div class="aex-xl-gantt-cell aex-bar aex-amber"></div><div class="aex-xl-gantt-cell aex-bar aex-amber"></div></div>

        </div>

        <div class="aex-xl-caption"><b>D2 · Project on Excel</b> — a Gantt chart built entirely from formatted cells, no add‑in required.</div>

      </div>



      <div class="aex-xl-window">

        <div class="aex-xl-titlebar"><span class="aex-xl-dots"><span></span><span></span><span></span></span> Client_Master.xlsx</div>

        <div class="aex-xl-ribbon"><span class="aex-on">Review</span><span>Home</span><span>Data</span></div>

        <div class="aex-xl-formulabar"><span class="aex-nb">Sheet1</span><span class="aex-mono">fx</span><span class="aex-formula">Review → Protect Sheet</span></div>

        <div class="aex-xl-body aex-xl-modal">

          <table class="aex-xl-table aex-xl-modal-bg">

            <tr><th>A</th><th>B</th><th>C</th></tr>

            <tr><td>Client</td><td>Region</td><td>Status</td></tr>

            <tr><td>Client</td><td>Region</td><td>Status</td></tr>

          </table>

          <div class="aex-xl-modal-box">

            <h5>

              <svg width="14" height="14" viewBox="0 0 14 14"><rect x="3" y="6" width="8" height="6" rx="1" fill="#393185"/><path d="M4.5 6V4.2a2.5 2.5 0 015 0V6" stroke="#393185" stroke-width="1.3" fill="none"/></svg>

              Protect Sheet

            </h5>

            <div class="aex-xl-pw"><span></span><span></span><span></span><span></span><span></span><span></span></div>

            <a class="aex-btn aex-btn-amber aex-btn-small" style="pointer-events:none;">Apply Protection</a>

          </div>

        </div>

        <div class="aex-xl-caption"><b>D1 · Protection</b> — password and range‑level permissions keep sensitive sheets locked down.</div>

      </div>



    </div>

  </div>

</section> -->





<section class="section-cta-wrapper">
    <div class="container">

        <div class="cta-box">

            <!-- Decorative Elements -->
            <div class="cta-grid"></div>
            <div class="cta-circle cta-circle-one"></div>
            <div class="cta-circle cta-circle-two"></div>

            <div class="row align-items-center position-relative">

                <!-- Content -->
                <div class="col-lg-8">
                    <div class="cta-content">

                        <span class="cta-label">
                            <i class="fas fa-bolt"></i>
                            Start Your Excel Journey
                        </span>

                        <h2>
                            Like what you see?
                            <span>Reserve your seat.</span>
                        </h2>

                        <p>
                            Batches for the Advanced Excel Course are forming now
                            across classroom, online and hybrid formats. Fill the
                            form and an advisor will call you back.
                        </p>

                        

                    </div>
                </div>

                <!-- Button -->
                <div class="col-lg-4">
                    <div class="cta-action">

                        <a href="#banner_lead_capture_form" class="cta-button">
                            <span>
                                Book Your Seat
                            </span>

                            <i class="fas fa-arrow-right"></i>
                        </a>

                        <small>
                            <i class="fas fa-phone-alt"></i>
                            Our advisor will contact you
                        </small>

                    </div>
                </div>

            </div>

        </div>

    </div>
</section>






<!-- <header class="aex-hero" id="home">

  <div class="aex-hero-chrome">

    <div class="aex-hero-ribbon">

      <span>Home</span><span>Insert</span><span>Page Layout</span><span>Formulas</span><span>Data</span><span>Review</span><span>View</span>

    </div>

    <div class="aex-hero-formulabar">

      <span class="aex-name-box">H14</span><span class="aex-fx">fx</span><span>=XLOOKUP(H2,CareerPath,SkillSet)</span>

    </div>

    <div class="aex-hero-grid" id="heroGrid"></div>

  </div>

  <div class="aex-hero-scrim"></div>

  <div class="aex-wrap aex-hero-content">

    <div class="aex-hero-inner">

      <div>

        <span class="aex-cell-badge aex-mono">COURSE ID · AEX‑12</span>

        <h1>Advanced Excel Course — Stop Fighting Excel, Start Running It</h1>

        <p class="aex-lede">This <strong>Advanced Excel Course</strong> is a 12‑day, NSDC‑certified advanced excel program that takes you from basic formulas to job‑ready dashboards, pivot tables and financial models — 90% hands‑on, from lecture one. Finish with an <strong>advanced excel certification</strong> employers recognise.</p>

        <div class="aex-hero-stats">

          <span class="aex-hero-stat"><b>21,043</b> students trained</span>

          <span class="aex-hero-stat"><b>19,339</b> course ratings</span>

          <span class="aex-hero-stat"><b>12 days</b> · 18 hours</span>

          <span class="aex-hero-stat"><b>NSDC</b> certified</span>

        </div>

        <div class="aex-hero-cta">

          <a href="#apply" class="aex-btn aex-btn-amber">Enroll This Course</a>

          <a href="#modules" class="aex-btn aex-btn-outline">See the Syllabus</a>

        </div>

        <p class="aex-hero-cta-note">Classroom · Online · Hybrid — weekend batches available for working professionals</p>

      </div>


      <div class="aex-lead-form" id="apply">

        <form id="leadForm" novalidate>

          <h3>Book your seat</h3>

          <p class="aex-lf-sub">Talk to a course advisor about batches, fees and the advanced excel certification.</p>

          <div class="aex-lf-field">

            <label for="lf-name">Name</label>

            <input type="text" id="lf-name" name="name" placeholder="Your full name" required autocomplete="name">

          </div>

          <div class="aex-lf-field">

            <label for="lf-phone">Phone number</label>

            <input type="tel" id="lf-phone" name="phone" placeholder="10‑digit mobile number" required autocomplete="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10">

          </div>

          <div class="aex-lf-field">

            <label for="lf-email">Email</label>

            <input type="email" id="lf-email" name="email" placeholder="you@example.com" required autocomplete="email">

          </div>

          <div class="aex-lf-field">

            <label for="lf-pin">Pin code</label>

            <input type="text" id="lf-pin" name="pincode" placeholder="6‑digit PIN" required inputmode="numeric" pattern="[0-9]{6}" maxlength="6">

          </div>

          <button type="submit" class="aex-btn aex-btn-amber">Get Course Details</button>

          <p class="aex-lf-consent">By submitting, you agree to be contacted by ICA Edu Skills about this excel course via call, SMS, WhatsApp or email.</p>

        </form>

        <div class="aex-lf-success" id="leadSuccess">

          <svg width="48" height="48" viewBox="0 0 48 48"><circle cx="24" cy="24" r="24" fill="#393185"/><path d="M14 24l7 7 14-14" stroke="#fff" stroke-width="3" fill="none"/></svg>

          <h3>Thank you!</h3>

          <p>Your details are in. A course advisor will reach out shortly about the Advanced Excel Course.</p>

        </div>

      </div>

    </div>

  </div>

</header> -->



<!-- ================= QUICK FACTS ================= -->

<!-- <div class="aex-facts">

  <dl class="aex-wrap">

    <div><dt>Eligibility</dt><dd>12th Pass / Graduate</dd></div>

    <div><dt>Level</dt><dd>Intermediate → Advanced</dd></div>

    <div><dt>Delivery Mode</dt><dd>Classroom / Online / Hybrid</dd></div>

    <div><dt>Format</dt><dd>12 Lectures + Doubt Clearing</dd></div>

  </dl>

</div> -->



<!-- ================= OBJECTIVES ================= -->

<!-- <section id="objectives">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">Course objectives</span>

      <h2>What this course is actually for</h2>

      <p>The Advanced Excel Course is built around outcomes, not features. By the end of this advanced excel program you can do the following on real datasets — not textbook samples.</p>

    </div>

    <div class="aex-namedrange">

      <span class="aex-namedrange-tag">NAMED RANGE = CareerReadySkills</span>

      <ul class="aex-obj-list">

        <li><svg width="18" height="18" viewBox="0 0 18 18"><circle cx="9" cy="9" r="9" fill="#393185"/><path d="M5 9l2.5 2.5L13 6" stroke="#fff" stroke-width="1.6" fill="none"/></svg> Apply advanced formulas and functions without looking each one up mid‑task</li>

        <li><svg width="18" height="18" viewBox="0 0 18 18"><circle cx="9" cy="9" r="9" fill="#393185"/><path d="M5 9l2.5 2.5L13 6" stroke="#fff" stroke-width="1.6" fill="none"/></svg> Build and read PivotTables and PivotCharts the way an analyst does</li>

        <li><svg width="18" height="18" viewBox="0 0 18 18"><circle cx="9" cy="9" r="9" fill="#393185"/><path d="M5 9l2.5 2.5L13 6" stroke="#fff" stroke-width="1.6" fill="none"/></svg> Automate repetitive spreadsheet work instead of repeating it by hand</li>

        <li><svg width="18" height="18" viewBox="0 0 18 18"><circle cx="9" cy="9" r="9" fill="#393185"/><path d="M5 9l2.5 2.5L13 6" stroke="#fff" stroke-width="1.6" fill="none"/></svg> Apply every skill to real, messy datasets — not textbook examples</li>

        <li><svg width="18" height="18" viewBox="0 0 18 18"><circle cx="9" cy="9" r="9" fill="#393185"/><path d="M5 9l2.5 2.5L13 6" stroke="#fff" stroke-width="1.6" fill="none"/></svg> Make the call on decisions backed by your own analysis, not guesswork</li>

      </ul>

    </div>

  </div>

</section> -->



<!-- ================= AUDIENCE ================= -->

<!-- <section id="audience" style="padding-top:0;">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">Who this is for</span>

      <h2>Built for anyone who touches a spreadsheet at work</h2>

    </div>

    <div class="aex-chips">

      <span class="aex-chip">Students entering the workforce</span>

      <span class="aex-chip">Business professionals</span>

      <span class="aex-chip">Marketing & finance professionals</span>

      <span class="aex-chip">Project managers</span>

      <span class="aex-chip">Data analysts</span>

      <span class="aex-chip">Admin & operations staff</span>

    </div>

  </div>

</section> -->



<!-- ================= MODULES ================= -->

<!-- <section id="modules">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">Syllabus · 12 modules</span>

      <h2>What you'll master, cell by cell</h2>

      <p>The full Advanced Excel Course syllabus runs across 12 modules. Every module is labelled the way you'll reference it inside the sheet — a coordinate, not just a number.</p>

    </div>



    <div class="aex-group">

      <div class="aex-group-title">Column A · Excel Foundations</div>

      <div class="aex-module-grid">

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">A1</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Database Design</h4><p>Normalization, primary/foreign keys and data validation for large, messy datasets.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">A2</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Number & Conditional Formatting</h4><p>Custom number formats and rule‑based formatting to surface trends and outliers.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">A3</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Cell Reference</h4><p>Relative, absolute and mixed references, plus named ranges done properly.</p></div>

      </div>

    </div>



    <div class="aex-group">

      <div class="aex-group-title">Column B · Formula & Function Expertise</div>

      <div class="aex-module-grid">

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">B1</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Lookup & Reference Functions</h4><p>VLOOKUP, XLOOKUP, MATCH and INDEX to pull the right data, every time.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">B2</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Logical Functions & Formatting</h4><p>IF, AND, OR and nested formulas paired with formatting that reacts to them.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">B3</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Financial Functions</h4><p>PV, FV, PMT and IRR for loan schedules, investments and return calculations.</p></div>

      </div>

    </div>



    <div class="aex-group">

      <div class="aex-group-title">Column C · Data Analysis & Visualization</div>

      <div class="aex-module-grid">

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">C1</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Sort & Filter</h4><p>Advanced filters that extract exactly the slice of data you need, fast.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">C2</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Pivot Table & Pivot Chart</h4><p>Summarize and group large datasets, then visualize findings instantly.</p></div>

      </div>

    </div>



    <div class="aex-group">

      <div class="aex-group-title">Column D · Advanced Skills & Applications</div>

      <div class="aex-module-grid">

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">D1</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Protection</h4><p>Password and range‑level protection to keep sensitive sheets intact.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">D2</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Project on Excel</h4><p>Gantt charts and resource tracking — Excel as a lightweight project tool.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">D3</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Mail Merge</h4><p>Automate personalized documents and email campaigns from a single sheet.</p></div>

        <div class="aex-module-card"><div class="aex-module-top"><span class="aex-module-ref">D4</span><span class="aex-module-time">1.5 Hrs</span></div><h4>Google Drive (Beyond Excel)</h4><p>Cloud collaboration — access, edit and share workbooks from anywhere.</p></div>

      </div>

    </div>

  </div>

</section> -->




<!-- ================= MID CTA 1 ================= -->

<!-- <section class="aex-mid-cta">

  <div class="aex-wrap">

    <div>

      <h2>Like what you see? Reserve your seat.</h2>

      <p>Batches for the Advanced Excel Course are forming now across classroom, online and hybrid formats. Fill the form and an advisor will call you back.</p>

    </div>

    <a href="#apply" class="aex-btn aex-btn-amber">Book Your Seat</a>

  </div>

</section> -->



<!-- ================= HOW TRAINING WORKS ================= -->

<!-- <section id="how">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">How the training runs</span>

      <h2>Same order for every batch</h2>

      <p>This is a real sequence — each stage has to be completed before the next starts.</p>

    </div>

    <div class="aex-steps">

      <div class="aex-step"><div class="aex-num">01</div><h4>Up‑to‑date syllabus</h4><p>Modules amended to track current industry usage.</p></div>

      <div class="aex-step"><div class="aex-num">02</div><h4>Hands‑on projects</h4><p>Real‑life projects designed by industry experts.</p></div>

      <div class="aex-step"><div class="aex-num">03</div><h4>Doubt clearing</h4><p>Trainers and academia available throughout.</p></div>

      <div class="aex-step"><div class="aex-num">04</div><h4>Learnersmall App</h4><p>Assignments and quizzes to test each concept.</p></div>

      <div class="aex-step"><div class="aex-num">05</div><h4>Final exam</h4><p>Training closes with a proctored final assessment.</p></div>

      <div class="aex-step"><div class="aex-num">06</div><h4>Certification</h4><p>Certified Excel Professional — ICA Edu Skills & NSDC.</p></div>

    </div>

  </div>

</section> -->





<section class="section-training-wrapper">
    <div class="container">

        <!-- Section Heading -->
        <div class="training-heading">

            <span class="training-eyebrow">
                <i class="fas fa-route"></i>
                How the training runs
            </span>

            <h2>Same order for every batch</h2>

            <p>
                This is a real sequence — each stage has to be completed
                before the next starts.
            </p>

        </div>


        <!-- Training Timeline -->
        <div class="training-timeline">

            <!-- Step 01 -->
            <div class="training-step">
                <div class="step-number">
                    01
                </div>

                <div class="step-content">
                    <span class="step-label">
                        Step 01
                    </span>

                    <h3>Up-to-date syllabus</h3>

                    <p>
                        Modules amended to track current industry usage.
                    </p>
                </div>
            </div>


            <!-- Step 02 -->
            <div class="training-step">
                <div class="step-number">
                    02
                </div>

                <div class="step-content">
                    <span class="step-label">
                        Step 02
                    </span>

                    <h3>Hands-on projects</h3>

                    <p>
                        Real-life projects designed by industry experts.
                    </p>
                </div>
            </div>


            <!-- Step 03 -->
            <div class="training-step">
                <div class="step-number">
                    03
                </div>

                <div class="step-content">
                    <span class="step-label">
                        Step 03
                    </span>

                    <h3>Doubt clearing</h3>

                    <p>
                        Trainers and academia available throughout.
                    </p>
                </div>
            </div>


            <!-- Step 04 -->
            <div class="training-step">
                <div class="step-number">
                    04
                </div>

                <div class="step-content">
                    <span class="step-label">
                        Step 04
                    </span>

                    <h3>Learnersmall App</h3>

                    <p>
                        Assignments and quizzes to test each concept.
                    </p>
                </div>
            </div>


            <!-- Step 05 -->
            <div class="training-step">
                <div class="step-number">
                    05
                </div>

                <div class="step-content">
                    <span class="step-label">
                        Step 05
                    </span>

                    <h3>Final exam</h3>

                    <p>
                        Training closes with a proctored final assessment.
                    </p>
                </div>
            </div>


            <!-- Step 06 -->
            <div class="training-step">
                <div class="step-number">
                    06
                </div>

                <div class="step-content">
                    <span class="step-label">
                        Step 06
                    </span>

                    <h3>Certification</h3>

                    <p>
                        Certified Excel Professional — ICA Edu Skills & NSDC.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>




<!-- =========================================================
     COURSE CERTIFICATE SECTION
========================================================= -->

<section class="section-course-certificate-wrapper" id="certificate">

    <div class="container">

        <div class="row align-items-center">

            <!-- =============================================
                 LEFT CONTENT
            ============================================== -->

            <div class="col-lg-6 col-md-6">

                <div class="course-certificate-content">

                    <!-- Eyebrow -->
                    <div class="course-certificate-eyebrow">

                        <span class="course-certificate-eyebrow-line"></span>

                        <span>
                            Certification details
                        </span>

                    </div>


                    <!-- Heading -->
                    <h2 class="course-certificate-title mb-4">
                        A credential that names what you can actually do
                    </h2>


                    


                    <!-- Certification Details -->

                    <div class="course-certificate-details">

                        <!-- Certificate Title -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                Certificate title
                            </div>

                            <div class="course-certificate-detail-value">
                                Certified Advanced Excel Professional
                            </div>

                        </div>


                        <!-- Issued By -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                Issued by
                            </div>

                            <div class="course-certificate-detail-value">
                                ICA Edu Skills and the National Skill
                                Development Corporation (NSDC), jointly,
                                with both logos
                            </div>

                        </div>


                        <!-- How You Earn -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                How you earn it
                            </div>

                            <div class="course-certificate-detail-value">
                                Complete all 12 lectures and assignments,
                                then clear the final exam
                            </div>

                        </div>


                        <!-- Digital Copy -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                Digital copy
                            </div>

                            <div class="course-certificate-detail-value">

                                <span class="course-certificate-check">
                                    ✓
                                </span>

                                Yes — shareable on LinkedIn

                            </div>

                        </div>


                        <!-- Hard Copy -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                Hard copy
                            </div>

                            <div class="course-certificate-detail-value">
                                Dispatched 7–10 days after the exam result
                            </div>

                        </div>


                        <!-- Validity -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                Validity
                            </div>

                            <div class="course-certificate-detail-value">
                                No renewal required. It certifies the training
                                you completed.
                            </div>

                        </div>


                        <!-- Verification -->
                        <div class="course-certificate-detail-row">

                            <div class="course-certificate-detail-label">
                                Verification
                            </div>

                            <div class="course-certificate-detail-value">

                                <a
                                    href="https://student.icajobguarantee.com/verify/certificateverification.aspx"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="course-certificate-verification-link">

                                    Employers can verify it online

                                    <span class="course-certificate-arrow">
                                        ↗
                                    </span>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =============================================
                 RIGHT CERTIFICATE PREVIEW
            ============================================== -->

            <div class="col-lg-6 col-md-6">

                <div class="course-certificate-visual">

                    <!-- Decorative Background -->
                    <div class="course-certificate-glow"></div>

                    <div class="course-certificate-card">

                        <!-- Top Label -->
                        <div class="course-certificate-card-top">

                            <span class="course-certificate-card-badge">
                                <span class="course-certificate-badge-icon">✓</span>CERTIFIED</span>
                            <span class="course-certificate-card-code">
                                ICA / NSDC
                            </span>
                        </div>
                        <!-- Certificate Image -->
                        <div class="course-certificate-image-wrapper">
                            <div class="course-certificate-image-frame">
                                <img src="/assets/images/advance-excel-certificate.webp" alt="Advanced Excel Course certificate issued by ICA Edu Skills and NSDC" class="course-certificate-image">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>




<!-- ================= CERTIFICATE ================= -->

<!-- <section id="certificate" style="background:var(--paper-raised);">

  <div class="aex-wrap aex-cert">

    <div>

      <span class="aex-eyebrow">Certification details</span>

      <h2>A credential that names what you can actually do</h2>

      <p style="color:var(--ink-soft);">NSDC‑recognised and issued by ICA Edu Skills, your advanced excel certification identifies you specifically as an Advanced Excel Professional — not a generic "course completed" badge.</p>

      <table class="aex-cert-table">

        <tbody>

          <tr><th scope="row">Certificate title</th><td>Certified Advanced Excel Professional</td></tr>

          <tr><th scope="row">Issued by</th><td>ICA Edu Skills and the National Skill Development Corporation (NSDC), jointly, with both logos</td></tr>

          <tr><th scope="row">How you earn it</th><td>Complete all 12 lectures and assignments, then clear the final exam</td></tr>

          <tr><th scope="row">Digital copy</th><td>Yes — shareable on LinkedIn</td></tr>

          <tr><th scope="row">Hard copy</th><td>Dispatched 7–10 days after the exam result</td></tr>

          <tr><th scope="row">Validity</th><td>No renewal required. It certifies the training you completed.</td></tr>

          <tr><th scope="row">Verification</th><td><a href="https://student.icajobguarantee.com/verify/certificateverification.aspx">Employers can verify it online</a></td></tr>

        </tbody>

      </table>

    </div>

    <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/advanced-excel-course-certificate.webp" alt="Advanced Excel Course certificate issued by ICA Edu Skills and NSDC">

  </div>

</section> -->



<!-- ================= CAREER OPPORTUNITIES ================= -->

<!-- <section id="career">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">Career opportunities</span>

      <h2>Where Advanced Excel skills actually get used</h2>

      <p>Roles our curriculum maps to directly — each one leans on a specific part of the syllabus above.</p>

    </div>

    <div class="aex-role-grid">

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ C2, A1</span><h4>Data Analyst</h4><p>PivotTables and database design to turn raw exports into a clear read.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ A2, D1</span><h4>MIS Executive</h4><p>Formatted, protected reports that go out to management on schedule.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ B3</span><h4>Financial Analyst</h4><p>PV, FV, PMT and IRR for modelling and investment decisions.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ D2</span><h4>Business Operations Manager</h4><p>Gantt‑style tracking and resourcing built directly into a workbook.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ D2, C1</span><h4>Project Coordinator</h4><p>Filters and Gantt charts to keep timelines and owners visible.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ A1, B1</span><h4>Accountant</h4><p>Structured ledgers and lookup formulas that cut manual reconciliation.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ C2, B2</span><h4>Marketing / Market Research Analyst</h4><p>Campaign data summarized and segmented for faster calls.</p></div>

      <div class="aex-role-card"><span class="aex-role-tag aex-mono">→ D3, D1</span><h4>Administrative Assistant</h4><p>Mail merge and data protection for high‑volume, sensitive correspondence.</p></div>

    </div>

    <div class="aex-industry-row">

      <span class="aex-lbl">Industries hiring for these skills:</span>

      <span class="aex-industry-pill">Banking</span>

      <span class="aex-industry-pill">Finance</span>

      <span class="aex-industry-pill">IT / ITES</span>

      <span class="aex-industry-pill">Manufacturing</span>

      <span class="aex-industry-pill">E‑commerce</span>

      <span class="aex-industry-pill">Big 4 & MNCs</span>

    </div>

  </div>

</section> -->




<section class="section-career-wrapper">
    <div class="container">

        <!-- Heading -->
        <div class="career-heading">
            <div class="career-eyebrow">
                <i class="fas fa-compass"></i>
                Career Opportunities
            </div>

            <h2>
                Where Advanced Excel skills
                <strong>actually get used</strong>
            </h2>

            <p>
                Roles our curriculum maps to directly — each one leans on
                a specific part of the syllabus above.
            </p>
        </div>


        <!-- Career Roadmap -->
        <div class="career-roadmap">

            <!-- Row 01 -->
            <div class="career-item">
                <div class="career-count">01</div>

                <div class="career-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Data Analyst</h3>
                    </div>

                    <p>
                        PivotTables and database design to turn raw exports
                        into a clear read.
                    </p>
                </div>
            </div>


            <!-- Row 02 -->
            <div class="career-item">
                <div class="career-count">02</div>

                <div class="career-icon">
                    <i class="fas fa-user"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>MIS Executive</h3>
                    </div>

                    <p>
                        Formatted, protected reports that go out to
                        management on schedule.
                    </p>
                </div>
            </div>


            <!-- Row 03 -->
            <div class="career-item">
                <div class="career-count">03</div>

                <div class="career-icon">
                    <i class="fas fa-money-bill-alt"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Financial Analyst</h3>
                    </div>

                    <p>
                        PV, FV, PMT and IRR for modelling and investment
                        decisions.
                    </p>
                </div>
            </div>


            <!-- Row 04 -->
            <div class="career-item">
                <div class="career-count">04</div>

                <div class="career-icon">
                    <i class="fas fa-sitemap"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Business Operations Manager</h3>
                    </div>

                    <p>
                        Gantt-style tracking and resourcing built directly
                        into a workbook.
                    </p>
                </div>
            </div>


            <!-- Row 05 -->
            <div class="career-item">
                <div class="career-count">05</div>

                <div class="career-icon">
                    <i class="fas fa-tasks"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Project Coordinator</h3>
                    </div>

                    <p>
                        Filters and Gantt charts to keep timelines and
                        owners visible.
                    </p>
                </div>
            </div>


            <!-- Row 06 -->
            <div class="career-item">
                <div class="career-count">06</div>

                <div class="career-icon">
                    <i class="fas fa-calculator"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Accountant</h3>
                    </div>

                    <p>
                        Structured ledgers and lookup formulas that cut
                        manual reconciliation.
                    </p>
                </div>
            </div>


            <!-- Row 07 -->
            <div class="career-item">
                <div class="career-count">07</div>

                <div class="career-icon">
                    <i class="fas fa-bullseye"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Marketing / Market Research Analyst</h3>
                    </div>

                    <p>
                        Campaign data summarized and segmented for
                        faster calls.
                    </p>
                </div>
            </div>


            <!-- Row 08 -->
            <div class="career-item">
                <div class="career-count">08</div>

                <div class="career-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div class="career-info">
                    <div class="career-title-row">
                        <h3>Administrative Assistant</h3>
                    </div>

                    <p>
                        Mail merge and data protection for high-volume,
                        sensitive correspondence.
                    </p>
                </div>
            </div>

        </div>


        <!-- Industries -->
        <div class="career-industry-box">

            <div class="industry-heading">
                <div class="industry-icon">
                    <i class="fas fa-building"></i>
                </div>

                <div>
                    <span>Industry demand</span>
                    <h4>Industries hiring for these skills</h4>
                </div>
            </div>

            <div class="industry-items">

                <span>
                    <i class="fas fa-check"></i>
                    Banking
                </span>

                <span>
                    <i class="fas fa-check"></i>
                    Finance
                </span>

                <span>
                    <i class="fas fa-check"></i>
                    IT / ITES
                </span>

                <span>
                    <i class="fas fa-check"></i>
                    Manufacturing
                </span>

                <span>
                    <i class="fas fa-check"></i>
                    E-commerce
                </span>

                <span>
                    <i class="fas fa-check"></i>
                    Big 4 & MNCs
                </span>

            </div>

        </div>

    </div>
</section>


<!-- ================= STATS BAND ================= -->

<!-- ========================================================= EXCEL STATS SECTION ========================================================= -->

<section class="excel-stats-section" id="stats">

    <div class="container">

        <!-- Section Heading -->
        <div class="excel-stats-heading">

            <span class="excel-stats-eyebrow">
                <span class="excel-stats-eyebrow-line"></span>
                By the numbers
            </span>

            <h2>
                Why Excel is still worth the 12 days
            </h2>

            <p>
                A look at the numbers behind the course and the wider
                demand for practical Excel skills.
            </p>

        </div>


        <div class="excel-stats-group">

            <div class="excel-stats-group-title">

                <span class="excel-stats-group-line"></span>

                <span>
                    This course, in numbers
                </span>

            </div>


            <div class="row">

                
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                01
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            70K+
                        </div>

                        <div class="excel-stat-description">
                            Registered employers
                        </div>

                        <div class="excel-stat-source">
                            ICA Edu Skills
                        </div>

                    </div>

                </div>


                <!-- Card 2 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                02
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            600K<span>+</span>
                        </div>

                        <div class="excel-stat-description">
                            Satisfied students across all ICA programs
                        </div>

                        <div class="excel-stat-source">
                            ICA Edu Skills
                        </div>

                    </div>

                </div>


                <!-- Card 3 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                03
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            30<span>+</span>
                        </div>

                        <div class="excel-stat-description">
                            Placement offices across India
                        </div>

                        <div class="excel-stat-source">
                            ICA Edu Skills
                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- =================================================
             WIDER JOB MARKET
        ================================================== -->

        <div class="excel-stats-group excel-market-group">

            <div class="excel-stats-group-title">

                <span class="excel-stats-group-line"></span>

                <span>
                    The wider job market
                </span>

            </div>


            <div class="row">

                <!-- Card 1 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card excel-market-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                01
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            29<span>%</span>
                        </div>

                        <div class="excel-stat-description">
                            Of workplace L&amp;D leaders name Excel the
                            single most in-demand skill for employees
                        </div>

                        <div class="excel-stat-source">
                            GoSkills Upskilling Forecast, 2025–27
                        </div>

                    </div>

                </div>


                <!-- Card 2 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card excel-market-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                02
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            83<span>%</span>
                        </div>

                        <div class="excel-stat-description">
                            Of clerical and administrative job postings
                            list Excel as a requirement
                        </div>

                        <div class="excel-stat-source">
                            Capital One / Burning Glass Technologies
                        </div>

                    </div>

                </div>


                <!-- Card 3 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card excel-market-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                03
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number excel-stat-number-small">
                            Top 5
                        </div>

                        <div class="excel-stat-description">
                            Excel Formulas ranks among the fastest-growing
                            data skills worldwide
                        </div>

                        <div class="excel-stat-source">
                            Coursera Job Skills Report, 2026
                        </div>

                    </div>

                </div>


                <!-- Card 4 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card excel-market-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                04
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            12.8<span>M</span>
                        </div>

                        <div class="excel-stat-description">
                            New jobs projected to open across India in 2026
                        </div>

                        <div class="excel-stat-source">
                            India Skills Report 2026
                        </div>

                    </div>

                </div>


                <!-- Card 5 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card excel-market-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                05
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            80<span>%</span>
                        </div>

                        <div class="excel-stat-description">
                            Of Indian employers now weigh practical,
                            hands-on skills over degrees alone
                        </div>

                        <div class="excel-stat-source">
                            India Skills Report 2026
                        </div>

                    </div>

                </div>


                <!-- Card 6 -->
                <div class="col-lg-4 col-md-6 mb-4">

                    <div class="excel-stat-card excel-market-card">

                        <div class="excel-stat-top">

                            <span class="excel-stat-index">
                                06
                            </span>

                            <span class="excel-stat-dot"></span>

                        </div>

                        <div class="excel-stat-number">
                            13<span>x</span>
                        </div>

                        <div class="excel-stat-description">
                            More likely to be noticed by recruiters when
                            the right skills are listed on a profile
                        </div>

                        <div class="excel-stat-source">
                            LinkedIn
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>








<!-- <section class="aex-stats-band" id="stats">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">By the numbers</span>

      <h2>Why Excel is still worth the 12 days</h2>

    </div>



    <div class="aex-stats-sub">This course, in numbers</div>

    <div class="aex-stat-grid">

      <div class="aex-stat-card"><div class="aex-n">21,043</div><div class="aex-d">Students trained in this course</div><div class="aex-src aex-mono">ICA Edu Skills</div></div>

      <div class="aex-stat-card"><div class="aex-n">600K+</div><div class="aex-d">Satisfied students across all ICA programs</div><div class="aex-src aex-mono">ICA Edu Skills</div></div>

      <div class="aex-stat-card"><div class="aex-n">27+</div><div class="aex-d">Hiring partners actively recruiting ICA alumni</div><div class="aex-src aex-mono">ICA Edu Skills</div></div>

    </div>



    <div class="aex-stats-sub">The wider job market</div>

    <div class="aex-stat-grid">

      <div class="aex-stat-card"><div class="aex-n">29%</div><div class="aex-d">Of workplace L&D leaders name Excel the single most in‑demand skill for employees</div><div class="aex-src aex-mono">GoSkills Upskilling Forecast, 2025–27</div></div>

      <div class="aex-stat-card"><div class="aex-n">83%</div><div class="aex-d">Of clerical and administrative job postings list Excel as a requirement</div><div class="aex-src aex-mono">Capital One / Burning Glass Technologies</div></div>

      <div class="aex-stat-card"><div class="aex-n">Top 5</div><div class="aex-d">Excel Formulas ranks among the fastest‑growing data skills worldwide</div><div class="aex-src aex-mono">Coursera Job Skills Report, 2026</div></div>

      <div class="aex-stat-card"><div class="aex-n">12.8M</div><div class="aex-d">New jobs projected to open across India in 2026</div><div class="aex-src aex-mono">India Skills Report 2026</div></div>

      <div class="aex-stat-card"><div class="aex-n">80%</div><div class="aex-d">Of Indian employers now weigh practical, hands‑on skills over degrees alone</div><div class="aex-src aex-mono">India Skills Report 2026</div></div>

      <div class="aex-stat-card"><div class="aex-n">13x</div><div class="aex-d">More likely to be noticed by recruiters when the right skills are listed on a profile</div><div class="aex-src aex-mono">LinkedIn</div></div>

    </div>

  </div>

</section> -->




<section class="section-cta-wrapper">
    <div class="container">

        <div class="cta-box">

            <!-- Decorative Elements -->
            <div class="cta-grid"></div>
            <div class="cta-circle cta-circle-one"></div>
            <div class="cta-circle cta-circle-two"></div>

            <div class="row align-items-center position-relative">

                <!-- Content -->
                <div class="col-lg-8">
                    <div class="cta-content">
                        <h2>Turn these numbers into your own outcome</h2>
                        <p>Enrol in the advanced excel program that has already trained 21,000+ learners. Get fees, batch dates and the advanced excel certification details in one call.</p>

                    </div>
                </div>

                <!-- Button -->
                <div class="col-lg-4">
                    <div class="cta-action">

                        <a href="#banner_lead_capture_form" class="cta-button">
                            <span>
                                Book Your Seat
                            </span>

                            <i class="fas fa-arrow-right"></i>
                        </a>

                        <small>
                            <i class="fas fa-phone-alt"></i>
                            Our advisor will contact you
                        </small>

                    </div>
                </div>

            </div>

        </div>

    </div>
</section>








<!-- ================= MID CTA 2 ================= -->

<!-- <section class="aex-mid-cta">

  <div class="aex-wrap">

    <div>

      <h2>Turn these numbers into your own outcome</h2>

      <p>Enrol in the advanced excel program that has already trained 21,000+ learners. Get fees, batch dates and the advanced excel certification details in one call.</p>

    </div>

    <a href="#apply" class="aex-btn aex-btn-amber">Get Course Details</a>

  </div>

</section> -->



<!-- ================= LATEST PLACEMENTS ================= -->

<!-- <section id="placements" style="background:var(--paper-raised);">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">Recently placed</span>

      <h2>Where recent Advanced Excel batches ended up</h2>

      <p>Real alumni outcomes from this course — not a live job board feed.</p>

    </div>

    <div class="aex-placement-strip">

      <div class="aex-placement-card"><span class="aex-placement-dot"></span><div><div class="aex-name">Shivani Ghate</div><div class="aex-co">Metro Global Solutions Pvt. Ltd</div></div><span class="aex-badge">Placed</span></div>

      <div class="aex-placement-card"><span class="aex-placement-dot"></span><div><div class="aex-name">Vidhi Vig</div><div class="aex-co">Genpact</div></div><span class="aex-badge">Placed</span></div>

      <div class="aex-placement-card"><span class="aex-placement-dot"></span><div><div class="aex-name">Kratika Solanki</div><div class="aex-co">CA Firm</div></div><span class="aex-badge">Placed</span></div>

      <div class="aex-placement-card"><span class="aex-placement-dot"></span><div><div class="aex-name">Prachi Priya</div><div class="aex-co">Genpact</div></div><span class="aex-badge">Placed</span></div>

      <div class="aex-placement-card"><span class="aex-placement-dot"></span><div><div class="aex-name">Durgesh Tiwari</div><div class="aex-co">OM Logistic Ltd.</div></div><span class="aex-badge">Placed</span></div>

      <div class="aex-placement-card"><span class="aex-placement-dot"></span><div><div class="aex-name">Sheherriyar Zaheer Amiri</div><div class="aex-co">Improve Business Solutions India Pvt. Ltd</div></div><span class="aex-badge">Placed</span></div>

    </div>

  </div>

</section> -->




<section class="section-partners-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center">
                    <h2 class="h6">Hiring partners</h2>
                    <h3 class="text-highlight fw-bold mt-3 mb-5">Who's on the other side of the interview</h3>    
                                    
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
                
            </div>
        </div>
    </div>
</section>



<section class="new-home-comments-wrapper">

		<div class="container">

			<div class="row">

				<div class="col-lg-12">

					<div class="comments-content">

						<span class="comments-sub-heading">TESTIMONIALS</span>

						<h2 class="comments-heading">What Our <span><img src="{{url('assets/img/banner/white-line.png')}}"

									alt="">Students Say</span>

						</h2>

					</div>



					<div class="owl-carousel testimonial-slider">

						@foreach(getTestimonials() as $value)

							<div class="item">

								<div class="card">

									<div class="img-box">

										<div class="avatar">

											<img

												src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : 'https://dummyimage.com/140x140' }}">

										</div>

									</div>

									<p class="quote">{!!$value->comment!!}

									</p>

									<p class="cite">- {{$value->name}}</p>

									<p class="cite-dasignation">- {{$value->dasignation}}</p>

								</div>

							</div>

						@endforeach

					</div>



				</div>

			</div>

		</div>

	</section>





<!-- ================= REVIEWS ================= -->

<!-- <section id="reviews" style="background:var(--paper-raised);">

  <div class="aex-wrap">

    <div class="aex-section-head">

      <span class="aex-eyebrow">Student reviews</span>

      <h2>What recent batches said</h2>

    </div>

    <div class="aex-review-grid">

      <div class="aex-review-card">

        <div class="aex-review-head"><img src="https://www.icajobguarantee.com/public/upload/2026-07-31/priya-kumari.webp" alt="Priya Kumari"><div><div class="aex-n">Priya Kumari</div></div></div>

        <p>I'd used Excel for years and figured I basically knew it — the first pivot table class proved otherwise. My monthly reports went from three hours to about forty minutes.</p>

      </div>

      <div class="aex-review-card">

        <div class="aex-review-head"><img src="https://www.icajobguarantee.com/public/upload/2026-02-13/shivani-ghate.webp" alt="Shivani Ghate"><div><div class="aex-n">Shivani Ghate</div><div class="aex-c">Placed at Metro Global Solutions</div></div></div>

        <p>Excellent course — I learned powerful formulas and data tools that boosted my confidence at work almost immediately.</p>

      </div>

      <div class="aex-review-card">

        <div class="aex-review-head"><img src="https://www.icajobguarantee.com/public/upload/2025-12-15/vidhi-vig.webp" alt="Vidhi Vig"><div><div class="aex-n">Vidhi Vig</div><div class="aex-c">Placed at Genpact</div></div></div>

        <p>A structured curriculum and a genuinely practical approach — I could apply what I'd learned at work the same week.</p>

      </div>

      <div class="aex-review-card">

        <div class="aex-review-head"><img src="https://www.icajobguarantee.com/public/upload/2025-11-17/kratika-solanki.webp" alt="Kratika Solanki"><div><div class="aex-n">Kratika Solanki</div><div class="aex-c">Placed at a CA Firm</div></div></div>

        <p>Very applied — from lookup functions to financial models and Gantt chart projects. The hands‑on split made the difference.</p>

      </div>

      <div class="aex-review-card">

        <div class="aex-review-head"><img src="https://www.icajobguarantee.com/public/upload/2025-09-08/1-durgesh-tiwari.webp" alt="Durgesh Tiwari"><div><div class="aex-n">Durgesh Tiwari</div><div class="aex-c">Placed at OM Logistic Ltd.</div></div></div>

        <p>Helped me master formulas, pivot tables and dashboards. The real‑time projects gave me confidence handling data professionally.</p>

      </div>

      <div class="aex-review-card">

        <div class="aex-review-head"><img src="https://www.icajobguarantee.com/public/upload/2025-08-20/1-sheherriyar-zaheer-amiri.webp" alt="Sheherriyar Zaheer Amiri"><div><div class="aex-n">Sheherriyar Zaheer Amiri</div><div class="aex-c">Placed at Improve Business Solutions</div></div></div>

        <p>In‑depth knowledge of data analysis, formulas and pivot tables. Ideal preparation for finance and analytics‑leaning roles.</p>

      </div>

    </div>

  </div>

</section> -->



<!-- ================= FAQ ================= -->

@include('common.faq')



<!-- ================= FINAL CTA ================= -->
<section class="section-cta-wrapper">
    <div class="container">
        <div class="cta-box">
            <!-- Decorative Elements -->
            <div class="cta-grid"></div>
            <div class="cta-circle cta-circle-one"></div>
            <div class="cta-circle cta-circle-two"></div>
            <div class="row align-items-center position-relative">
                <!-- Content -->
                <div class="col-lg-8">
                    <div class="cta-content">
                        <h2>Ready to stop Googling VLOOKUP every time?</h2>
                        <p>Batches for the Advanced Excel Course are forming now across classroom, online and hybrid formats.</p>
                    </div>
                </div>
                <!-- Button -->
                <div class="col-lg-4">
                    <div class="cta-action">
                        <a href="#banner_lead_capture_form" class="cta-button">
                            <span>
                                Enroll This Course
                            </span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                        <small>
                            <i class="fas fa-phone-alt"></i>
                            Our advisor will contact you
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


@endsection

@section('script')

<!-- ============================================================== -->

<!-- CHARTS -->

@endsection

