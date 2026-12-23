@extends('layouts.main')
@section('content')
    <div class="banner-city-page" id="brochure"
        style="background-image: url({{ (isset($contentMain->banner_image)) ? getSizedImage('', $contentMain->banner_image) : url('assets/images/sap-fico-training-classroom.webp') }});">
        <div class="container">
            <div class="row d-flex justify-content-between">
                <div class="col-lg-7">
                    <div class="my-4">
                        <div class="inner-banner-breadcrumb">
                            <span class="breadcrumbElement">
                                <a href="{{url('/')}}"> Home </a>
                            </span>
                            <span class="breadcrumbElement">
                                <i class="fas fa-chevron-right"> </i>
                            </span>
                            <span class="breadcrumbElement">
                                <a href="{{url('/courses')}}"> Courses </a>
                            </span>
                            <span class="breadcrumbElement">
                                <i class="fas fa-chevron-right"> </i>
                            </span>
                            <span class="breadcrumbElement">
                                {{(isset($contentMain)) ? $contentMain->name : "Default Page" }}
                            </span>
                        </div>
                        
                        <div class="banner-city-page-content">
                            <h1><span>SAP FICO Course</span> (S/4HANA End User) with Placement Support</h1>
                        </div>

                        <p class="sub-text">Learn SAP Finance and Controlling the way companies use it every day: post invoices, run payments, close the month. Trainer-led classes at your nearest ICA Edu Skills centre.</p>

                        <div class="row mt-5">
                            <!-- <div class="col-lg-5">
                                <div class="media rating-wrapper">
                                    <h5 class="mt-0 text-white mr-4">Rating: 5</h5>
                                    <div class="media-body">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                                <p class="text-white rating-wrapper-text">
                                    {{ getCourseById($contentMain->course_id)->number_of_rating }}
                                    Votes | {{ getCourseById($contentMain->course_id)->number_of_enrolled }} Enrolled
                                </p>
                            </div> -->

                            <div class="col-lg-8">
                                <h4 class="text-white position-relative z-4">Our Certification Partners</h4>
                                <div class="row">
                                    <div class="col-lg-6 col-6 mb-2">
                                        <div class="partner-logo me-0">
                                            <img src="/assets/images/nsdc-logo-1.webp" alt="" class="img-fluid">
                                            <p class="text-white">NSDC Certificate</p>
                                        </div>

                                    </div>
                                    <div class="col-lg-6 col-6 mb-2">
                                        <div class="partner-logo me-0">
                                            <img src="/assets/images/sap-fico-logo.webp" alt="" class="img-fluid">
                                            <p class="text-white">SAP FICO Certificate</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="col-lg-5">

                    <div class="my-4">

                        <div class="highlighted-content-wrapper text-center" id="banner-form">

                            <div class="ad_banner_form_wrapeer" style="background: #e9e9e9!important;">

                                <div class="register-fomr-title text-center">

                                    <div class="register-fomr-title text-center">

                                        <h4 class="bold-font mb-4" style="color: #00030E!important;"><span>Upcoming</span>
                                            Class Schedule</h4>
                                    </div>
                                </div>

                                <div class="register-form-area text-left">

                                    <form id="index_lead_capture_form" class="contact_form lead_capture_form"
                                        action="{{ url('capture-lead') }}" method="POST">

                                        @csrf

                                        <div class="form_process">

                                            <div class="lead_steps step1 active">

                                                @include('common.leadCaptureFormField')

                                                <div class="form-group disclaimer text-left">

                                                    <p style="margin:0">

                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to receive updates

                                                        on <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp.

                                                    </p>

                                                    <p>

                                                        <input
                                                            style="margin-left: 0;width: auto;vertical-align: middle;height: auto;"
                                                            type="checkbox" class="" checked=""> I agree to <a
                                                            href="/privacy-policy" target="_blank">Privacy Policy</a> &amp;

                                                        overriding DNC/NDNC request for Call/SMS.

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



    <section class="ica-placement-section">
        <div class="ica-placement-container">

            <div class="ica-placement-heading">
                <span>OUR STUDENT SUCCESS STORIES</span>
                <h2>Our Students Are Making Their Mark</h2>
                <p>Meet our students who have successfully started their professional journeys.</p>
            </div>

            <div class="ica-placement-slider">
                <ul class="ica-placement-track">

                    <!-- FIRST GROUP -->
					 
						<li class="ica-placement-group">
							<ul class="ica-placement-group-list">
								@foreach(getJoinees() as $value)
								<li>
									<div class="ica-success-card">
										<div class="ica-success-card-image">
											<img src="{{ url('assets/img/placements/'.strtolower(str_replace(' ','-',$value->name)).'.png') }}" alt="Student {{ $value->name }} placement in {{getCourseById($value->course_id)->name}} in {{ getCenterById($value->center_id)->name }}">
										</div>
										<div class="ica-success-card-content">
											<h3>{{ $value->name }}</h3>
											<div class="ica-success-info-item">
												<div class="ica-success-info-icon">
													<i class="ri-briefcase-4-line"></i>
												</div>
												<div class="ica-success-info-text">
													<span>STUDIED FROM</span>
													<p>{{ getCenterById($value->center_id)->name }}</p>
												</div>
											</div>
											<div class="ica-success-info-item">
												<div class="ica-success-info-icon">
													<i class="ri-building-line"></i>
												</div>
												<div class="ica-success-info-text">
													<span>PLACED AT</span>
													<p>Anywhere Door</p>
												</div>
											</div>
										</div>
									</div>
								</li>
								@endforeach
							</ul>
						</li>
					
					
                    <!-- DUPLICATE GROUP FOR INFINITE SLIDING -->
                    <li class="ica-placement-group" aria-hidden="true">
                        <ul class="ica-placement-group-list">
							@foreach(getJoinees() as $value)
                            <li>
                                <div class="ica-success-card">
                                    <div class="ica-success-card-image">
                                        <img src="{{ url('assets/img/placements/'.strtolower(str_replace(' ','-',$value->name)).'.png') }}" alt="Student {{ $value->name }} placement in {{getCourseById($value->course_id)->name}} in {{ getCenterById($value->center_id)->name }}">
                                    </div>
                                    <div class="ica-success-card-content">
                                        <h3>{{ $value->name }}</h3>
                                        <div class="ica-success-info-item">
                                            <div class="ica-success-info-icon">
                                                <i class="ri-briefcase-4-line"></i>
                                            </div>
                                            <div class="ica-success-info-text">
                                                <span>STUDIED FROM</span>
                                                <p>{{ getCenterById($value->center_id)->name }}</p>
                                            </div>
                                        </div>
                                        <div class="ica-success-info-item">
                                            <div class="ica-success-info-icon">
                                                <i class="ri-building-line"></i>
                                            </div>
                                            <div class="ica-success-info-text">
                                                <span>PLACED AT</span>
                                                <p>{{ $value->placed_at }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
							@endforeach
                        </ul>
                    </li>
					
                </ul>
            </div>
        </div>
    </section>


    <!-- <section class="sap-company-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-3 col-md-12">
                    <div class="sap-company-heading">
                        <h2>Our SAP FICO Students Work At</h2>
                        <p>Building successful careers with leading companies.</p>
                    </div>
                </div>

                
                <div class="col-lg-9 col-md-12">
                    <div class="sap-company-slider">

                        <div class="sap-company-track">

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 1">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 2">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 3">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 4">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 5">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 6">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 7">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 8">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 1">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 2">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 3">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 4">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 5">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 6">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 7">
                            </div>

                            <div class="sap-company-logo">
                                <img src="https://placehold.co/120x120" alt="Company 8">
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section> -->


    




    <!-- <section class="sap-quick-section">
        <div class="container">

            <div class="sap-quick-header">
                <div class="sap-quick-heading">
                    <h2>KNOW THE COURSE</h2>
                </div>
                <p>Straight answers to what students ask before they join.</p>
            </div>

            <div class="row sap-quick-grid">

                <div class="col-lg-4 col-md-6">
                    <div class="sap-quick-card">
                        <div class="sap-quick-card-head">
                            <span class="sap-quick-count">01</span>
                            <span class="sap-quick-line"></span>
                            <span class="sap-quick-symbol">?</span>
                        </div>
                        <h3>What is SAP FICO?</h3>
                        <p>The finance part of SAP, the software large companies run on. FI records every transaction: ledgers, vendors, customers, assets. CO tracks cost and profit by department, product or project.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="sap-quick-card">
                        <div class="sap-quick-card-head">
                            <span class="sap-quick-count">02</span>
                            <span class="sap-quick-line"></span>
                            <span class="sap-quick-symbol">✓</span>
                        </div>
                        <h3>Who is this course for?</h3>
                        <p>Commerce students and graduates, accountants who work in Tally and want to move to SAP, and finance staff whose company is moving to S/4HANA.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="sap-quick-card">
                        <div class="sap-quick-card-head">
                            <span class="sap-quick-count">03</span>
                            <span class="sap-quick-line"></span>
                            <span class="sap-quick-symbol">↗</span>
                        </div>
                        <h3>End User or Consultant?</h3>
                        <p>This is an End User course: you learn to run finance processes in S/4HANA, the role most freshers and accountants start in. Consultant training, which covers configuring SAP, comes after work experience.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="sap-quick-card">
                        <div class="sap-quick-card-head">
                            <span class="sap-quick-count">04</span>
                            <span class="sap-quick-line"></span>
                            <span class="sap-quick-symbol">+</span>
                        </div>
                        <h3>Can a non-commerce student join?</h3>
                        <p>Yes. Any stream can join. Students without a commerce background get a bridging programme on accounting basics before the SAP modules start.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="sap-quick-card">
                        <div class="sap-quick-card-head">
                            <span class="sap-quick-count">05</span>
                            <span class="sap-quick-line"></span>
                            <span class="sap-quick-symbol">◷</span>
                        </div>
                        <h3>How long does it take?</h3>
                        <p>Three months of classroom sessions, <strong>[X hours a week]</strong>, with practice on an SAP S/4HANA system in every module.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="sap-quick-card">
                        <div class="sap-quick-card-head">
                            <span class="sap-quick-count">06</span>
                            <span class="sap-quick-line"></span>
                            <span class="sap-quick-symbol">!</span>
                        </div>
                        <h3>Is SAP FICO difficult?</h3>
                        <p>Not if your accounting basics are clear. SAP is a new screen for work you already understand: entries, ledgers, reconciliation. Most class time is hands-on practice.</p>
                    </div>
                </div>

            </div>
        </div>
    </section> -->






<section class="sap-fico-skills-section">
    <div class="container">

        <!-- SECTION HEADING -->
        <div class="sap-fico-skills-heading">
            <span class="sap-fico-skills-subtitle">PRACTICAL LEARNING OUTCOMES</span>
            <h2>What You Will Be Able to Do <span>After the Course</span></h2>
            <p>Written as the tasks you will do in your first finance job.</p>
        </div>

        <!-- SKILLS CONTENT -->
        <div class="row align-items-center">

            <!-- LEFT SIDE -->
            <div class="col-lg-4 col-md-12">
                <div class="sap-fico-skills-intro">

                    <div class="sap-fico-skills-intro-icon">
                        <i class="ri-graduation-cap-line"></i>
                    </div>

                    <h3>Build Your Skills. Master SAP FICO.</h3>

                    <p>
                        Learn essential financial operations and gain the
                        practical knowledge needed to work confidently
                        in a finance and accounting role.
                    </p>

                    <div class="sap-fico-skills-intro-bottom">
                        <i class="ri-checkbox-circle-fill"></i>
                        Job-Ready Practical Skills
                    </div>

                    <div class="sap-fico-skills-intro-decoration"></div>

                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-8 col-md-12">
                <div class="sap-fico-skills-list-wrapper">

                    <ul>

                        <li>
                            <div class="sap-fico-skills-list-number">01</div>
                            <div class="sap-fico-skills-list-content">
                                <h3>Procure to Pay & Order to Cash</h3>
                                <p>
                                    Run procure to pay and order to cash in SAP,
                                    from purchase order to customer payment.
                                </p>
                            </div>
                            <div class="sap-fico-skills-list-icon">
                                <i class="ri-arrow-right-up-line"></i>
                            </div>
                        </li>

                        <li>
                            <div class="sap-fico-skills-list-number">02</div>
                            <div class="sap-fico-skills-list-content">
                                <h3>General Ledger Management</h3>
                                <p>
                                    Post and check General Ledger, vendor
                                    and customer entries.
                                </p>
                            </div>
                            <div class="sap-fico-skills-list-icon">
                                <i class="ri-arrow-right-up-line"></i>
                            </div>
                        </li>

                        <li>
                            <div class="sap-fico-skills-list-number">03</div>
                            <div class="sap-fico-skills-list-content">
                                <h3>Accruals & Foreign Currency</h3>
                                <p>
                                    Book accruals, deferrals and foreign
                                    currency transactions.
                                </p>
                            </div>
                            <div class="sap-fico-skills-list-icon">
                                <i class="ri-arrow-right-up-line"></i>
                            </div>
                        </li>

                        <li>
                            <div class="sap-fico-skills-list-number">04</div>
                            <div class="sap-fico-skills-list-content">
                                <h3>Month-End Closing</h3>
                                <p>
                                    Open and close posting periods and
                                    complete a month-end close.
                                </p>
                            </div>
                            <div class="sap-fico-skills-list-icon">
                                <i class="ri-arrow-right-up-line"></i>
                            </div>
                        </li>

                        <li>
                            <div class="sap-fico-skills-list-number">05</div>
                            <div class="sap-fico-skills-list-content">
                                <h3>Fixed Asset Management</h3>
                                <p>
                                    Manage fixed assets from purchase to disposal,
                                    including the depreciation run.
                                </p>
                            </div>
                            <div class="sap-fico-skills-list-icon">
                                <i class="ri-arrow-right-up-line"></i>
                            </div>
                        </li>

                        <li>
                            <div class="sap-fico-skills-list-number">06</div>
                            <div class="sap-fico-skills-list-content">
                                <h3>Financial Reporting & Costing</h3>
                                <p>
                                    Build balance sheet and P&amp;L layouts
                                    and report costs by cost centre.
                                </p>
                            </div>
                            <div class="sap-fico-skills-list-icon">
                                <i class="ri-arrow-right-up-line"></i>
                            </div>
                        </li>

                    </ul>

                </div>
            </div>

        </div>

    </div>
</section>
























<section class="sap-fico-audience-wrapper">
        <div class="sap-fico-audience-container">

            <div class="sap-fico-audience-heading">
                <h2>Who Should Join SAP FICO Training Program</h2>
            </div>

            <ul>
                <li>IT Professionals</li>
                <li>Non-IT Career Switchers</li>
                <li>Fresh Graduates</li>
                <li>Working Professionals</li>
                <li>Ops/Administrators/HR</li>
                <li>Developers</li>
                <li>BA/QA Engineers</li>
                <li>Cloud / Infra</li>
            </ul>

        </div>
    </section>


<section class="sap-fico-gradient-cta">
    <div class="container">
        <div class="sap-fico-gradient-cta-box">

            <div class="sap-fico-gradient-rings sap-fico-rings-right">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-8">

                    <div class="sap-fico-gradient-cta-content">
                        <h2>Not sure SAP FICO is for you? Try a class first.</h2>
                        <p>Sit in on a free demo class at your nearest ICA centre and see how SAP works before you decide.</p>
                    </div>

                </div>
                <div class="col-lg-4">
                    <a href="#form" class="sap-fico-gradient-cta-btn">
                        Book a free demo class
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="sap-curriculum-section" id="syllabus">
    <div class="sap-curriculum-container">

        <div class="sap-curriculum-heading">
            <div>
                <h2>COURSE CURRICULUM</h2>
            </div>
            <div class="sap-curriculum-count">
                <strong>17</strong>
                <span>Learning Modules</span>
            </div>
        </div>

        <div class="sap-curriculum-grid">

            <!-- Module 01 -->
            <details class="sap-module" open>
                <summary>
                    <span class="sap-module-number">01</span>
                    <span class="sap-module-title">SAP ERP overview and navigation</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>What ERP is and where SAP S/4HANA fits</li>
                        <li>SAP GUI and the Fiori launchpad</li>
                        <li>Menus, favourites and transaction codes</li>
                        <li>Finding documents and running standard reports</li>
                        <li>User settings and default values</li>
                    </ul>
                </div>
            </details>

            <!-- Module 02 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">02</span>
                    <span class="sap-module-title">Procure to pay process</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Purchase requisition and purchase order</li>
                        <li>Goods receipt and its accounting entry</li>
                        <li>Vendor invoice verification</li>
                        <li>GR/IR clearing</li>
                        <li>Outgoing payment to the vendor</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>ME21N</span><span>MIGO</span><span>MIRO</span>
                    </div>
                </div>
            </details>

            <!-- Module 03 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">03</span>
                    <span class="sap-module-title">Order to cash process</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Sales order and delivery</li>
                        <li>Goods issue and cost of goods sold entry</li>
                        <li>Billing and revenue posting</li>
                        <li>Incoming payment from the customer</li>
                        <li>Customer open items and line items</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>VA01</span><span>VF01</span><span>F-28</span><span>FBL5N</span>
                    </div>
                </div>
            </details>

            <!-- Module 04 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">04</span>
                    <span class="sap-module-title">General Ledger accounting</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>G/L account master data</li>
                        <li>Posting, parking and holding journal entries</li>
                        <li>Displaying, changing and reversing documents</li>
                        <li>Recurring entries</li>
                        <li>G/L balances and line item reports</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>FS00</span><span>FB50</span><span>FB08</span><span>FAGLL03</span>
                    </div>
                </div>
            </details>

            <!-- Module 05 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">05</span>
                    <span class="sap-module-title">Accounts payable business process</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Vendor master as a business partner</li>
                        <li>Vendor invoices and credit memos</li>
                        <li>Down payments to vendors</li>
                        <li>Automatic payment program</li>
                        <li>Vendor reconciliation and ageing</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>BP</span><span>FB60</span><span>F110</span><span>FBL1N</span>
                    </div>
                </div>
            </details>

            <!-- Module 06 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">06</span>
                    <span class="sap-module-title">Daily posting and period-end closing in management accounting</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Cost postings to cost centres</li>
                        <li>Manual reposting of costs</li>
                        <li>Assessment and distribution cycles</li>
                        <li>Period-end closing steps in controlling</li>
                        <li>Cost centre reports</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>KB11N</span><span>KSU5</span><span>KSB1</span>
                    </div>
                </div>
            </details>

            <!-- Module 07 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">07</span>
                    <span class="sap-module-title">Accruals and deferrals</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Accrual and deferral concepts</li>
                        <li>Month-end provisions for expenses</li>
                        <li>Posting accrual and deferral documents</li>
                        <li>Automatic reversal in the next period</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>FBS1</span><span>F.81</span>
                    </div>
                </div>
            </details>

            <!-- Module 08 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">08</span>
                    <span class="sap-module-title">Consolidation with a chart of accounts</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Operating, group and country charts of accounts</li>
                        <li>Mapping accounts to group accounts</li>
                        <li>A consolidated view across company codes</li>
                        <li>Intercompany eliminations: the basics</li>
                    </ul>
                </div>
            </details>

            <!-- Module 09 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">09</span>
                    <span class="sap-module-title">Multiple currencies</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Document currency and company code currency</li>
                        <li>Exchange rate types and maintenance</li>
                        <li>Posting foreign currency invoices</li>
                        <li>Realised exchange gain or loss on payment</li>
                        <li>Foreign currency valuation at period end</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>OB08</span><span>FAGL_FCV</span>
                    </div>
                </div>
            </details>

            <!-- Module 10 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">10</span>
                    <span class="sap-module-title">Trading partners</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>What a trading partner is</li>
                        <li>Linking group companies to business partners</li>
                        <li>Intercompany postings</li>
                        <li>Matching intercompany balances</li>
                    </ul>
                </div>
            </details>

            <!-- Module 11 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">11</span>
                    <span class="sap-module-title">Financial statement versions</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Balance sheet and P&amp;L structure</li>
                        <li>Assigning G/L accounts to report lines</li>
                        <li>Running the balance sheet and P&amp;L</li>
                        <li>Comparing periods and years</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>OB58</span><span>F.01</span>
                    </div>
                </div>
            </details>

            <!-- Module 12 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">12</span>
                    <span class="sap-module-title">Opening and closing periods</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Posting period variants</li>
                        <li>Opening and closing periods at month end</li>
                        <li>Special periods for year-end adjustments</li>
                        <li>Carrying forward balances to the new year</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>OB52</span><span>FAGLGVTR</span>
                    </div>
                </div>
            </details>

            <!-- Module 13 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">13</span>
                    <span class="sap-module-title">Fixed assets</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Asset classes and the asset master</li>
                        <li>Asset acquisition</li>
                        <li>Depreciation keys and the depreciation run</li>
                        <li>Asset transfer and retirement</li>
                        <li>Asset reports</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>AS01</span><span>AFAB</span><span>ABAVN</span>
                    </div>
                </div>
            </details>

            <!-- Module 14 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">14</span>
                    <span class="sap-module-title">Inventory valuation</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Standard price and moving average price</li>
                        <li>How goods movements post to finance</li>
                        <li>Price changes and revaluation</li>
                        <li>Stock value reports</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>MR21</span><span>CKM3</span><span>MB52</span>
                    </div>
                </div>
            </details>

            <!-- Module 15 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">15</span>
                    <span class="sap-module-title">Hire to retire process</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>The employee lifecycle in SAP</li>
                        <li>How payroll results post to finance</li>
                        <li>Salary payable and statutory deduction accounts</li>
                        <li>Employee advances and their settlement</li>
                    </ul>
                </div>
            </details>

            <!-- Module 16 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">16</span>
                    <span class="sap-module-title">Finance organisation structure and master data</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Client, company code and segment</li>
                        <li>Fiscal year variant</li>
                        <li>Customer and vendor master as business partners</li>
                        <li>House banks and bank accounts</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>BP</span><span>FS00</span>
                    </div>
                </div>
            </details>

            <!-- Module 17 -->
            <details class="sap-module">
                <summary>
                    <span class="sap-module-number">17</span>
                    <span class="sap-module-title">SAP controlling organisation</span>
                    <span class="sap-module-toggle"></span>
                </summary>
                <div class="sap-module-content">
                    <ul>
                        <li>Controlling area and its link to company codes</li>
                        <li>Cost centres and the cost centre hierarchy</li>
                        <li>Profit centres</li>
                        <li>Internal orders</li>
                        <li>Cost elements in S/4HANA</li>
                    </ul>
                    <div class="sap-module-codes">
                        <span>KS01</span><span>KE51</span><span>KO01</span>
                    </div>
                </div>
            </details>

        </div>
    </div>
</section>




<section class="sap-fico-audience-wrapper">
    <div class="sap-fico-audience-container">

        <div class="sap-fico-audience-heading">
            <h2>SAP FICO Career Path & Job Opportunities</h2>
        </div>

        <ul>
            <li>IT Professionals</li>
            <li>Non-IT Career Switchers</li>
            <li>Fresh Graduates</li>
            <li>Working Professionals</li>
            <li>Ops/Administrators/HR</li>
            <li>Developers</li>
            <li>BA/QA Engineers</li>
            <li>Cloud / Infra</li>
        </ul>

    </div>
</section>


<section class="sap-fico-gradient-cta">
    <div class="container">
        <div class="sap-fico-gradient-cta-box">

            <div class="sap-fico-gradient-rings sap-fico-rings-right">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-8">

                    <div class="sap-fico-gradient-cta-content">
                        <h2>
                            Not sure SAP FICO is for you?
                            <strong>Try a class first.</strong>
                        </h2>

                        <p>
                            Sit in on a free demo class at your nearest ICA centre and see how SAP works before you decide.
                        </p>
                    </div>

                </div>
                <div class="col-lg-4">
                    <a href="#form" class="sap-fico-gradient-cta-btn">
                        Book a free demo class
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="sap-hover-process">
    <div class="sap-hover-container">

        <!-- SECTION HEADING -->
        <div class="sap-hover-heading">
            <div class="sap-hover-eyebrow">PLACEMENT PROCESS</div>
            <h2>From your first class to your first interview</h2>
            <p>Six steps, in this order. Hover over a step to open it.</p>
        </div>

        <!-- PLACEMENT STEPS -->
        <div class="sap-hover-timeline">

            <!-- STEP 1 -->
            <div class="sap-hover-step">
                <div class="sap-hover-step-number">01</div>

                <div class="sap-hover-step-content">
                    <div class="sap-hover-step-label">STEP 1</div>
                    <h3>Live classes with business use cases</h3>

                    <div class="sap-hover-points">
                        <p>Trainer-led classes at your ICA centre</p>
                        <p>Real company scenarios, not just screens</p>
                        <p>Practice on SAP S/4HANA in every class</p>
                        <p>Doubt-clearing sessions</p>
                    </div>
                </div>

                <div class="sap-hover-collapsed">
                    <span class="sap-hover-vertical-title">Live classes</span>
                </div>
            </div>

            <!-- STEP 2 -->
            <div class="sap-hover-step">
                <div class="sap-hover-step-number">02</div>

                <div class="sap-hover-step-content">
                    <div class="sap-hover-step-label">STEP 2</div>
                    <h3>Assignments</h3>

                    <div class="sap-hover-points">
                        <p>Practice tasks based on classroom learning</p>
                        <p>Apply SAP concepts through guided exercises</p>
                        <p>Build confidence with regular practice</p>
                    </div>
                </div>

                <div class="sap-hover-collapsed">
                    <span class="sap-hover-vertical-title">Assignments</span>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="sap-hover-step">
                <div class="sap-hover-step-number">03</div>

                <div class="sap-hover-step-content">
                    <div class="sap-hover-step-label">STEP 3</div>
                    <h3>Project work</h3>

                    <div class="sap-hover-points">
                        <p>Work on practical SAP FICO scenarios</p>
                        <p>Understand business processes through projects</p>
                        <p>Apply your learning to practical situations</p>
                    </div>
                </div>

                <div class="sap-hover-collapsed">
                    <span class="sap-hover-vertical-title">Project work</span>
                </div>
            </div>

            <!-- STEP 4 -->
            <div class="sap-hover-step">
                <div class="sap-hover-step-number">04</div>

                <div class="sap-hover-step-content">
                    <div class="sap-hover-step-label">STEP 4</div>
                    <h3>Interview prep</h3>

                    <div class="sap-hover-points">
                        <p>Prepare for SAP FICO interview questions</p>
                        <p>Practise explaining your project work</p>
                        <p>Build confidence for job interviews</p>
                    </div>
                </div>

                <div class="sap-hover-collapsed">
                    <span class="sap-hover-vertical-title">Interview prep</span>
                </div>
            </div>

            <!-- STEP 5 -->
            <div class="sap-hover-step">
                <div class="sap-hover-step-number">05</div>

                <div class="sap-hover-step-content">
                    <div class="sap-hover-step-label">STEP 5</div>
                    <h3>Resume</h3>

                    <div class="sap-hover-points">
                        <p>Get guidance on preparing your resume</p>
                        <p>Highlight your SAP FICO skills and projects</p>
                        <p>Present your training and experience clearly</p>
                    </div>
                </div>

                <div class="sap-hover-collapsed">
                    <span class="sap-hover-vertical-title">Resume</span>
                </div>
            </div>

            <!-- STEP 6 -->
            <div class="sap-hover-step">
                <div class="sap-hover-step-number">06</div>

                <div class="sap-hover-step-content">
                    <div class="sap-hover-step-label">STEP 6</div>
                    <h3>Placement support</h3>

                    <div class="sap-hover-points">
                        <p>Placement support from your ICA centre</p>
                        <p>Interview opportunities through hiring partners</p>
                        <p>Guidance during your job search</p>
                    </div>
                </div>

                <div class="sap-hover-collapsed">
                    <span class="sap-hover-vertical-title">Placement support</span>
                </div>
            </div>

        </div>
    </div>
</section>



<section class="sap-certification-section">
    <div class="container">

        <!-- FIRST CERTIFICATE -->
        <div class="sap-certification-row">

            <div class="sap-certification-info">
                <div class="sap-certification-kicker">
                    <span></span>
                    CERTIFICATION DETAILS
                </div>

                <h3>A credential that names what you can actually do</h3>

                <div class="sap-certification-table-wrap">
                    <table class="sap-certification-table">
                        <tbody>
                            <tr>
                                <td>CERTIFICATE TITLE</td>
                                <td>SAP FICO S/4HANA (End User) <small class="sap-certification-pending">[confirm printed title]</small></td>
                            </tr>
                            <tr>
                                <td>ISSUED BY</td>
                                <td>ICA Edu Skills and the National Skill Development Corporation (NSDC), jointly, with both logos</td>
                            </tr>
                            <tr>
                                <td>HOW YOU EARN IT</td>
                                <td>Complete all 17 modules and assignments, then clear the final exam</td>
                            </tr>
                            <tr>
                                <td>DIGITAL COPY</td>
                                <td><span class="sap-certification-check">✓</span> Yes, shareable on LinkedIn</td>
                            </tr>
                            <tr>
                                <td>HARD COPY</td>
                                <td>Dispatched 7 to 10 days after the exam result</td>
                            </tr>
                            <tr>
                                <td>VALIDITY</td>
                                <td>No renewal required. It certifies the training you completed.</td>
                            </tr>
                            <tr>
                                <td>VERIFICATION</td>
                                <td><a href="https://student.icajobguarantee.com/verify/certificateverification.aspx" target="_blank">Students can verify it online ↗</a></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CERTIFICATE PREVIEW -->
            <div class="sap-certification-preview">
                <div class="sap-certification-preview-head">
                    <span class="sap-certification-status">
                        <span>✓</span> CERTIFIED
                    </span>
                    <span class="sap-certification-brand">ICA / NSDC</span>
                </div>

                <div class="sap-certification-image-frame">
                    <img src="/assets/images/cia-certificate.webp" alt="Sample of the ICA Edu Skills and NSDC SAP FICO certificate">
                </div>

                <div class="sap-certification-preview-footer">
                    <span class="sap-certification-file-icon">▤</span>
                    <div>
                        <strong>ICA / NSDC Certificate</strong>
                        <small>Sample certificate preview</small>
                    </div>
                    <span class="sap-certification-preview-check">✓</span>
                </div>
            </div>

        </div>

        <!-- SECOND CERTIFICATE -->
        <div class="sap-certification-row sap-certification-row-reverse">

            <!-- CERTIFICATE PREVIEW -->
            <div class="sap-certification-preview sap-certification-preview-gold">
                <div class="sap-certification-preview-head">
                    <span class="sap-certification-status sap-certification-status-gold">
                        <span>✓</span> COURSE COMPLETION
                    </span>
                    <span class="sap-certification-brand">SAP EDUCATION</span>
                </div>

                <div class="sap-certification-image-frame">
                    <img src="/assets/images/sap-certificate.webp" alt="Sample of the SAP FICO User course completion certificate issued under the SAP Education Site License Programme">
                </div>

                <div class="sap-certification-preview-footer">
                    <span class="sap-certification-file-icon">▤</span>
                    <div>
                        <strong>SAP Course Completion</strong>
                        <small>Sample certificate preview</small>
                    </div>
                    <span class="sap-certification-preview-check sap-certification-gold-check">✓</span>
                </div>
            </div>

            <div class="sap-certification-info">
                <div class="sap-certification-kicker sap-certification-kicker-gold">
                    <span></span>
                    PLUS AN SAP CERTIFICATE
                </div>

                <h3>SAP course completion certificate</h3>

                <div class="sap-certification-table-wrap">
                    <table class="sap-certification-table">
                        <tbody>
                            <tr>
                                <td>CERTIFICATE TITLE</td>
                                <td>Course completion certificate: SAP FICO User</td>
                            </tr>
                            <tr>
                                <td>ISSUED UNDER</td>
                                <td>SAP Education Site License Programme. ICA is a member of the SAP Student Academy Program.</td>
                            </tr>
                            <tr>
                                <td>IDENTIFIERS</td>
                                <td>An SAP DSL ID and a certificate number on every certificate</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</section>




<section class="sap-compare-section">
    <div class="sap-compare-container">

        <div class="sap-compare-heading">
            <span class="sap-compare-tag">WHY CHOOSE ICA?</span>
            <h2>ICA SAP course vs other SAP training institutes</h2>
            <p>What you get here, compared with what most institutes offer.</p>
        </div>

        <div class="sap-compare-table">

            <div class="sap-compare-header">
                <div class="sap-compare-feature-heading">FEATURE</div>
                <div class="sap-compare-ica-heading">
                    <span class="sap-compare-heading-icon">✓</span>
                    ICA SAP FICO Course
                    <small>Our approach</small>
                </div>
                <div class="sap-compare-other-heading">
                    Other SAP training institutes
                </div>
            </div>

            <!-- 01 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">01</span>
                    <strong>Real-World Implementation</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Business cases run end to end on SAP S/4HANA, from purchase order to month-end close</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Mostly screen-by-screen demos with little business context</p>
                </div>
            </div>

            <!-- 02 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">02</span>
                    <strong>Subject Matter Experts</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Trainers with hands-on SAP FICO work experience</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Often generalist trainers who teach many modules</p>
                </div>
            </div>

            <!-- 03 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">03</span>
                    <strong>2026 Ready Curriculum</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Built on S/4HANA: Fiori, Business Partner and the Universal Journal</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Material often still based on older ECC screens</p>
                </div>
            </div>

            <!-- 04 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">04</span>
                    <strong>Daily and Weekly Assignments</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>A practice task after every class and a weekly assessment</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Assignments, if any, near the end of the course</p>
                </div>
            </div>

            <!-- 05 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">05</span>
                    <strong>End-to-End Lifecycle</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Procure to pay, order to cash, hire to retire, month end and year end</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Topics taught one by one, without the full flow</p>
                </div>
            </div>

            <!-- 06 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">06</span>
                    <strong>Interview Readiness</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Mock interviews, SAP FICO question practice and project walk-throughs</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Interview prep limited, or charged extra</p>
                </div>
            </div>

            <!-- 07 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">07</span>
                    <strong>Placement Support</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Placement cell at your ICA centre and interview calls from hiring partners</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Job links shared on a group</p>
                </div>
            </div>

            <!-- 08 -->
            <div class="sap-compare-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">08</span>
                    <strong>Training Support</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Doubt-clearing sessions and your trainer in the room</p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Support by email or chat only</p>
                </div>
            </div>

            <!-- 09 -->
            <!-- <div class="sap-compare-row sap-compare-last-row">
                <div class="sap-compare-feature">
                    <span class="sap-compare-index">09</span>
                    <strong>Affordable Fees</strong>
                </div>
                <div class="sap-compare-ica">
                    <span class="sap-compare-status sap-compare-yes">✓</span>
                    <p>Student-friendly fee with instalment options <span class="sap-compare-confirm">[confirm]</span></p>
                </div>
                <div class="sap-compare-other">
                    <span class="sap-compare-status sap-compare-neutral">—</span>
                    <p>Fees vary widely, with extras often charged separately</p>
                </div>
            </div> -->

        </div>

    </div>
</section>


<section class="sap-fees-section">
    <div class="sap-fees-container">

        <div class="sap-fees-content">

            <h2 class="sap-fees-title">SAP FICO course fees</h2>

            <p class="sap-fees-description">
                The fee depends on your centre and on whether you choose classroom or hybrid.
                Share your pincode and we send the exact fee for your nearest centre on WhatsApp.
            </p>

            <h3 class="sap-fees-subtitle">Included in the fee</h3>

            <div class="sap-fees-list">

                <div class="sap-fees-list-item">
                    <span class="sap-fees-check"></span>
                    <p>Trainer-led classroom sessions</p>
                </div>

                <div class="sap-fees-list-item">
                    <span class="sap-fees-check"></span>
                    <p>Practice on an SAP S/4HANA system at the centre</p>
                </div>

                <div class="sap-fees-list-item">
                    <span class="sap-fees-check"></span>
                    <p>Study material and a T-code sheet</p>
                </div>

                <div class="sap-fees-list-item">
                    <span class="sap-fees-check"></span>
                    <p>ICA and NSDC certificate, plus the SAP course completion certificate</p>
                </div>

                <div class="sap-fees-list-item">
                    <span class="sap-fees-check"></span>
                    <p>Resume help, mock interviews and placement support from your centre</p>
                </div>

            </div>

        </div>

        <div class="sap-fees-contact">

            <div class="sap-fees-contact-label">
                EXACT FEE FOR YOUR CENTRE
            </div>

            <h3 class="sap-fees-contact-title">
                One message, and you have the full fee breakup
            </h3>

            <p class="sap-fees-contact-description">
                Tell us your pincode on WhatsApp and a counsellor from your nearest centre
                replies with the fee and instalment options.
            </p>

            <a href="#banner-form" class="sap-fees-whatsapp-btn">
                Get my fee
            </a>

            <p class="sap-fees-call">
                Or call
                <a href="tel:8450006000">+91 84500 06000</a>
            </p>

        </div>

    </div>
</section>


    
    

    @include('common.faq')

@endsection

@section('script')

@endsection