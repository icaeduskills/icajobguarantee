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
                            <h1>{{(isset($contentMain)) ? $contentMain->name : "Default Page" }} {{ $contentMain->first_line }}</h1>
                        </div>

                        <p class="sub-text">{!! (isset($contentMain)) ? $contentMain->excerpt : "Default Description" !!}</p>

                        <div class="row mt-3">

                            <div class="col-lg-8">
                                <div class="banner-logo-wrapper">
                                    <h4>Our Certification Partners</h4>
                                    {!! $contentMain->certification_partners !!}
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


    

<section class="sap-fico-skills-section">
    <div class="container">

        <!-- SECTION HEADING -->
        <div class="sap-fico-skills-heading">
            <span class="sap-fico-skills-subtitle">PRACTICAL LEARNING OUTCOMES</span>
            <h2>What You Will Be Able to Do <span>After the Course</span></h2>
            <p>{{ $contentMain->learning_outcomes_sub }}</p>
        </div>

        <!-- SKILLS CONTENT -->
        <div class="row align-items-center">

            <!-- LEFT SIDE -->
            <div class="col-lg-4 col-md-12">
                <div class="sap-fico-skills-intro">

                    <div class="sap-fico-skills-intro-icon">
                        <i class="ri-graduation-cap-line"></i>
                    </div>

                    {!! $contentMain->learning_outcomes_first !!}

                    <div class="sap-fico-skills-intro-bottom">
                    </div>

                    <div class="sap-fico-skills-intro-decoration"></div>

                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-lg-8 col-md-12">
                <div class="sap-fico-skills-list-wrapper">

                 {!! $contentMain->learning_outcomes_second !!}

                </div>
            </div>

        </div>

    </div>
</section>






<section class="sap-fico-audience-wrapper">
        <div class="sap-fico-audience-container">

            <div class="sap-fico-audience-heading">
                <h2>Who Should Join {{(isset($contentMain)) ? $contentMain->name : "Default Page" }} Training Program</h2>
            </div>
            {!! $contentMain->who_should_join_description !!}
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

            @foreach($carriculams as $key => $carriculam)
            @if($carriculam->name)
                <!-- Module 01 -->
                <details class="sap-module">
                    <summary>
                        <span class="sap-module-number">{{ ($key < "9") ? "0" : ""}}{{$key + 1}}</span>
                        <span class="sap-module-title">{{$carriculam->name}}</span>
                        <span class="sap-module-toggle"></span>
                    </summary>
                    <div class="sap-module-content">
                        <ul>
                            @foreach(json_decode($carriculam->lecture) as $key => $lecture)
                            <li>
                                {!! $lecture !!}
                            </li>
                            @endforeach
                        </ul>
                        <div>
                            @if($carriculam->benefits)
                                <h4 class="benefit-title"> Module Benefit </h4>
                                <div class="benefit-content">
                                    {!! $carriculam->benefits !!}
                                </div>
                            @endif
                        </div>
                    </div>
                </details>
            @endif
            @endforeach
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
            <ul>
                <li>
                    <strong>01</strong>
                    <p>STEP 1</p>
                    <h3>Live classes with business use cases</h3>
                    <p>Trainer-led classes at your ICA centre</p>
                    <p>Real company scenarios, not just screens</p>
                    <p>Practice on SAP S/4HANA in every class</p>
                    <p>Doubt-clearing sessions</p>
                    <strong>Live classes</strong>
                </li>
                <li>
                    <strong>02</strong>
                    <p>STEP 2</p>
                    <h3>Assignments</h3>
                    <p>Practice tasks based on classroom learning</p>
                    <p>Apply SAP concepts through guided exercises</p>
                    <p>Build confidence with regular practice</p>
                    <strong>Assignments</strong>
                </li>
                <li>
                    <strong>03</strong>
                    <p>STEP 3</p>
                    <h3>Project work</h3>
                    <p>Work on practical SAP FICO scenarios</p>
                    <p>Understand business processes through projects</p>
                    <p>Apply your learning to practical situations</p>
                    <strong>Project work</strong>
                </li>
                <li>
                    <strong>04</strong>
                    <p>STEP 4</p>
                    <h3>Interview prep</h3>
                    <p>Prepare for SAP FICO interview questions</p>
                    <p>Practise explaining your project work</p>
                    <p>Build confidence for job interviews</p>
                    <strong>Interview prep</strong>
                </li>
                <li>
                    <strong>05</strong>
                    <p>STEP 5</p>
                    <h3>Resume</h3>
                    <p>Get guidance on preparing your resume</p>
                    <p>Highlight your SAP FICO skills and projects</p>
                    <p>Present your training and experience clearly</p>
                    <strong>Resume</strong>
                </li>
                <li>
                    <strong>06</strong>
                    <p>STEP 6</p>
                    <h3>Placement support</h3>
                    <p>Placement support from your ICA centre</p>
                    <p>Interview opportunities through hiring partners</p>
                    <p>Guidance during your job search</p>
                    <strong>Placement support</strong>
                </li>
            </ul>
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
            <table>
                <thead>
                    <tr>
                        <th scope="col">FEATURE</th>
                        <th scope="col">
                            <strong>✓</strong>
                            ICA SAP FICO Course
                            <small>Our approach</small>
                        </th>
                        <th scope="col">
                            Other SAP training institutes
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th scope="row">
                            <strong>01</strong>
                            <strong>Real-World Implementation</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Business cases run end to end on SAP S/4HANA, from purchase order to month-end close</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Mostly screen-by-screen demos with little business context</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>02</strong>
                            <strong>Subject Matter Experts</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Trainers with hands-on SAP FICO work experience</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Often generalist trainers who teach many modules</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>03</strong>
                            <strong>2026 Ready Curriculum</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Built on S/4HANA: Fiori, Business Partner and the Universal Journal</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Material often still based on older ECC screens</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>04</strong>
                            <strong>Daily and Weekly Assignments</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>A practice task after every class and a weekly assessment</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Assignments, if any, near the end of the course</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>05</strong>
                            <strong>End-to-End Lifecycle</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Procure to pay, order to cash, hire to retire, month end and year end</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Topics taught one by one, without the full flow</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>06</strong>
                            <strong>Interview Readiness</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Mock interviews, SAP FICO question practice and project walk-throughs</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Interview prep limited, or charged extra</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>07</strong>
                            <strong>Placement Support</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Placement cell at your ICA centre and interview calls from hiring partners</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Job links shared on a group</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">
                            <strong>08</strong>
                            <strong>Training Support</strong>
                        </th>
                        <td>
                            <strong>✓</strong>
                            <p>Doubt-clearing sessions and your trainer in the room</p>
                        </td>
                        <td>
                            <strong>—</strong>
                            <p>Support by email or chat only</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
</section>


<section class="sap-fees-section">
    <div class="sap-fees-container">

        <div class="sap-fees-content">

            <div class="sap-fees-section-heading">
                <h2>SAP FICO course fees</h2>

                <p>
                    The fee depends on your centre and on whether you choose classroom or hybrid.
                    Share your pincode and we send the exact fee for your nearest centre on WhatsApp.
                </p>
            </div>

            <h3 class="sap-fees-subtitle">Included in the fees</h3>

            <div class="sap-fees-list">
                <ul>
                    <li>
                        <p>Trainer-led classroom sessions</p>
                    </li>
                    <li>
                        <p>Practice on an SAP S/4HANA system at the centre</p>
                    </li>
                    <li>
                        <p>Study material and a T-code sheet</p>
                    </li>
                    <li>
                        <p>ICA and NSDC certificate, plus the SAP course completion certificate</p>
                    </li>
                    <li>
                        <p>Resume help, mock interviews and placement support from your centre</p>
                    </li>
                </ul>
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



<!--<section class="course-location-section">-->
<!--        <div class="container">-->
<!--            <div class="row">-->
<!--                <div class="col-lg-12">-->
<!--                    <h2>Find Excel Course In Your City</h2>-->
<!--                </div>-->
<!--                <div class="col-lg-12">-->
<!--                    <ul>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-kolkata" target="_blank">-->
<!--                                Advance excel course in kolkata-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-delhi" target="_blank">-->
<!--                                Advanced excel course in Delhi-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-mumbai" target="_blank">-->
<!--                                Advanced excel course in mumbai-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-chennai" target="_blank">-->
<!--                                Advanced excel course in Chennai-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-hyderabad" target="_blank">-->
<!--                                Advanced excel course in Hyderabad-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-ahmedabad" target="_blank">-->
<!--                                Advanced excel course in Ahmedabad-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-bangalore" target="_blank">-->
<!--                                Advanced excel course in Bangalore-->
<!--                            </a>-->
<!--                        </li>-->
<!--                        <li>-->
<!--                            <a href="https://www.icajobguarantee.com/location/advanced-excel-course-in-pune" target="_blank">-->
<!--                                Advanced excel course in Pune-->
<!--                            </a>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </section>-->


    
    

    @include('common.faq')

@endsection

@section('script')

@endsection