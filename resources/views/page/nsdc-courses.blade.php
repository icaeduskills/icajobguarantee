@extends('layouts.main')
    @section('content')
    <div class="banner-pagelanding" id="brochure" style="background-image: url('assets/images/banner-nsdc-img.webp');">
        <div class="container">
            <div class="row d-flex justify-content-between">
                <div class="col-lg-7">
                    <div class="my-4">
                        <h1><span>NSDC Certified Courses</span> Your Path to a Career</h1>
                        <h2 class="mb-3">Certified Skills. Proven Success. <span>Start Your NSDC Journey</span></h2>                                       
                        <h3>Since 1999 with {{ $foundationAge }} Years of Training Legacy</h3>
                        <p class="text-white">Join the mission to skill India. Get industry-leading training in Accounts, Finance, and Taxation from ICA Edu Skills partnered with the National Skill Development Corporation (NSDC). Earn a government-recognized certificate and become the preferred choice for top recruiters.</p>
                        <div class="partner-logo">
                            <img src="/assets/images/nsdc-logo.webp" alt="" class="img-fluid">
                        </div>         
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="my-4">
                        <div class="highlighted-content-wrapper text-center" id="banner-form">
                            <div class="ad_banner_form_wrapeer" style="background: #e9e9e9!important;">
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


    <section class="landing-about position-relative" id="about">
        <div class="container">
            <div class="row">
                <div class="col-md-5 my-4 text-center">
                    <div class="sticky-top">
                        <img src="https://www.icajobguarantee.com/assets/images/ica-edu-skills-nsdc-partnership-certificate.webp" alt="ICA Edu Skills: An ISO 14001:2015 Institution" style="width: 100%; height: auto;">
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="my-4 content-bar">
                        <h3 class="about-heading mb-4">Empowering India’s Youth: ICA Edu Skills x NSDC</h3>
                        <p>In today’s job market, skills matter more than certificates. ICA Edu Skills is a funded partner of the National Skill Development Corporation (NSDC), offering programs aligned with the Skill India Mission and National Occupational Standards (NOS).</p>
                            
                        <p>With ICA, you don’t just study, you train inside a government-recognized skill ecosystem built for real employment outcomes.</p>
                        <p>Why ICA + NSDC Works for You</p>
                        <p>NSQF-Aligned Training: Curriculum mapped to real job roles and industry requirements</p> 
                        <p>NSDC Co-Branded Certification: Government-recognized credentials trusted by employers across India</p>
                        <p>Proven Placement Network: 30+ placement offices | 6,00,000+ students trained</p> 
                        <p>Official NSDC Partner: Partner ID NSDC/2025-26/10118</p>
                        <a href="#banner-form" class="btn cta-btn-course mt-3">Get started</a>
                        <a target="_blank" class="btn cta-btn-course mt-3" href="https://www.icajobguarantee.com/assets/certificates/nsdc/ica-edu-skills-nsdc-partnership-certificate.pdf"> View Certificate</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="nsdc-courses-wrapper">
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
                                    <a href="#banner-form" class="btn cta-btn-course mt-3">Brochure</a>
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
                                    <a href="#banner-form" class="btn cta-btn-course mt-3">Brochure</a>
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
                                    <a href="#banner-form" class="btn cta-btn-course mt-3">Brochure</a>
                                </div>
                                <div class="item w-50">
                                    <a href="https://www.icajobguarantee.com/courses/accounting-course-sap-fico" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="course-card">
                    <div class="card course-card-inner">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-05/tally-prime-gst-course.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <div class="course-title">Tally Prime + GST Course</div>
                            <div class="course-info">
                                <span>3 Months</span>
                                <span>16 Modules</span>
                            </div>
                            <div class="d-flex">
                                <div class="item w-50">
                                    <a href="#banner-form" class="btn cta-btn-course mt-3">Brochure</a>
                                </div>
                                <div class="item w-50">
                                    <a href="https://www.icajobguarantee.com/courses/tallyprime-gst-course" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="course-card">
                    <div class="card course-card-inner">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-06/advanced-excel-course.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <div class="course-title">Advanced Excel Course</div>
                            <div class="course-info">
                                <span>8 Months</span>
                                <span>6 Modules</span>
                            </div>
                            <div class="d-flex">
                                <div class="item w-50">
                                    <a href="#banner-form" class="btn cta-btn-course mt-3">Brochure</a>
                                </div>
                                <div class="item w-50">
                                    <a href="https://www.icajobguarantee.com/courses/advanced-excel-course" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="course-card">
                    <div class="card course-card-inner">
                        <img src="https://www.icajobguarantee.com/public/upload/2024-02-15/sap-fico-course-business-user.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <div class="course-title">SAP FICO Course - S/4 Hana (End User)</div>
                            <div class="course-info">
                                <span>3 Months</span>
                                <span>17 Modules</span>
                            </div>
                            <div class="d-flex">
                                <div class="item w-50">
                                    <a href="#banner-form" class="btn cta-btn-course mt-3">Brochure</a>
                                </div>
                                <div class="item w-50">
                                    <a href="https://www.icajobguarantee.com/courses/sap-fico-course" target="_blank" class="btn cta-btn-course mt-3">View More</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="slider-dots" id="sliderDots">
        </div>
        <div class="conatiner">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="https://www.icajobguarantee.com/courses" target="_blank" class="btn cta-btn-course-light mt-3">Explore Courses</a>
                </div>
            </div>
        </div>
    </div>

    <div class="section section-training">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="my-4 text-center">
                        <h2 class="text-black">Advantages of NSDC Certification</h2>
                        <h3 class="pre-heading">Why successful completion of this course puts you ahead of the competition.</h3>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Government of India Approved</h4>
                            <p>Your skills are backed by a certification recognized directly by the Government.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Industry Validated</h4>
                            <p>The curriculum and skills are vetted by industry standards, ensuring you learn what employers actually need.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>National Career Registry</h4>
                            <p>Your details are uploaded to the Government Directory (Skill India Portal), making your profile searchable and verifiable by employers nationwide.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Roadmap for Upskilling</h4>
                            <p>Acts as a clear guide for your future career growth and advanced learning opportunities.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>High Employability & Salary Potential</h4>
                            <p>Certified professionals have significantly higher chances of placement and often command better payout rates than non-certified peers.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Global Opportunities</h4>
                            <p>The standardized skill set serves as a gateway to international job openings that recognize Indian government certifications.</p>
                        </div>
                    </div>
                </div>


                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Tamper-Proof Credentials</h4>
                            <p>Your certificate comes with a unique ID, making it authentic and impossible to fake.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Organizational Growth</h4>
                            <p>Opens doors for faster promotions and long-term growth within corporate organizations.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Competitive Edge</h4>
                            <p>Gives you a distinct advantage over other candidates during interviews</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Immediate Certification</h4>
                            <p>You receive your government-recognized certificate promptly upon successfully completing the course and assessment</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Skill Development Careers</h4>
                            <p>Essential qualification if you plan to work as a trainer or assessor in the Skill Development sector.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="my-4">
                        <div class="process-bar">
                            <img src="assets/images/approve-icon.webp" alt="" class="img-fluid mb-3">
                            <h4>Pan-India Validity</h4>
                            <p>Your certification is valid and respected in every state across India.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="#banner-form" class="btn cta-btn-course mt-3">Book a Free Call</a>
                </div>
            </div>
        </div>
    </div>

    <section class="landing-about position-relative" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="my-4 content-bar">
                        <h2 class="about-heading mb-4">Join the Mission to Skill India</h2>
                        <p>In today’s competitive job market, your degree is just the start, skill is your real currency. ICA Edu Skills is a proud funded partner of the National Skill Development Corporation (NSDC), working directly under the Skill India Mission to turn ambitious youth into industry-ready professionals.</p>

                        <h3 class="mt-3">Why Choose an NSDC-Affiliated Course?</h3>
                        <p>When you train with an accredited partner like ICA, your education is aligned with the National Occupational Standards (NOS). You aren’t just learning; you are entering a nationally recognized ecosystem of excellence.</p>
                        <a href="#banner-form" class="btn cta-btn-course mt-3">Join Us</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="my-4">
                        <img src="assets/images/join-img.webp" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-nsdc-faq">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h2 class="h1 text-center text-dark mb-5">Frequently asked questions</h2>
                    <div class="accordion">
                        <input type="checkbox" id="section1" class="accordion-input" />
                        <label for="section1" class="accordion-label">Is the NSDC certificate valid for government jobs?</label>
                        <div class="accordion-content">
                            <p>Yes, the certificate is valid across India and recognized by government bodies as proof of skill proficiency. However, for specific government job vacancies, you must check the eligibility criteria of that particular role.</p>
                        </div>
                    </div>

                    <div class="accordion">
                        <input type="checkbox" id="section2" class="accordion-input" />
                        <label for="section2" class="accordion-label">How does this help me get a job?</label>
                        <div class="accordion-content">
                            <p>Industry recruiters prefer skilled youth because they are "Day 1 Ready." Since your training at ICA follows the Qualification Pack (QP) set by the Sector Skill Councils, companies know you don't need retraining.</p>
                        </div>
                    </div>

                    <div class="accordion">
                        <input type="checkbox" id="section3" class="accordion-input" />
                        <label for="section3" class="accordion-label">How is the training monitored? </label>
                        <div class="accordion-content">
                            <p>Your enrollment and training progress are recorded on the Skill India Portal. NSDC and the Sector Skill Council (SSC) monitor attendance and assessments to ensure quality before awarding the certificate.</p>
                        </div>
                    </div>
                </div>
            </div>
             <div class="row">
                <div class="col-lg-12 text-center">
                    <a href="#banner-form" class="btn cta-btn-course mt-3">Get started</a>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('script')
<!-- ============================================================== -->
<!-- CHARTS -->
@endsection