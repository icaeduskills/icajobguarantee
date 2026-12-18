@extends('layouts.main')

@section('content')

<script>

	popUp = 0;

</script>


Own India’s Most Profitable Education Franchise Business


<div class="main-franchise-banner"
	style="background-image: url({{ url('assets/images/main-franchise-banner-bg.jpg') }});">
	<div class="container">
		<div class="row align-items-center justify-content-between">
			<div class="col-xl-6">
				<h1 class="mb-4 mt-4 fw-bold banner-heading">Start a Most Profitable Education Franchise Business in
					India</h1>
				<p class="text-white">Invest in a 27-year legacy with ICA Edu Skills. Join a proven network of 100+
					centers nationwide, offering a high-ROI education franchise backed by guaranteed student placements
					and sustainable long-term growth.</p>

				<h2 class="h4 text-white mb-3">Our Skill Partners</h2>
				<ul class="franchise-banner-list-points">
					<li><img src="/assets/images/nsdc-logo.webp" alt="" class="img-fluid"></li>
					<li><img src="/assets/images/ms-logo.webp" alt="" class="img-fluid"></li>
					<li><img src="/assets/images/sap-fico-logo.webp" alt="" class="img-fluid"></li>
					<li><img src="/assets/images/zoho-logo.webp" alt="" class="img-fluid"></li>
				</ul>



			</div>
			<div class="col-xl-6 my-4 text-center">
				<div class="banner-right-bar">
					<img src="{{ url('assets/images/education-business-franchise-opportunity-2.webp') }}"
						class="img-fluid">
				</div>
			</div>
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>

			</div>
		</div>
	</div>
</div>


<section id="search-course" class="search-course-section search-course-secound">
	<div class="container">
		<div class="search-counter-up">
			<div class="row">
				<div class="col-md-3">
					<div class="counter-icon-number ">
						<div class="counter-icon">
							<i class="text-gradiant flaticon-graduation-hat"></i>
						</div>
						<div class="counter-number">
							<span class="counter-count bold-font">{{ $foundationAge }}</span> <span>Years</span>
							<p>of Excellence</p>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="counter-icon-number ">
						<div class="counter-icon">
							<i class="text-gradiant flaticon-book"></i>
						</div>
						<div class="counter-number">
							<span class="counter-count bold-font">100+</span> <span>Centers</span>
							<p>in Pan India</p>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="counter-icon-number ">
						<div class="counter-icon">
							<img src="{{ url('assets/images/certificate-icon.webp') }}" alt="" style="width: 47px;">
						</div>
						<div class="counter-number">
							<span class="counter-count bold-font">Certified</span>
							<p>ISO 14001:2015</p>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="counter-icon-number ">
						<div class="counter-icon">
							<i class="text-gradiant flaticon-group"></i>
						</div>
						<div class="counter-number">
							<span class="counter-count bold-font">GOI NSDC</span>
							<p>Skill Partner</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>







<section class="section-education-business">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-12 text-center">
				<h3>Why Start An Education Business with ICA Edu Skills</h3>
				<h4 class="mb-5"></h4>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/succession-planning.webp') }}" alt="">
					<h4>27 Years. 100+ Centers. <br>Zero Guesswork.</h4>
					<p>A tested playbook already running across India. You plug in and operate.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/high-quality.webp') }}" alt="">
					<h4>You Sell a Guarantee. <br>Not Hope.</h4>
					<p>100% Job Guarantee in writing. Enrollment conversations close themselves.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/recession-icon.webp') }}" alt="">
					<h4>Recession-Proof. Season-Proof. Trend-Proof.</h4>
					<p>Accounting, finance & tech skills are always in demand. No slow months.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/governance-icon.webp') }}" alt="">
					<h4>Government Policy is <br>Your Tailwind.</h4>
					<p>NEP 2020 is pushing India toward skill-first careers. Students come looking.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/job-offer-icon.webp') }}" alt="">
					<h4>Placements? <br>ICA Handles That.</h4>
					<p>70,000+ employers. 30+ offices. Students get placed — without you managing it.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/add-friend.webp') }}" alt="">
					<h4>Leads Land in Your CRM.<br>You Just Convert.</h4>
					<p>ICA runs Google, Meta & SEO centrally. Your job is counselling, not marketing.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/curriculum.webp') }}" alt="">
					<h4>No Education <br>Background Needed.</h4>
					<p>We train your faculty and counselors. Bring the drive. We bring the system.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/certifications-closing.webp') }}" alt="">
					<h4>4 Certifications. 4 Closing Arguments.</h4>
					<p>NSDC, Microsoft, SAP & Zoho — stacked value no competitor matches at this price.</p>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="education-business-box">
					<img src="{{ url('assets/img/lab-icon.webp') }}" alt="">
					<h4>One Center Today. <br>Many Tomorrow.</h4>
					<p>Same system, same tools, same support — replicate city after city without rebuilding.</p>
				</div>
			</div>
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>
	</div>
</section>


<section class="partner-profile">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-12 text-center">
				<h2 class="top-heading">Who Should Apply As <span>Our Franchise Partner?</span>
				</h2>
			</div>
			<div class="col-lg-6 my-4">
				<img src="{{ url('assets/images/education-business-franchise-opportunity-2.webp') }}" alt="" class="img-fluid">
			</div>
			<div class="col-lg-6 my-4">
				<h3 class="mb-4">Ideal Franchise Partner's Profile</h3>
				<ul>
					<li><i class="fas fa-check-circle mr-2"></i>Entrepreneurs looking for a purpose-driven business</li>
					<li><i class="fas fa-check-circle mr-2"></i>Education enthusiasts passionate about skill development
					</li>
					<li><i class="fas fa-check-circle mr-2"></i>Investors seeking 25–40% ROI with manageable operations
					</li>
					<li><i class="fas fa-check-circle mr-2"></i>Existing coaching center owners wanting to upgrade</li>
					<li><i class="fas fa-check-circle mr-2"></i>Professionals wanting to transition into business
						ownership</li>
				</ul>
				<h6 class="mt-4">** No prior education industry experience needed – we train you! **</h6>
			</div>
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>
	</div>
</section>


<section id="courses" class="best-course-section">
	<div class="container">
		<div class="section-title mb-5 headline text-center">
			<span class="subtitle text-uppercase">Education Franchise Business Model</span>
			<h3>What <span>You Need To Open</span> The Education Business</h3>
		</div>
		<div class="row">
			<div class="col-lg-4">
				<div class="four-grid-box text-center">
					<div class="circle-icon">
						<img src="{{ url('assets/img/Area.svg') }}">
					</div>
					<div class="category-title">
						<h4>Minimum Carpet Area 1000-2500 Sq ft</h4>
						<p>We have been successfully imparting knowledge to the Indian Youth in 16 states and 61+ cities
							in India for over {{ $foundationAge }} glorious years</p>
					</div>
					<div class="category-description">
					</div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="four-grid-box text-center">
					<div class="circle-icon">
						<img src="{{ url('assets/img/Investment.svg') }}">
					</div>
					<div class="category-title">
						<h4>Investment 15-20 lakhs</h4>
						<p> We have been expertly teaching and training students, college graduates, and professionals
							and preparing them academically for facing the job market for over two decades </p>
					</div>
					<div class="category-description">
					</div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="four-grid-box text-center">
					<div class="circle-icon">
						<img src="{{ url('assets/img/Growth.svg') }}">
					</div>
					<div class="category-title">
						<h4>Zeal To Be Your Own boss</h4>
						<p> We follow ‘Activity Based Thematic Curriculum’ which includes multimedia and internet-based
							teaching for lasting lessons </p>
					</div>
				</div>
			</div>
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>
	</div>
</section>

<section class="section-support-system">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8 text-center">
				<div class="section-title mb-5 headline text-center">
					<h3 class="mb-3">A <span class="text-white">360° Support System</span> for Our Partners</h3>
					<p class="text-white mb-5">ICA Edu Skills offers total Support System for Our Partners through
						dedicated IT, marketing, sales, academic, placement, and accounts teams that work together to
						help manage your center’s daily operations and support its long-term growth.</p>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-6">
				<div class="media welcome-gift-box mb-3">
					<div class="number-box">
						<h3>1</h3>
					</div>
					<div class="media-body ml-3">
						<h5>IT & Infrastructure</h5>
						<p>System Maintanance, Students & Online Exam Platform, In-House ERP Management, Reporting
							Tools, Cloud-Based Secure Data Storage</p>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="media welcome-gift-box mb-3">
					<div class="number-box">
						<h3>2</h3>
					</div>
					<div class="media-body ml-3">
						<h5 class="mb-3">Marketing</h5>
						<p>Media Assistance, Branding & Promotion Strategies, Advertising & Campaign Asistance, Websites
							& GBP Management, Distributing Leads, CRM Setups</p>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="media welcome-gift-box mb-3">
					<div class="number-box">
						<h3>3</h3>
					</div>
					<div class="media-body ml-3">
						<h5>Sales</h5>
						<p>Counselling SOPs, Objection Handling Scripts, Regular Sales Training, CRM Training, Lead
							Tracking & Follow-ups</p>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="media welcome-gift-box mb-3">
					<div class="number-box">
						<h3>4</h3>
					</div>
					<div class="media-body ml-3">
						<h5>Academics/R&D</h5>
						<p>Faculty Training, PDP Training, Curriculum updates, Practice Program Development, Projects &
							Assessments</p>
					</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="media welcome-gift-box mb-3">
					<div class="number-box">
						<h3>5</h3>
					</div>
					<div class="media-body ml-3">
						<h5 class="mb-3">Placement</h5>
						<p>Monthly Mock Interviews, Industry Visits, Recruitment Drives & Walk-Ins, Employers
							Connectivity, Anytime Job Card Issuance</p>
					</div>
				</div>
			</div>

			<div class="col-lg-6">
				<div class="media welcome-gift-box mb-3">
					<div class="number-box">
						<h3>6</h3>
					</div>
					<div class="media-body ml-3">
						<h5 class="mb-3">Accounts & Finance</h5>
						<p>Centralized Fee Structure, Income & Expense Reporting, Real Time Data Collection using MIS
							via ERP, SOPs of Cash Flow, Petty Cash, Vendor Handling</p>
					</div>
				</div>
			</div>
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>
	</div>
</section>


<section class="franchise-business-wrapper">
	<div class="container my-4">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title mb-5 headline text-center">
					<span class="subtitle text-uppercase"> Open Education Franchise Business </span>
					<h3>Know the <span>Business Opportunity</span> In Your Place</h3>
				</div>
			</div>

			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Maharashtra</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Delhi NCR</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Uttar Pradash</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Gujarat</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">West Bengal</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Karnataka</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Jharkhand</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Assam</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Bihar</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Odisha</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Rajasthan</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Tamil Nadu</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Telengana</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Andhra Pradesh</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Punjab</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Delhi</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Mumbai</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Pune</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Bengaluru</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Kolkata</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Ahmedabad</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Guwahati</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Lucknow</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Allahabad</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Hyderabad</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Patna</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Bhubaneshwar</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Chennai</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Gandhinagar</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-4 col-md-6 mb-3">
				<div class="franchise-business-wrapper">
					<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
						class="state-box">
						<img src="assets/images/state-icon.webp" alt="education franchise business in Maharashtra">
						<span class="state-name">Gurgaon</span>
						<span class="click-btn">Click to know more</span>
					</a>
				</div>
			</div>
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>

		</div>
	</div>
</section>



<section class="section-franchise-video-wrapper">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<h2 class="heading text-center">Hear From Our Successful Partners</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/DS7kladCSKE">
					<img src="{{url('assets/images/1st-video-img.png')}}" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>

			<!-- Video 2 (Short) -->
			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/LFU0x3c7_Vs">
					<img src="{{url('assets/images/2nd-video-img.png')}}" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>

			<!-- Video 3 (Short) -->
			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/_OC4fr1Dl_8">
					<img src="{{url('assets/images/3rd-video-img.png')}}" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>

			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/jVEBkXsHEbo">
					<img src="{{url('assets/images/4th-video-img.png')}}" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>
			<!-- <div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
					<img src="https://placehold.co/300x530" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
					<img src="https://placehold.co/300x530" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
					<img src="https://placehold.co/300x530" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div>
			<div class="col-lg-3">
				<div class="video-card" data-video="https://www.youtube.com/embed/dQw4w9WgXcQ">
					<img src="https://placehold.co/300x530" alt="video thumbnail">
					<div class="play-btn"></div>
				</div>
			</div> -->
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn  btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>
	</div>

	<!-- Lightbox -->
	<div class="video-lightbox">
		<div class="lightbox-content">
			<span class="close-btn">&times;</span>
			<iframe src="" frameborder="0" allowfullscreen></iframe>
		</div>
	</div>
</section>



<!-- <section class="py-5">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 mb-5">
				<div class="section-title mb10 headline text-center">
					<span class="subtitle text-uppercase">Franchise Testimonials</span>
					<h3>What Our <span>Business Partners Say?</span></h3>
				</div>
			</div>
			<div class="col-md-3 px-1">
				<div class="side-bar-widget first-widget">
					<div class="latest-area-content border p-2">
						<div class="latest-video-poster relative-position">
							<img src="{{ url('assets/img/1st-tham.webp') }}" alt="">
							<div class="video-play-btn text-center gradient-bg">
								<a class="popup-with-zoom-anim" href="https://www.youtube.com/watch?v=9qR2wrZGv3c"><i
										class="fas fa-play"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-3 px-1">
				<div class="side-bar-widget first-widget">
					<div class="latest-area-content border p-2">
						<div class="latest-video-poster relative-position">
							<img src="{{ url('assets/img/2nd-tham.webp') }}" alt="">
							<div class="video-play-btn text-center gradient-bg">
								<a class="popup-with-zoom-anim" href="https://www.youtube.com/watch?v=WJLuzTGosNU"><i
										class="fas fa-play"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-3 px-1">
				<div class="side-bar-widget first-widget">
					<div class="latest-area-content border p-2">
						<div class="latest-video-poster relative-position">
							<img src="{{ url('assets/img/3rd-tham.webp') }}" alt="">
							<div class="video-play-btn text-center gradient-bg">
								<a class="popup-with-zoom-anim" href="https://www.youtube.com/watch?v=CrfeJpVYIJ4"><i
										class="fas fa-play"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-md-3 px-1">
				<div class="side-bar-widget first-widget">
					<div class="latest-area-content border p-2">
						<div class="latest-video-poster relative-position">
							<img src="{{ url('assets/img/4th-tham.webp') }}" alt="">
							<div class="video-play-btn text-center gradient-bg">
								<a class="popup-with-zoom-anim" href="https://www.youtube.com/watch?v=hzkVRQ3z-xU"><i
										class="fas fa-play"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section> -->






<section class="section-awards-recognitions-wrapper">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 mb-5">
				<div class="section-title mb10 headline text-center">
					<span class="subtitle text-uppercase">Francise Model</span>
					<h3>Awards & <span>Recognitions</span></h3>
				</div>
			</div>
			<!-- <div class="col-lg-4">
																																																																																																																													<div class="card p-3">
																																																																																																																														<img class="card-img-top" src="{{ url('/assets/img/awards-recognition.png')}}" alt="Card image cap">
																																																																																																																														<div class="card-body px-0">
																																																																																																																															<h5 class="card-title text-dark">Awards & Recognition</h5>
																																																																																																																															<p class="card-text">When we say ICA Edu Skills Pvt. Ltd. is the ‘No.1 Training Institute in Accounts and Finance’, it’s just not us; it’s an array of brands and organisations who have recognised our hard work and accomplishments over the years.</p>
																																																																																																																														</div>
																																																																																																																													</div>
																																																																																																																												</div> -->
			<!-- <div class="col-lg-12">
																																																																																																																																	<div class="row">
																																																																																																																																		<div class="col-lg-4 px-1">
																																																																																																																																			<img src="https://www.icajobguarantee.com/public/upload/awards/1-EducationWorld India Higher Rankings Awards 2023-24.webp" alt="" class="img-fluid">
																																																																																																																																		</div>
																																																																																																																																		<div class="col-lg-4 px-1">
																																																																																																																																			<img src="https://www.icajobguarantee.com/public/upload/awards/2-assocham-national-leadership-excellence-2018.webp" alt="" class="img-fluid">
																																																																																																																																		</div>
																																																																																																																																		<div class="col-lg-4 px-1">
																																																																																																																																			<img src="https://www.icajobguarantee.com/public/upload/awards/2-indian-education-excellence-2018.webp" alt="" class="img-fluid">
																																																																																																																																		</div>
																																																																																																																																	</div>
																																																																																																																																</div> -->
		</div>
		<div class="gallery-wrapper">
			<div class="row awards-popup-gallery justify-content-center">
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award1.webp') }}">
						<img src="{{ url('assets/img/award1.webp') }}" class="img-fluid" alt="Award 2">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award2.webp') }}">
						<img src="{{ url('assets/img/award2.webp') }}" class="img-fluid" alt="Award 3">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award3.webp') }}">
						<img src="{{ url('assets/img/award3.webp') }}" class="img-fluid" alt="Award 3">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award4.webp') }}">
						<img src="{{ url('assets/img/award4.webp') }}" class="img-fluid" alt="Award 2">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award5.webp') }}">
						<img src="{{ url('assets/img/award5.webp') }}" class="img-fluid" alt="Award 3">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award6.webp') }}">
						<img src="{{ url('assets/img/award6.webp') }}" class="img-fluid" alt="Award 3">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award7.webp') }}">
						<img src="{{ url('assets/img/award7.webp') }}" class="img-fluid" alt="Award 2">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award8.webp') }}">
						<img src="{{ url('assets/img/award8.webp') }}" class="img-fluid" alt="Award 3">
					</a>
				</div>
				<div class="col-lg-4 col-6 px-2 py-2">
					<a href="{{ url('assets/img/award9.webp') }}">
						<img src="{{ url('assets/img/award9.webp') }}" class="img-fluid" alt="Award 3">
					</a>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn  btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>

	</div>
</section>


<!-- Start secound teacher section ============================================= -->
<section id="teacher-2" class="secound-teacher-section">
	<div class="container">
		<div class="section-title mb35 headline text-center">
			<span class="subtitle text-uppercase">GENIUS STAFFS</span>
			<h2>Team <span>Managements.</span></h2>
		</div>
		<div class="teacher-secound-slide">
			<div class="teacher-img-text relative-position text-center">
				<div class="teacher-img-social relative-position">
					<img src="{{ url('assets/img/about/nks.png')}}" alt="">
					<div class="blakish-overlay"></div>
					<div class="teacher-social-list ul-li">
						<ul>
							<li><a href="https://www.facebook.com/narendra.shyamsukha" target="_blank"><i
										class="fab fa-facebook-f"></i></a></li>
							<li><a href="https://x.com/nkshyamsukha" target="_blank"><i class="fab fa-twitter"></i></a>
							</li>
							<li><a href="https://www.linkedin.com/in/narendrashyamsukha/" target="_blank"><i
										class="fab fa-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="teacher-name-designation mt15">
					<span class="teacher-name">Dr.Narendra Shyamsukha</span>
					<span class="teacher-designation">Chairman</span>
				</div>
			</div>

			<div class="teacher-img-text relative-position text-center">
				<div class="teacher-img-social relative-position">
					<img src="{{ url('assets/img/about/ankit.png')}}" alt="">
					<div class="blakish-overlay"></div>
					<div class="teacher-social-list ul-li">
						<ul>
							<li><a href="https://www.facebook.com/ankitshyamsukha" target="_blank"><i
										class="fab fa-facebook-f"></i></a></li>
							<li><a href="https://x.com/ankitshyamsukha" target="_blank"><i
										class="fab fa-twitter"></i></a></li>
							<li><a href="https://www.linkedin.com/in/ankitshyamsukha/" target="_blank"><i
										class="fab fa-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="teacher-name-designation mt15">
					<span class="teacher-name">Ankit Shyamsukha</span>
					<span class="teacher-designation">CEO</span>
				</div>
			</div>

			<div class="teacher-img-text relative-position text-center">
				<div class="teacher-img-social relative-position">
					<img src="https://www.icajobguarantee.com/assets/img/about/Sunil-Kumar-Mehta.webp" alt="">
					<div class="blakish-overlay"></div>
					<div class="teacher-social-list ul-li">
						<ul>
							<li><a href="https://www.facebook.com/ca.sunil.kumar.mehta/" target="_blank"><i
										class="fab fa-facebook-f"></i></a></li>
							<!-- <li><a href="#"><i class="fab fa-twitter"></i></a></li> -->
							<li><a href="https://www.linkedin.com/in/ca-sunil-kumar-mehta-165b1463/" target="_blank"><i
										class="fab fa-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="teacher-name-designation mt15">
					<span class="teacher-name">CA Sunil Kumar Mehta</span>
					<span class="teacher-designation">Independent Director</span>
				</div>
			</div>

			<div class="teacher-img-text relative-position text-center">
				<div class="teacher-img-social relative-position">
					<img src="{{ url('assets/img/about/kanhiya.png')}}" alt="">
					<div class="blakish-overlay"></div>
					<div class="teacher-social-list ul-li">
						<ul>
							<li><a href="https://www.facebook.com/kanhaiya.poddar.75" target="_blank"><i
										class="fab fa-facebook-f"></i></a></li>
							<li><a href="#"><i class="fab fa-twitter"></i></a></li>
							<li><a href="https://www.linkedin.com/in/kanhaiya-poddar-0a094a23/" target="_blank"><i
										class="fab fa-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="teacher-name-designation mt15">
					<span class="teacher-name">Kanhaiya Poddar</span>
					<span class="teacher-designation">CFO</span>
				</div>
			</div>

			<div class="teacher-img-text relative-position text-center">
				<div class="teacher-img-social relative-position">
					<img src="{{ url('assets/img/about/tirthankar-sanyal.png')}}" alt="">
					<div class="blakish-overlay"></div>
					<div class="teacher-social-list ul-li">
						<ul>
							<li><a href="https://www.facebook.com/tirthankar.sanyal" target="_blank"><i
										class="fab fa-facebook-f"></i></a></li>
							<li><a href="https://x.com/TirthankarSany1" target="_blank"><i
										class="fab fa-twitter"></i></a></li>
							<li><a href="https://www.linkedin.com/in/tirthankar-sanyal-40588640/" target="_blank"><i
										class="fab fa-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="teacher-name-designation mt15">
					<span class="teacher-name">Tirthankar Sanyal</span>
					<span class="teacher-designation">CEO - Skill Vertical</span>
				</div>
			</div>

		</div>

		<div class="row">
			<div class="col-lg-12 text-center">
				<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
					class="btn btn-franchise-dark mt-lg-5 mt-3 cta-btn" style="color: #20104b;">Become Our Partner</a>
			</div>
		</div>
	</div>
</section>




@include('common.faq')




<div class="bottom-apply-bar">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="row">
					<div class="col-lg-8">
						<div class="media d-flex align-items-center">
							<img src="{{ url('assets/images/store.webp')}}" class="mr-3 d-none d-lg-block" alt="...">
							<div class="media-body">
								<h6 class="mt-0 h5">Start India’s Most Profitable Education Franchise</h6>
							</div>
						</div>
					</div>
					<div class="col-lg-3 d-flex justify-content-end">
						<a data-toggle="modal" data-target="#franchise-lead-generation-form" href="javascript:void(0)"
							class="btn btn-franchise mt-lg-0 mt-3 w-100 cta-btn" style="color: #20104b;">Enquire Now</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>




@endsection

@section('script')

<!-- ============================================================== -->

<!-- CHARTS -->

@endsection