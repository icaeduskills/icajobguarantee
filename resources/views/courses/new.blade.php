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
                <h2>Who Should Join {{ $contentMain->course_short_name }} Training Program</h2>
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
                      {!! $contentMain->course_cta !!}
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
                <strong>{{ $contentMain->no_of_module }}</strong>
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
            <h2>{{ $contentMain->career_path_title }}</h2>
        </div>
        {!! $contentMain->career_path_description !!}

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
                       {!! $contentMain->course_cta_two !!}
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
            <h2>{{ $contentMain->placement_process_title }}</h2>
            <p>{{ $contentMain->placement_process_subtitle }}</p>
        </div>

        <!-- PLACEMENT STEPS -->
        <div class="sap-hover-timeline">
            {!! $contentMain->placement_process_description !!}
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
                                <td>{{ $contentMain->course_short_name }} <small class="sap-certification-pending"></small></td>
                            </tr>
                            <tr>
                                <td>ISSUED BY</td>
                                <td>ICA Edu Skills and the National Skill Development Corporation (NSDC), jointly, with both logos</td>
                            </tr>
                            <tr>
                                <td>HOW YOU EARN IT</td>
                                <td>Complete all {{ $contentMain->no_of_module }} modules and assignments, then clear the final exam</td>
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
                    <img src="{{ url('/public/custom-fields/images/certificates/' . $contentMain->nsdc_certificate_image) }}">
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
                </div>

                <div class="sap-certification-image-frame">
                    <img src="{{ url('/public/custom-fields/images/certificates/' . $contentMain->course_certificate_image) }}">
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

                <h3>{{ $contentMain->course_certificate_title }}</h3>

                <div class="sap-certification-table-wrap">
                    {!! $contentMain->course_certificate_description !!}
                </div>
            </div>

        </div>

    </div>
</section>


<section class="sap-compare-section">
    <div class="sap-compare-container">

        <div class="sap-compare-heading">
            <span class="sap-compare-tag">WHY CHOOSE ICA?</span>
            <h2>{{ $contentMain->why_choose_title }}</h2>
            <p>{{ $contentMain->why_choose_subtitle }}</p>
        </div>

        <div class="sap-compare-table">
            {!! $contentMain->why_choose_description !!}
        </div>

    </div>
</section>


<section class="sap-fees-section">
    <div class="sap-fees-container">

        <div class="sap-fees-content">

            <div class="sap-fees-section-heading">
                <h2>{{(isset($contentMain)) ? $contentMain->name : "Default Page" }} fees</h2>

                <p> {{ $contentMain->fees_subtitle }} </p>
            </div>

            <h3 class="sap-fees-subtitle">Included in the fees</h3>

            <div class="sap-fees-list">{!! $contentMain->fees_description !!}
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


<section class="course-location-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2>Find {{ $contentMain->course_short_name }} In Your City</h2>
                </div>
                <div class="col-lg-12">
                  {!! $contentMain->course_in_your_city !!} 
                </div>
            </div>
        </div>
    </section>
    

    @include('common.faq')

@endsection

@section('script')

@endsection