@extends('layouts.main')

@section('content')

<!-- <div class="page-inside-menu header-fixed" style="display:none">

   <div class="container">

      <div class="row">

         <div class="col-md-9">

            <nav class="navbar-menu inside-navbar">

               <div class="nav-menu ul-li">

                  <ul class="courseMenu" >

                     @foreach ($courseMenu as $key => $menuItem)

                     <li class="" rel="{{$menuItem['rel']}}">

                        <a href="{{ url($key) }}">{{$menuItem['value']}}</a>

                     </li>

                     @endforeach

                  </ul>

               </div>

            </nav>

         </div>

         <div class="col-md-3 text-center" >

            <div class="enroll-btn header-btn gradient-bg text-center text-uppercase ul-li-block bold-font">

               <a onclick="lead_capture_form_btn({{ $contentMain->brochure_id }},'')" href="javascript:void(0)" > Apply Now </a>

            </div>

         </div>

      </div>

   </div>

</div> -->





<div class="course-hero-banner"	style="background-image: url({{ url('assets/images/excel-banner-images.webp') }});">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <div class="col-lg-6 text-white">
                <h1 class="text-white" >Advance Excel Course <span>with NSDC Certification</span></h1>
                <p class="text-white" >The Advanced Excel Course is an NSDC-certified program covering formulas, pivot tables, dashboards, and financial modelling, with 90% hands-on training from day one. Graduates receive an industry-recognised certification trusted by employers across India.</p>
                <ul  class="text-white" >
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


@if(count($testimonials) > 0)
    <section class="new-home-comments-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<div class="comments-content">
						<span class="comments-sub-heading">TESTIMONIALS</span>
						<h2 class="comments-heading">What Our <span><img src="{{url('assets/img/banner/white-line.png')}}" alt="">Students Say</span></h2>
					</div>
					<div class="owl-carousel testimonial-slider">
						@foreach(getTestimonials(null, $contentMain->course_id) as $value)
							<div class="item">
								<div class="card">
									<div class="img-box">
										<div class="avatar">
											<img src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : 'https://dummyimage.com/140x140' }}">
										</div>
									</div>
									<p class="quote">{!!$value->comment!!}</p>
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
@endif


<section class="course-location-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Find Excel Course In Your City</h2>
                </div>
                <div class="col-lg-12">
                    <ul>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-kolkata" target="_blank">
                                Advance excel course in kolkata
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-delhi" target="_blank">
                                Advanced excel course in Delhi
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-mumbai" target="_blank">
                                Advanced excel course in mumbai
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-chennai" target="_blank">
                                Advanced excel course in Chennai
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-hyderabad" target="_blank">
                                Advanced excel course in Hyderabad
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-ahmedabad" target="_blank">
                                Advanced excel course in Ahmedabad
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-bangalore" target="_blank">
                                Advanced excel course in Bangalore
                            </a>
                        </li>
                        <li>
                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-pune" target="_blank">
                                Advanced excel course in Pune
                            </a>
                </div>
            </div>
        </div>
    </section>
<!-- =========================================
     BLOGS SECTION (6 Cards Carousel)
========================================== -->
@if(isset($courseBlogs) && !empty($courseBlogs) && count($courseBlogs) > 0)
<section class="course-blogs-section" id="course-blogs">
    <div class="container">
        <!-- Section Heading -->
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <span class="course-blogs-eyebrow">
                    <span class="course-blogs-eyebrow-line"></span>
                    Latest Insights & Articles
                </span>
                <h2 class="course-blogs-title mt-2">
                    Expand Your Knowledge with Our Blogs
                </h2>
                <p class="course-blogs-subtitle">
                    Stay ahead with industry trends, expert tips, and detailed guides tailored for your career growth.
                </p>
            </div>
        </div>

        <!-- 6 Card Carousel Slider -->
        <div class="owl-carousel blog-slider">
            @foreach($courseBlogs as $blog)
                @php
                    $bTitle = is_object($blog->title ?? null) ? $blog->title->rendered : ($blog->title ?? 'Untitled Blog');
                    $bExcerpt = is_object($blog->excerpt ?? null) ? $blog->excerpt->rendered : ($blog->excerpt ?? '');
                    $bExcerpt = \Illuminate\Support\Str::limit(strip_tags($bExcerpt), 110);
                    $bImage = !empty($blog->featured_image) ? $blog->featured_image : (!empty($blog->source_url) ? $blog->source_url : url('assets/img/banner/blog-default.jpg'));
                    $bDate = !empty($blog->date) ? date('M d, Y', strtotime($blog->date)) : date('M d, Y');
                    $bLink = !empty($blog->link) ? $blog->link : (!empty($blog->slug) ? url('/blog/'.$blog->slug) : '#');
                @endphp
                <div class="item mb-2">
                    <div class="course-blog-card">
                        <div class="course-blog-img-box">
                            <a href="{{ $bLink }}" target="_blank">
                                <img src="{{ $bImage }}" alt="{{ $bTitle }}" class="course-blog-img">
                            </a>
                            <span class="course-blog-badge"><i class="fas fa-bookmark me-1"></i> Article</span>
                        </div>
                        <div class="course-blog-content">
                            <div class="course-blog-meta">
                                <span><i class="far fa-calendar-alt"></i> {{ $bDate }}</span>
                                <span><i class="far fa-clock"></i> 4 min read</span>
                            </div>
                            <h3 class="course-blog-card-title">
                                <a href="{{ $bLink }}" target="_blank" title="{{ $bTitle }}">
                                    {{ \Illuminate\Support\Str::limit($bTitle, 55) }}
                                </a>
                            </h3>
                            <p class="course-blog-card-excerpt">
                                {{ $bExcerpt }}
                            </p>
                            <div class="course-blog-footer">
                                <a href="{{ $bLink }}" target="_blank" class="course-blog-read-more">
                                    Read Article <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

 @include('common.faq')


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
<script>
    $(document).ready(function() {
        if ($('.blog-carousel').length > 0) {
            $('.blog-carousel').owlCarousel({
                loop: true,
                margin: 24,
                responsiveClass: true,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplayHoverPause: true,
                navText: ["<i class='fas fa-arrow-left'></i>", "<i class='fas fa-arrow-right'></i>"],
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 },
                    1024: { items: 3 }
                }
            });
        }
    });
</script>
@endsection