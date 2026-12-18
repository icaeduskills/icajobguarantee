@extends('layouts.main')
    @section('content')
	

	<div class="banner-pagelanding" id="brochure" style="background-image: url('assets/images/banner-nsdc-img.webp');">
        <div class="container">
            <div class="row d-flex justify-content-between">
                <div class="col-lg-7">
                    <div class="my-4">
                        <h1><span>Job Guarantee Courses</span> 100% Placement Protection</h1>
                        <h2 class="mb-3">Master In-Demand Skills with 100% Placement Support</h2>
                                         
                        <h3>Since 1999 with {{ $foundationAge }} Years of Training Legacy</h3>

                        <ul class="list-unstyled2 mb-4">
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">100% Job Guarantee</li>
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">4 Certifications</li>
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">10 Simulation Software</li>
                        </ul>
                        <ul class="list-unstyled">
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">For 12+ or Graduates or Professionals</li>
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">Group Discussion, Mock Interviews</li>
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">90% Practical + 10% Theory</li>
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">Real-Life Projects</li>
                            <li class="text-white"><img src="assets/images/check-icon-2.webp" alt="">Govt.-Approved NSDC Certificate</li>
                        </ul>

                        <div class="row mt-4">
                            <div class="col-lg-3 col-6 mb-2">
                                <div class="partner-logo me-0">
                                    <img src="/assets/images/nsdc-logo.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                            <div class="col-lg-3 col-6 mb-2">
                                <div class="partner-logo me-0">
                                    <img src="/assets/images/ms-logo.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                            <div class="col-lg-3 col-6 mb-2">
                                <div class="partner-logo me-0">
                                    <img src="/assets/images/sap-fico-logo.webp" alt="" class="img-fluid">
                                </div>
                            </div>
                            <div class="col-lg-3 col-6 mb-2">
                                <div class="partner-logo me-0">
                                    <img src="/assets/images/zoho-logo.webp" alt="" class="img-fluid">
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
                                <h4 class="bold-font mb-4" style="color: #00030E!important;"><span>Upcoming</span> Class Schedule</h4>
                                </div>
                                </div>
                                <div class="register-form-area text-left" >
                                    <form id="index_lead_capture_form" class="contact_form lead_capture_form" action="{{ url('capture-lead') }}" method="POST">
										@csrf
										<div class="form_process" >
											<div class="lead_steps step1 active" > 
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
    </div>



    <!-- <section class="landing-about position-relative" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="my-4">
                        <img src="assets/images/campus-drive.webp" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="my-4 content-bar">
                        <h3 class="about-heading mb-4">What are Job Guarantee Courses?</h3>
                        <p>Our job guarantee courses are specialized training programs designed to bridge the gap between academic education and industry demands. Unlike traditional degrees, these are job oriented courses that come with a written assurance of placement. If you complete the training and assessments successfully, we ensure you secure a relevant position in the industry, provided you meet our Job Guarantee Eligibility Criteria.</p>

                        <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')" class="btn cta-btn-course mt-3">Book a Free Counselling</a>
                    </div>
                </div>
            </div>
        </div>
    </section> -->

<div class="nsdc-courses-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h3 class="about-heading text-white h1 mb-5">What are Job Guarantee Courses?</h3>
            </div>
        </div>
    </div>
    <div class="slider-container">
        <div class="slider-track" id="sliderTrack">
            <div class="course-card">
                <div class="card course-card-inner">
                    <img src="https://www.icajobguarantee.com/public/upload/2024-02-05/certified-industrial-accountant.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <div class="course-title">Certified Industrial Accountant</div>
                        <div class="course-info">
                            <span>12 Months</span>
                            <span>7 Modules</span>
                        </div>
                        <div class="d-flex">
                            <div class="item w-50">
                                <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')" class="btn cta-btn-course mt-3">Brochure</a>
                            </div>
                            <div class="item w-50">
                                <a href="https://www.icajobguarantee.com/courses/accounting-course-cia" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="card course-card-inner">
                    <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/certified-industrial-accountant-express.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <div class="course-title">Certified Industrial Accountant – Express</div>
                        <div class="course-info">
                            <span>8 Months</span>
                            <span>6 Modules</span>
                        </div>
                        <div class="d-flex">
                            <div class="item w-50">
                                <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')" class="btn cta-btn-course mt-3">Brochure</a>
                            </div>
                            <div class="item w-50">
                                <a href="https://www.icajobguarantee.com/courses/accounting-course-cia-express" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="course-card">
                <div class="card course-card-inner">
                    <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/certified-industrial--accountant-plus.webp" class="card-img-top" alt="...">
                    <div class="card-body">
                        <div class="course-title">Certified Industrial Accountant – Plus</div>
                        <div class="course-info">
                            <span>18 Months</span>
                            <span>14 Modules</span>
                        </div>
                        <div class="d-flex">
                            <div class="item w-50">
                                <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')" class="btn cta-btn-course mt-3">Brochure</a>
                            </div>
                            <div class="item w-50">
                                <a href="https://www.icajobguarantee.com/courses/accounting-course-sap-fico" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        </div>

        <div class="slider-dots" id="sliderDots">

    </div>
</div>

    <div class="section py-5">
        <div class="container">
            <div class="row justify-content-center"> 
                <div class="col-lg-9 text-center">
                    <h3 class="text-dark h1">The "Anytime Job" (ATJ) Guarantee</h3>
                    <p>ICA offers its students ATJ (Any Time Job) Guarantee Cards that allow students to get placement anytime.</p>
                    <img src="/assets/img/atj-front.png" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </div>



    <section class="landing-about position-relative" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="my-4">
                        <img src="assets/images/opportunity-img-2.webp" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="my-4 content-bar">
                        <h3 class="about-heading mb-4">Why Wait for an Opportunity? Create One.</h3>
                        <p>In today’s market, a degree is just the beginning. Our Job Guarantee Courses are built on a "Training-to-Placement" model. We don’t just offer a certificate; we offer a written assurance of your future career.</p>

                        <h4>The 4 Pillars of Your Success</h4>
                        <ul>
                            <li><span>Practical Simulation:</span> Work on our stimulation tools like Tally, TDS, and GSTN.</li>
                            <li><span>Exclusive PDP Training:</span> Our Personal Development Program covers resume building, mock interviews, and business communication.</li>
                            <li><span>Industry-Vetted Syllabus:</span> Learn what recruiters are actually looking for in 2026.</li>
                            <li><span>Continuous Support:</span> Our dedicated team organises interviews until you are placed. </li>
                        </ul>


                        <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')" class="btn cta-btn-course mt-3">Talk to an Expert</a>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <div class="video-wrapper">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <h2 class="h1 mb-4 text-dark">Don’t Just Take Our Word for It</h2>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="video-thumb" data-video-id="6zaMPlQK5z0">
                        <img src="https://img.youtube.com/vi/6zaMPlQK5z0/hqdefault.jpg" class="img-fluid" alt="">
                        <span class="play-btn"></span>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="video-thumb" data-video-id="fxufV6918Yk">
                        <img src="https://img.youtube.com/vi/fxufV6918Yk/hqdefault.jpg" class="img-fluid" alt="">
                        <span class="play-btn"></span>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="video-thumb" data-video-id="2IaQp5pG3IY">
                        <img src="https://img.youtube.com/vi/2IaQp5pG3IY/hqdefault.jpg" class="img-fluid" alt="">
                        <span class="play-btn"></span>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="video-thumb" data-video-id="Gy0zo6DwEuA">
                        <img src="https://img.youtube.com/vi/Gy0zo6DwEuA/hqdefault.jpg" class="img-fluid" alt="">
                        <span class="play-btn"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <section class="landing-about bg-white position-relative" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="my-4 content-bar">
                        <h3 class="about-heading h2 mb-4">Eligibility for Job Guarantee</h3>
                        <p>Our "100% Job Guarantee" is a commitment to quality. To activate this guarantee and qualify for our Anytime Job (ATJ) Card (which provides lifetime placement support), students must meet the following industry-standard criteria:</p>
                        <ul>
                            <li>Attendance: Maintain a minimum of 90% attendance throughout the course.</li>
                            <li>Performance: Secure at least 80% marks in all internal assessments.</li>
                            <li>Skill Building: Attend all Personal Development Program (PDP) sessions, including mock interviews, GDPI, and resume-writing workshops.</li>
                            <li>Certification: Successfully clear the final course examination.</li>
                        </ul>
                        <p>The Result: Qualified students receive a 6-month internship followed by unlimited interview opportunities until placed. </p>
                        <a href="javascript:void(0)" onclick="lead_capture_form_btn(1,'')" class="btn cta-btn-course mt-3">Apply Now</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="my-4">
                        <img src="assets/images/eligibility-for-job.webp" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>




    <section class="landing-about position-relative" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="my-4">
                        <img src="/assets/img/awards-recognition.png" alt="" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="my-4 content-bar">
                        <h2 class="about-heading mb-4">Awards & Recognition</h2>
                        <p>The Industry’s Choice for Excellence ICA Edu Skills isn’t just our name—it’s the gold standard. Recognized by top brands and organizations as the No. 1 Training Institute in Accounts and Finance, we carry our numerous annual awards as a badge of honor and a testament to our students' success.</p>
                            
                        <p> These accolades reflect our focus on innovation and industry-led training. By evolving our curriculum to meet modern market demands, we ensure our recognition is backed by the real-world success of thousands of graduates every year.</p>

                        <a href="https://www.icajobguarantee.com/awards-recognitions" target="_blank" class="btn cta-btn-course mt-3">View Awards</a>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <section id="about-page" class="best-course-section bg-white">
        <div class="container">
            <div class="row">
                <div class="col-md-5 text-center">
                    <img src="https://www.icajobguarantee.com/assets/images/ica-edu-skills-nsdc-partnership-certificate.webp" alt="ICA Edu Skills: An ISO 14001:2015 Institution" style="width: 100%; height: auto;">
                </div>
                <div class="col-md-7">
                    <div class="mt10">
                        <h2 class="awards-recognition"> NSDC Skill Partnership Certification </h2>
                    </div>
                    <p> ICA Edu Skills and the National Skill Development Corporation (NSDC) have joined hands to empower Indian youth with job-ready skills, as part of the <strong>Government of India's “Skill India”</strong> initiative. </p>
                    <p> Through this skilling partnership, ICA Edu Skills delivers government-recognised and industry-aligned training programs that prepare students for today’s workforce. </p>
                    <ul style="color: #333!important;">
                        <li><strong>Ensures Quality:</strong> All programs are designed in line with NSDC’s standards and comply with the National Skills Qualification Framework (NSQF).</li>
                        <li><strong>Adds Credibility:</strong> Students receive a co-branded certificate from ICA Edu Skills and NSDC, valued and accepted by employers across industries.</li>
                        <li><strong>Boosts Employability:</strong> By combining practical training with placement support, ICA Edu Skills helps young professionals secure meaningful employment opportunities.</li>
                    </ul>
                    <a href="https://www.icajobguarantee.com/assets/certificates/nsdc/ica-edu-skills-nsdc-partnership-certificate.pdf" target="_blank" class="btn cta-btn-course mt-3">View Certification</a>
                </div>

            </div>
        </div>
    </section>

    <section id="about-page" class="landing-about position-relative py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-5 text-center">
                    <img src="https://www.icajobguarantee.com/assets/images/ica-edu-skills-ISO-14001-2015.webp" alt="ICA Edu Skills: An ISO 14001:2015 Institution" style="width: 100%; max-width: 80%; height: auto;">
                </div>
                <div class="col-md-7">
                    <div class="mt10">
                        <h2 class="awards-recognition"> An ISO 14001:2015 Institution </h2>
                    </div>
                    <p> ICA Edu Skills, a leading provider of vocational training and skill development programs, has secured the ISO 14001:2015 certification, underscoring its commitment to environmental sustainability. This international standard recognises organisations that implement effective environmental management systems and demonstrate responsibility toward reducing their ecological impact. </p>
                    <p> With this achievement, ICA Edu Skills strengthens its position as a frontrunner in sustainable education, aligning academic excellence with environmental impact. Key benefits of the certification include:</p>
                    <ul>
                        <li><strong>Reduced Environmental Impact:</strong> Efficient resource management, waste reduction, and pollution prevention.</li>
                        <li><strong>Enhanced Operational Efficiency:</strong> Streamlined processes and mitigation of environmental risks.</li>
                        <li><strong>Stronger Corporate Social Responsibility:</strong> Reinforcing ICA Edu Skills’ dedication to sustainability and a healthier planet.</li>
                    </ul>
                    
                    <a target="_blank" href="https://www.icajobguarantee.com/assets/certificates/iso/ica-edu-skills-ISO-14001-2015.pdf" class="btn cta-btn-course mt-3"> View Certificate</a>
                    
                </div>

            </div>
        </div>
    </section>


    <!-- <div class="section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="text-dark h1 mb-4">Lorem ipsum dolor sit amet consectetur</h2>
                </div>
                <div class="col-lg-3 my-2">
                    <img src="https://placehold.co/600x400" alt="" class="img-fluid">
                </div>
                <div class="col-lg-3 my-2">
                    <img src="https://placehold.co/600x400" alt="" class="img-fluid">
                </div>
                <div class="col-lg-3 my-2">
                    <img src="https://placehold.co/600x400" alt="" class="img-fluid">
                </div>
                <div class="col-lg-3 my-2">
                    <img src="https://placehold.co/600x400" alt="" class="img-fluid">
                </div>
            </div>
        </div>
    </div> -->



    


    <!-- <section class="testimonial-wrapper">
            <div class="testimonial-title">
                <h2>What Our Students Say</h2>
            </div>

            <div class="testimonial-container">
                <div class="testimonial-track" id="testimonialTrack">

                    <div class="testimonial-card">
                        <div class="testimonial-box">
                            <p class="testimonial-text">
                                “I enrolled in the Certified Industrial Accountant Course at ICA Edu Skills to strengthen my accounting knowledge. The trainers explained concepts in a very simple and practical way, which helped me understand real workplace requirements. This course really boosted my confidence.”
                            </p>
                            <div class="testimonial-name">Amit Verma</div>
                            <div class="testimonial-role">Placed at FinEdge Consulting Pvt. Ltd.</div>
                        </div>
                    </div>

                    <div class="testimonial-card">
                        <div class="testimonial-box">
                            <p class="testimonial-text">
                                “The Certified Industrial Accountant with SAP Course at ICA Edu Skills was a great learning experience for me. The hands-on SAP practice, GST training, and continuous trainer support helped me become job-ready. I’m thankful to ICA for shaping my career.”
                            </p>
                            <div class="testimonial-name">Neha Roy</div>
                            <div class="testimonial-role">Placed at Orion Corporate Services</div>
                        </div>
                    </div>

                </div>

                <div class="testimonial-dots" id="testimonialDots">
                    <span class="active"></span>
                    <span></span>
                </div>
            </div>
        </section> -->



    <div class="section-nsdc-faq bg-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="h1 text-center text-dark mb-5">Frequently asked questions</h2>
                    <div class="accordion">
                        <input type="checkbox" id="section1" class="accordion-input" />
                        <label for="section1" class="accordion-label">Which courses offer a 100% job guarantee?</label>
                        <div class="accordion-content">
                            <p>Our flagship course, the Certified Industrial Accountant (CIA) program, is one of our primary courses with 100% job guarantee. It covers comprehensive training in taxation, accounting software, and banking.</p>
                        </div>
                    </div>
                    <div class="accordion">
                        <input type="checkbox" id="section2" class="accordion-input" />
                        <label for="section2" class="accordion-label">Are these job oriented courses suitable for non-commerce students?</label>
                        <div class="accordion-content">
                            <p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


	<!-- <div class="secrion py-5">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<h2>Job Guarantee Courses: 100% Placement Protection</h2>
						<p>Master In-Demand Skills with 100% Placement Support</p>
						
						<h2>What are Job Guarantee Courses?</h2>
						<p>Our job guarantee courses are specialized training programs designed to bridge the gap between academic education and industry demands. Unlike traditional degrees, these are job oriented courses that come with a written assurance of placement. If you complete the training and assessments successfully, we ensure you secure a relevant position in the industry, provided you meet our <strong>Job Guarantee Eligibility Criteria</strong>.</p>
						
						<h2>Why Choose Courses with 100% Job Guarantee?</h2>
						<p>In a competitive job market, theoretical knowledge isn't enough. Our placement guarantee courses are built on a "Training-to-Placement" model.</p>
							<ul>
								<li><strong>Practical Simulation:</strong> Learn on live projects using real-world software like Tally Prime, TDS and GSTN.</li>
								<li><strong>Soft Skills &amp; PDP Training:</strong> We don't just teach the subject; we groom you for the interview through our exclusive Personal Development Program (PDP). Resume building, mock interviews, and business communication are standard parts of the curriculum.</li>
								<li><strong>Industry-Vetted Syllabus:</strong> Our curriculum is updated regularly to meet the current standards of top recruiters, making these the most effective job oriented courses in India.</li>
								<li><strong>Continuous Placement Support:</strong> Our responsibility doesn't end with certification. Our dedicated placement team provides continuous support and organises interviews until you are placed, ensuring you never have to face the job market alone.</li>
							</ul>
							
						<h2>Who Should Enroll?</h2>
						<p>These programs are ideal for:</p>
						<ol>
							<li><strong>Fresh Graduates:</strong> Looking to start a career in Accounts or Finance immediately.</li>
							<li><strong>Career Gap Candidates:</strong> Professionals looking to restart their career with updated skills.</li>
							<li><strong>Undergraduates:</strong> Students who want to be job-ready by the time they graduate.</li>
						</ol>
						
						<h2>Eligibility for Job Guarantee</h2>
						<p>Our "100% Job Guarantee" is a commitment to quality. To activate this guarantee and qualify for our <strong>Anytime Job (ATJ) Card</strong> (which provides lifetime placement support), students must meet the following industry-standard criteria:</p>
						<ul>
							<li><strong>Attendance:</strong> Maintain a minimum of <strong>90%</strong> attendance throughout the course.</li>
							<li><strong>Performance:</strong> Secure at least <strong>80%</strong> marks in all internal assessments.</li>
							<li><strong>Skill Building:</strong> Attend all <strong>Personal Development Program (PDP)</strong> sessions, including mock interviews, GDPI, and resume-writing workshops.</li>
							<li><strong>Certification:</strong> Successfully clear the final course examination.</li>
						</ul>
							<p><strong>The Result:</strong> Qualified students receive a <strong>6-month internship</strong> followed by unlimited interview opportunities until placed. We believe in total transparency&mdash;if you put in the effort, we guarantee the result.</p>
						<h2>Frequently Asked Questions</h2>
						<h3>1. Which courses offer a 100% job guarantee?</h3>
							<p>Our flagship course, the Certified Industrial Accountant (CIA) program, is one of our primary courses with 100% job guarantee. It covers comprehensive training in taxation, accounting software, and banking.</p>
							
						<h3>2. Are these job oriented courses suitable for non-commerce students?</h3>
						<p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
				</div>
			</div>
		</div>
	</div> -->

    <div class="modal fade" id="videoModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg video-modal">
            <div class="modal-content bg-dark border-0">
                <div class="modal-body p-0 position-relative">

                    <button type="button"
                            class="btn-close btn-close-white video-close"
                            data-bs-dismiss="modal"></button>

                    <div class="video-container">
                        <iframe id="videoFrame"
                                src=""
                                allow="autoplay; encrypted-media"
                                allowfullscreen></iframe>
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