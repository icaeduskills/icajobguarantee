@extends('layouts.ad-main')
    @section('content')
    {{$contentMain->sendBrochure = null}}
	<style>
		.sticky-footer{
			display:none;
		}
	</style>
<!-- Start of Header section
	============================================= -->
	<header>
		<div id="main-menu"  class="main-menu-container header-style-2">
			
			<div class="main-menu">
				<div class="container">
					<div class="navbar-default">
						<div class="navbar-header float-left">
							<a class="navbar-brand text-uppercase" href="javascript:void(0)"><img src="{{ url('assets/images/logo.png') }}" alt="ICA Edu Skills"></a>
								
						</div><!-- /.navbar-header -->						
						
						<!-- Collect the nav links, forms, and other content for toggling -->
						<nav class="navbar-menu float-right">
							<div class="nav-menu ul-li">
								<ul>
									@foreach ($adHeaderMenu as $key => $menuItem)
										<li class="">
											<a href="{{ url($key) }}">{{ $menuItem }}</a>
										</li>
									@endforeach
								</ul>
							</div>
						</nav>

						<div class="mobile-menu">
							<div class="logo"><a href="javascript:void(0)"><img src="{{ url('assets/img/logo/logo.png') }}" alt="Logo"></a></div>
							<nav>
								<ul>
									@foreach ($adHeaderMenu as $key => $menuItem)
										<li class="">
											<a href="{{ url($key) }}">{{ $menuItem }}</a>
										</li>
									@endforeach
								</ul>
							</nav>

						</div>
					</div>
				</div>
			</div>
		</div>
	</header>	
<!-- Start of Header section
	============================================= -->
    <section id="breadcrumb" class="ad-page-banner relative-position backgroud-style" style="background-image: url({{ (isset($contentMain->banner_image))?getSizedImage('',$contentMain->banner_image):url('assets/img/banner/brt-1.jpg') }});" >
		<div class="container">
			<div class="row">
				<div class="col-md-7">
					<div class="ad-banner-content">
						<div class="ad-banner-title">
							<h1>Go Straight To Success, Your Stairway To A Job Begins Here</h1>
						</div>
						<div class="ad-banner-sub-title">
							<h2>Ensure Your Career With India’s 1st & Only 100 % Job Guarantee Courses in Accounts, Finance, Banking & Taxation</h2>
						</div>
						<div class="ad-banner-description">
							{!!(isset($contentMain))?$contentMain->description:"Course description" !!}
						</div>
					</div>
				</div>
				<div class="col-md-5">
					<div class="highlighted-content-wrapper text-center">
						<div class="ad_banner_form_wrapeer" >
							<div class="register-fomr-title text-center">
								<h3 class="bold-font"><span>Know your</span> Career Opportunity.</h3>
							</div>
							<div class="register-form-area text-left" >
							<form id="banner_lead_capture_form" class="lead_form" action="{{ route('lam-page-form-submit') }}" method="POST">
								@csrf
								<div class="form_process" >
									<div class="lead_steps step1 active" > 
										@csrf
										<div class="contact-info formFieldName">
											<input id="formFieldName" name="name" type="text" placeholder="Enter Your Name" autocomplete="off" required>
										</div>
										<div class="contact-info formFieldEmail">
											<input id="formFieldEmail" name="email" type="email" placeholder="Enter Your Email" autocomplete="off" required>
										</div>
										<div class="contact-info formFieldMobile">
											<input id="formFieldMobile" name="mobile" type="number" placeholder="Enter Your Mobile" autocomplete="off" min="6000000000" max="9999999999" required>
										</div>
										<div class="contact-info formFieldPincode">
											<input id="formFieldPincode" name="pincode" type="number" placeholder="Enter Your Address Pincode" min="100000" max="999999" autocomplete="off" required>
										</div>
										@if(isset($_GET['city']))
											<select class="center" name="center" required>
												<option value="">Select Center</option>
												@foreach(getCenterByCityId($_GET['city']) as $value)
													<option value="{{$value->name}}" data-id="{{$value->id}}"> {{$value->name}} </option>
												@endforeach
											</select>
										@endif

										@if(isset($_GET['state']))
											<select class="center" name="center" required>
												<option value="">Select Center</option>
												@foreach(getCenterByStateId($_GET['state']) as $value)
													<option value="{{$value->name}}" data-id="{{$value->id}}"> {{$value->name}} </option>
												@endforeach
											</select>
										@endif

										@if(isset($_GET['bucket']))
											<select class="center" name="center" required>
												<option value="">Select Center</option>
												@foreach(getCenterByBucket($_GET['bucket']) as $value)
													<option value="{{$value->name}}" > {{$value->name}} </option>
												@endforeach
											</select>
										@endif

										@if(isset($center))
											<input type="hidden" name="center" value="{{ (isset($center) )?$center:'' }}">
										@endif
										<input type="hidden" name="course_id" value="">
										<input type="hidden" name="brochure_id" value="">
										<div class="contact-info formFieldInstitute">
											<input id="formFieldInstitute" name="institute" type="text" placeholder="Enter your school/college name" autocomplete="off">
										</div>
										<div class="contact-info formFielQualification">
											<select name="qualification" id="formFielQualification" class="form-control">
												<option value="">Hightest Qualification</option>
												<option class="form-select-option" value="Class XI">Class XI</option>
												<option class="form-select-option" value="Class XII">Class XII</option>
												<option class="form-select-option" value="B.Com">B.Com</option>
												<option class="form-select-option" value="B.Sc">B.Sc</option>
												<option class="form-select-option" value="BA">BA</option>
												<option class="form-select-option" value="BBA">BBA</option>
												<option class="form-select-option" value="M.Com">M.Com</option>
												<option class="form-select-option" value="M.Sc">M.Sc</option>
												<option class="form-select-option" value="MA">MA</option>
												<option class="form-select-option" value="MBA">MBA</option>
												<option class="form-select-option" value="Others">Others</option>
											</select>
										</div>
										<div class="form-group disclaimer text-left">
											<p style="margin:0">
												<input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox" class="" checked="">  I agree to receive updates on <i class="fa fa-whatsapp" style="color: green;"></i> whatsapp. 
											</p>
											<p>
												<input style="margin-left: 0;width: auto;vertical-align: middle;height: auto;" type="checkbox" class="" checked=""> I agree to <a href="/privacy-policy" target="_blank">Privacy Policy</a> &amp; overriding DNC/NDNC request for Call/SMS. 
											</p>
										</div>
									</div>
									<div class="lead_steps step2">
										<div class="otp-content">
											<h4 class="otp-heading"> OTP Verification </h4>
											<p class="message"> <span class="message"> Enter the OTP you receive at </span> +91 XXXXXX<span
													class="lastDigit"></span> <span class="changeGivenNumber"> (Change) </span> </p>
											<p class="response_status" style="color: #000;"></p>
										</div>
										<div class="contact-info">
											<input class="verify_otp" name="verify_otp" type="text" placeholder="Enter One Time Password"
												autocomplete="off">
										</div>
										<div class="otp-content">
											<p class="message"> Did not receive OTP?
												<span class="countdown_label"> Resend in <span class="countdown">59</span> Sec </span>
												<a class="resendOtp display-none" href="javascript:void(0)"> Resend OTP </a>
											</p>
										</div>
									</div>
									<div class="nws-button text-center white text-capitalize">
										<button class="submit_classroom_lead_generation_form form_step_1" type="submit" disabled>Apply Now <i
												class="fas fa-arrow-right"> </i> </button>
										<img src="{{ url('/assets/images/loader.gif') }}" style="width: 42px; display:none;" class="checkout_loader">
									</div>
									<!-- Mendetory Fields -->
									<input type="hidden" class="formFieldOtpResponse" value="">
									<input type="hidden" class="lead_id" name="lead_id" value="">
									<input type="hidden" name="utm_campaign" value="{{ getUtmCampaign(isset($contentMain->utm_campaign) ? $contentMain->utm_campaign : null) }}">
									<input type="hidden" name="utm_source" value="Seminar">
									<input type="hidden" name="lead_type" value="{{ getCommunicationMedium(isset($contentMain->lead_type) ? $contentMain->lead_type : null) }}">
									<input type="hidden" name="utm_term" value="{{ (isset($_GET['utm_term'])) ? $_GET['utm_term'] : '' }}">
									<input type="hidden" name="utm_device" value="{{ (isset($_GET['utm_device'])) ? $_GET['utm_device'] : '' }}">
									<input type="hidden" name="utm_adgroup" value="{{(isset($_GET['utm_adgroup'])) ? $_GET['utm_adgroup'] : ''}}">
									<input type="hidden" name="utm_content" value="{{(isset($_GET['utm_content'])) ? $_GET['utm_content'] : ''}}">
									<input type="hidden" name="utm_creative" value="{{(isset($_GET['utm_creative'])) ? $_GET['utm_creative'] : ''}}">
									<input type="hidden" name="utm_adset" value="{{(isset($_GET['utm_adset'])) ? $_GET['utm_adset'] : ''}}">
									<!-- Optional | Only For Franchise -->
									<input type="hidden" name="store_area" value="{{ isset($contentMain->store_area) ? $contentMain->store_area : '1' }}">
									<input type="hidden" name="ref_code" value="{{ (isset($_GET['ref'])) ? $_GET['ref'] : '' }}">
									<input type="hidden" name="gclid" value="{{ (isset($_GET['gclid'])) ? $_GET['gclid'] : '' }}">
									<input type="hidden" name="fbclid" value="{{ (isset($_GET['fbclid'])) ? $_GET['fbclid'] : '' }}">
									<input type="hidden" name="whatsapp_campaign_name"
										value="{{ isset($contentMain->whatsapp_campaign_name) ? $contentMain->whatsapp_campaign_name : null }}">
									<input type="hidden" name="whatsapp_batch_name"
										value="{{ isset($contentMain->whatsapp_batch_name) ? $contentMain->whatsapp_batch_name : null }}">
									<input type="hidden" name="whatsapp_template_name"
										value="{{ isset($contentMain->whatsapp_template_name) ? $contentMain->whatsapp_template_name : null }}">
									<input type="hidden" name="email_template"
										value="{{ isset($contentMain->email_template) ? $contentMain->email_template : null }}">
									<input type="hidden" name="source_url" value="{{ url()->current() }}">
									{{ csrf_field() }}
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
	</section>

	<!-- Start of Search Courses
		============================================= -->
		<section id="usp" class="search-course-section search-course-secound">
			<div class="container">
				<div class="search-counter-up">
					<div class="row">
						<div class="col-md-3">
							<div class="counter-icon-number "  >
								<div class="counter-icon">
									<i class="text-gradiant flaticon-graduation-hat"></i>
								</div>
								<div class="counter-number">
									<span class="counter-count bold-font">53260</span><span>+</span>
									<p>Jobs In Naukri</p>
								</div>
							</div>
						</div>
						<!-- /counter -->

						<div class="col-md-3">
							<div class="counter-icon-number "  >
								<div class="counter-icon">
									<i class="text-gradiant flaticon-book"></i>
								</div>
								<div class="counter-number">
									<span class="counter-count bold-font">37642</span><span>+</span>
									<p>Jobs In Linkedin</p>
								</div>
							</div>
						</div>
						<!-- /counter -->

						<div class="col-md-3">
							<div class="counter-icon-number "  >
								<div class="counter-icon">
									<i class="text-gradiant flaticon-favorites-button"></i>
								</div>
								<div class="counter-number">
									<span class="counter-count bold-font">13194</span><span>+</span>
									<p>Jobs In Timejobs</p>
								</div>
							</div>
						</div>
						<!-- /counter -->

						<div class="col-md-3">
							<div class="counter-icon-number "  >
								<div class="counter-icon">
									<i class="text-gradiant flaticon-group"></i>
								</div>
								<div class="counter-number">
									<span class="counter-count bold-font">20000</span><span>/mo</span>
									<p>Average Salary</p>
								</div>
							</div>
						</div>
						<!-- /counter -->
					</div>
				</div>
			</div>
		</section>
	<!-- End of Search Courses
		============================================= -->

	<!-- Hightlists section
		============================================= -->
		<section id="about" class="highlights-section">
			<div class="container">
				<div class="row">
					<div class="col-md-5 mb20 text-center">
						<img src="https://www.icajobguarantee.com/assets/img/left-image.png">
					</div>
					<div class="col-md-7 mt10">
						<div class="section-title mb20 headline text-center">
							<span class="subtitle text-uppercase">Key Highlights </span>
							<h3>Best Prefferd<span> Modules.</span></h3>
						</div>
						<div class="row text-center">
							<div class="col-md-4 col-6"> 
								<div class="key-highlights" >
									<img src="{{ url('assets/img/icons/tick.png')}}" >
									<h6> 100% Job Guarantee </h6>
								</div>
							</div>
							<div class="col-md-4 col-6"> 
								<div class="key-highlights" >
									<img src="{{ url('assets/img/icons/tick.png')}}" >
									<h6> Triple Certification </h6>
								</div>
							</div>
							<div class="col-md-4 col-6"> 
								<div class="key-highlights" >
									<img src="{{ url('assets/img/icons/tick.png')}}" >
									<h6> Interactive E-Classes </h6>
								</div>
							</div>
							<div class="col-md-4 col-6"> 
								<div class="key-highlights" >
									<img src="{{ url('assets/img/icons/tick.png')}}" >
									<h6> Any Time Job Card Facility </h6>
								</div>
							</div>
							<div class="col-md-4 col-6"> 
								<div class="key-highlights" >
									<img src="{{ url('assets/img/icons/tick.png')}}" >
									<h6> Mock Interviews </h6>
								</div>
							</div>
							<div class="col-md-4 col-6"> 
								<div class="key-highlights" >
									<img src="{{ url('assets/img/icons/tick.png')}}" >
									<h6> 90% Practical + 10% Theory </h6>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>

	<!-- End Hightlists section
	============================================= -->
	<!-- Start secound testimonial section
		============================================= -->
	<section id="recruiters" class="sponsor-section">
		<div class="container">
			<div class="section-title mb35 headline text-center">
				<span class="subtitle text-uppercase">Student Placement</span>
				<h3>Our Alumni <span>Worked At.</span></h3>
			</div>
			<div class="row" >
				@foreach(getRecruiters() as $value)
					<div class="col-md-2 col-lg-2 col-6 mt10 mb20" >
						<div class="placement-grid" >
							<img src="{{ (isset($value->featured_image))?getSizedImage('',$value->featured_image):'https://dummyimage.com/140x140' }}" alt="">		
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</section>
	<!-- End secound testimonial section
		============================================= -->
		<!-- Start of best course
	============================================= -->

	<!-- Start of testimonial secound section
	============================================= -->
	<section id="certificate" class="certification-section">
		<div class="container">
			<div class="certificate-slide">
				<div class="section-title mb20 headline text-center">
					<span class="subtitle text-uppercase">Certification</span>
					<h3>Issued<span> Certificates.</span></h3>
				</div>
				<section>
    <div class="row">

        <div class="col-md-3 mt10 mb20 text-center">
            <img src="https://www.icajobguarantee.com/public/upload/2023-08-23/CIA-Plus-Certificate.webp" alt="">
        </div>

        <div class="col-md-3 mt10 mb20 text-center">
            <img src="https://www.icajobguarantee.com/public/upload/2023-05-12/sap-certificate.png" alt="">
        </div>

        <div class="col-md-3 mt10 mb20 text-center">
            <img src="https://www.icajobguarantee.com/public/upload/2024-05-24/ms-office-course-certification.webp" alt="">
        </div>

        <div class="col-md-3 mt10 mb20 text-center">
            <img src="https://www.icajobguarantee.com/public/upload/2024-09-23/zoho-books-certification.webp" alt="">
        </div>

    </div>
	</section>
	<!-- End  of testimonial secound section
	============================================= -->

	<!-- Start of testimonial secound section
	============================================= -->
	<section id="galleries" class="galleries-section">
		<div class="container">
			<div class="testimonial-slide">
				<div class="section-title mb20 headline text-center">
					<span class="subtitle text-uppercase">galleries</span>
					<h3>Classroom<span> Views.</span></h3>
				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="photo-list ul-li">
							<ul>
							@foreach(getGallery() as $key => $gallery)
								<li>
									<img src="{{ getSizedImage('',$gallery->image_id) }}" alt="">
									<div class="blakish-overlay"></div>
									<div class="pop-up-icon">
										<a href="{{ getSizedImage('',$gallery->image_id) }}" data-lightbox="roadtrip">
											<i class="fas fa-search"></i>
										</a>
									</div>
								</li>
							@endforeach
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- End  of testimonial secound section
	============================================= -->

	<!-- Start of testimonial secound section
	============================================= -->
	<section id="alumni" class="testimonial_2_section">
		<div class="container">
			<div class="testimonial-slide">
				<div class="section-title mb20 headline text-center">
					<span class="subtitle text-uppercase">Testimonial</span>
					<h3>Student<span> Speaks.</span></h3>
				</div>
				<div  id="testimonial-slide-item" class="testimonial-slide-area">
					@foreach(getTestimonials() as $testimonial)						
					<div class="student-qoute">
						<div class="course-pic relative-position text-center">
							<div class="circle-img">
								<img src="{{ (($testimonial->featured_image))?getSizedImage('',$testimonial->featured_image):'https://dummyimage.com/140x140' }}" alt="">	
							</div>					
						</div>
						{!! $testimonial->comment !!}
						<div class="student-name-designation">
							<span class="st-name bold-font">{{ $testimonial->name }}</span>
							<span class="st-designation">{{ $testimonial->dasignation }}</span>
						</div>
						<div class="alumni-placed-at text-center">
							<img src="{{ isset(getRecruterById($testimonial->placed_at)->featured_image)?getSizedImage('',getRecruterById($testimonial->placed_at)->featured_image):'' }}"  Alt="">
						</div>
					</div>
					@endforeach
				</div>
			</div>
		</div>
	</section>
	<!-- End  of testimonial secound section
	============================================= -->

		@endsection

		@section('script')
<!-- ============================================================== -->
<!-- CHARTS -->
@endsection