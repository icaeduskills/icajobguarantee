@extends('layouts.main')
    @section('content')
	<!-- Start of breadcrumb section
		============================================= -->
	<section id="breadcrumb" class="inner-banner relative-position backgroud-style"  style="background-image: url({{ (isset($contentMain->banner_image))?getSizedImage('',$contentMain->banner_image):url('assets/img/banner/brt-1.jpg') }});">
		<div class="container">
			<div class="row">
				<div class="col-md-9">

					<div class="inner-banner-breadcrumb" >
						<span class="breadcrumbElement"> 
							<a href="{{url('/')}}" > Home </a> 
						</span>
						<span class="breadcrumbElement"> 
							 <i class="fas fa-chevron-right"> </i>
						</span> 
						<span class="breadcrumbElement"> 
							{{(isset($contentMain))?$contentMain->name:"Default Page" }}
						 </span>
					</div>
					<div class="inner-banner-content">
						<div class="inner-banner-title">
							<h1>{{(isset($contentMain))?$contentMain->name:"Default Page" }}</h1>
						</div>
						<div class="inner-banner-description">
							{!! (isset($contentMain))?$contentMain->description:"Default Description" !!}
						</div>
					</div>
				</div>
				<div class="col-md-3">
					
				</div>
			</div>
		</div>
	</section>
	<!-- End of breadcrumb section
		============================================= -->
	<!-- Start of about us content
		============================================= -->
		<!-- <div class="section py-5">
			<div class="container">
				<div class="row align-items-center">
					<div class="col-lg-6">
						<div class="my-4">
							<div class="latest-video-poster relative-position mb20" bis_skin_checked="1">
								<img src="assets/img/job-guarantee-tham-img.webp" alt="Video Thumbnail" class="img-fluid rounded"/>
								<div class="video-play-btn text-center gradient-bg" bis_skin_checked="1">
									<a class="popup-with-zoom-anim" href="https://www.youtube.com/watch?v=Et-9QlPO3hg"><i class="fas fa-play"></i></a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="my-4">
							<h1 class="text-black mb-4">What is Job Guarantee?</h1>
							<p>The concept of a “Job Guarantee” in education often raises questions about what it truly means. At ICA Edu Skills, this promise is designed to bridge the gap between learning and employability, but some students still find the idea of a "100% Job Guarantee" misleading, and they struggle to find jobs through the placement support</p>
							
							<p>A student needs to understand that simply paying for a Job Guarantee course doesn’t make a student employable anywhere in the world. To truly become job-ready, one must complete the structured and proven training process developed by ICA Edu Skills over 26 years. Employers, whether associated with us or not, look for candidates who possess the necessary operational skills to handle accounting tasks effectively.</p>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="section py-5">
			<div class="container">
				<div class="row">
					<div class="col-lg-6">
						<div class="my-4">
							<h1 class="text-black mb-4">List of ICA's Job Guarantee Courses:</h1>
							<p>Job Guarantee applies only to the following career courses:</p>
								
							<ul class="basic-list my-4">
								<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant – Express (Duration: 8 months)</li>
								<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant (Duration: 12 months)</li>
								<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant with SAP - (Duration: 18 months)</li>
								<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant – Plus (Duration: 18 months)</li>
							</ul>
							
							<p>If someone enrolled in any other courses, they won’t benefit from the job guarantee process.</p>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="my-4">
							<img src="assets\img\list-ourses.png" alt="" class="img-fluid rounded">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="section py-5">
			<div class="container">
				<div class="row">
					<div class="col-lg-5">
						<div class="job-criteria">
							<img src="https://www.icajobguarantee.com/public/upload/2025-08-13/ica-job-guarantee-criteria.webp" alt="" class="img-fluid rounded">
						</div>
					</div>
					<div class="col-lg-7">
						<div class="my-4">
							<h1 class="text-black mb-4">Job Guarantee Criteria:</h1>
							<p>Students who have enrolled in any of the <a style="color: blue; text-decoration: underline;" href="https://www.icajobguarantee.com/courses/accounting-course-cia" target="_blank">Job Guarantee Courses</a> or Programs at an ICA Edu Skills center or franchise across India must meet specific quality criteria to secure a job opportunity. The quality parameters of a student are strictly maintained, taking into account industry needs and recruiters' requirements for a candidate with the necessary skills.</p>

							<p>The criteria are as follows:-</p>
								
							<ul class="basic-list my-4">
								<li><img src="assets\img\icons\check.png" alt=""> A student needs to maintain an attendance rate of 90% in the class.</li>
								<li><img src="assets\img\icons\check.png" alt=""> A student must secure 80% marks in aggregate in all the internal examinations conducted at the center.</li>
								<li><img src="assets\img\icons\check.png" alt=""> Students need to attend a Personal Development Program (PDP) <sup style="color: red;">*</sup> session to prepare for the interview.</li>
								<li><img src="assets\img\icons\check.png" alt=""> A student need to qualify the final examination.</li>
							</ul>
							
							<p><sup style="color: red;">*</sup> The Personal Development Program (PDP) is mainly conducted as</p>
							
							<ul class="basic-list my-4">    
								<li><img src="assets\img\icons\check.png" alt=""> Monthly Mock Interviews</li>
								<li><img src="assets\img\icons\check.png" alt=""> GDPI (Group Discussion & Personal Interview) / SOBO (Speak Out Bowled Out)</li>
								<li><img src="assets\img\icons\check.png" alt=""> Resume Writing</li>
								<li><img src="assets\img\icons\check.png" alt=""> Soft Skills Training</li>
							</ul>

							<p>As part of the <a style="color: blue; text-decoration: underline;" href="https://www.icajobguarantee.com/placements" target="_blank">ICA's Placement Program</a>, students meeting the criteria mentioned above, are placed into a 6-month internship with a Chartered Accountant or any organization, followed by multiple job interview opportunities.</p>    
	                           
							<p>We provide an <strong>Anytime Job Card (ATJ card)</strong> to a student who qualifies for all the criteria mentioned above. This ATJ Card is a lifetime card provided to the students to assist them in getting placed at any of our registered employers. If the first job does not work out, we continue arranging interviews until you are placed in an organization.</p>
							
							<p><strong>So the 'Job Guarantee' promise is not fake; it is simply a matter of understanding the term.</strong></p>
							
							<p><a style="color: blue; text-decoration: underline;" href="https://www.icajobguarantee.com/all-placement-student" target="_blank">Check out the students' placements records</a></p>
							
							<p>We believe in accountability. That is why we have a dedicated grievance resolution department to address any concerns about placements.</p>

							<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" bis_skin_checked="1">
								<a href="https://www.icajobguarantee.com/submit-a-complaint" target="_blank" bis_skin_checked="1">Submit a Complaint <i class="fas fa-caret-right"></i></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> -->


		<div class="secrion py-5">
			<div class="container">
				<div class="row">
					<div class="col-lg-12">
							<div class="accordion-container">
								<div id="jobGuaranteeAccordion">
									<div class="card">
										<div class="card-header" id="headingOne">
											<h2 class="mb-0">
												<button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
													What is Job Guarantee?
													<span class="icon-rotate">&#9660;</span>
												</button>
											</h2>
										</div>
										<div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#jobGuaranteeAccordion">
											<div class="card-body">
												<p>The concept of a “Job Guarantee” in education often raises questions about what it truly means. At ICA Edu Skills, this promise is designed to bridge the gap between learning and employability, but some students still find the idea of a "100% Job Guarantee" misleading, and they struggle to find jobs through the placement support</p>
												<p>A student needs to understand that simply paying for a Job Guarantee course doesn’t make a student employable anywhere in the world. To truly become job-ready, one must complete the structured and proven training process developed by ICA Edu Skills over 26 years. Employers, whether associated with us or not, look for candidates who possess the necessary operational skills to handle accounting tasks effectively.</p>
											</div>
										</div>
									</div>

									<!-- Accordion Item 2: The Student's Mandatory Role -->
									<div class="card">
										<div class="card-header" id="headingTwo">
											<h2 class="mb-0">
												<button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
													List of ICA's Job Guarantee Courses:
													<span class="icon-rotate">&#9660;</span>
												</button>
											</h2>
										</div>
										<div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#jobGuaranteeAccordion">
											<div class="card-body">
												<p>Job Guarantee applies only to the following career courses:</p>
												<ul class="basic-list my-4">
													<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant – Express (Duration: 8 months)</li>
													<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant (Duration: 12 months)</li>
													<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant with SAP - (Duration: 18 months)</li>
													<li><img src="assets\img\icons\check.png" alt=""> Certified Industrial Accountant – Plus (Duration: 18 months)</li>
												</ul>
												
												<p>If someone enrolled in any other courses, they won’t benefit from the job guarantee process.</p>
											</div>
										</div>
									</div>

									<!-- Accordion Item 3: What Employers Really Seek -->
									<div class="card">
										<div class="card-header" id="headingThree">
											<h2 class="mb-0">
												<button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
													Job Guarantee Criteria:
													<span class="icon-rotate">&#9660;</span>
												</button>
											</h2>
										</div>
										<div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#jobGuaranteeAccordion">
											<div class="card-body">
												<p>Students who have enrolled in any of the <a style="color: blue; text-decoration: underline;" href="https://www.icajobguarantee.com/courses/accounting-course-cia" target="_blank">Job Guarantee Courses</a> or Programs at an ICA Edu Skills center or franchise across India must meet specific quality criteria to secure a job opportunity. The quality parameters of a student are strictly maintained, taking into account industry needs and recruiters' requirements for a candidate with the necessary skills.</p>

												<p>The criteria are as follows:-</p>
													
												<ul class="basic-list my-4">
													<li><img src="assets\img\icons\check.png" alt=""> A student needs to maintain an attendance rate of 90% in the class.</li>
													<li><img src="assets\img\icons\check.png" alt=""> A student must secure 80% marks in aggregate in all the internal examinations conducted at the center.</li>
													<li><img src="assets\img\icons\check.png" alt=""> Students need to attend a Personal Development Program (PDP) <sup style="color: red;">*</sup> session to prepare for the interview.</li>
													<li><img src="assets\img\icons\check.png" alt=""> A student need to qualify the final examination.</li>
												</ul>
												
												<p><sup style="color: red;">*</sup> The Personal Development Program (PDP) is mainly conducted as</p>
												
												<ul class="basic-list my-4">    
													<li><img src="assets\img\icons\check.png" alt=""> Monthly Mock Interviews</li>
													<li><img src="assets\img\icons\check.png" alt=""> GDPI (Group Discussion & Personal Interview) / SOBO (Speak Out Bowled Out)</li>
													<li><img src="assets\img\icons\check.png" alt=""> Resume Writing</li>
													<li><img src="assets\img\icons\check.png" alt=""> Soft Skills Training</li>
												</ul>

												<p>As part of the <a style="color: blue; text-decoration: underline;" href="https://www.icajobguarantee.com/placements" target="_blank">ICA's Placement Program</a>, students meeting the criteria mentioned above, are placed into a 6-month internship with a Chartered Accountant or any organization, followed by multiple job interview opportunities.</p>    
												
												<p>We provide an <strong>Anytime Job Card (ATJ card)</strong> to a student who qualifies for all the criteria mentioned above. This ATJ Card is a lifetime card provided to the students to assist them in getting placed at any of our registered employers. If the first job does not work out, we continue arranging interviews until you are placed in an organization.</p>
												
												<p><strong>So the 'Job Guarantee' promise is not fake; it is simply a matter of understanding the term.</strong></p>
												
												<p><a style="color: blue; text-decoration: underline;" href="https://www.icajobguarantee.com/all-placement-student" target="_blank">Check out the students' placements records</a></p>
												
												<p>We believe in accountability. That is why we have a dedicated grievance resolution department to address any concerns about placements.</p>

												<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" bis_skin_checked="1">
													<a href="https://www.icajobguarantee.com/submit-a-complaint" target="_blank" bis_skin_checked="1">Submit a Complaint <i class="fas fa-caret-right"></i></a>
												</div>
											</div>
										</div>
									</div>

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