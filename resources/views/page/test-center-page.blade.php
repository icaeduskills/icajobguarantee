@extends('layouts.main')
    @section('content')
	<!-- Start of breadcrumb section ============================================= -->
	<div class="hero-wrapper-center-page">
		<div class="container">
			<div class="row justify-content-between align-items-center">
				<div class="col-lg-6">
					<h4 class="pre-heading"><i class="fas fa-map-marker-alt mr-2"></i>ICA Edu Skills - Andheri</h4>
					<h1>Accounts, Tally, GST & SAP training centre in Andheri Mumbai</h1>
					<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Placeat repellat laudantium atque odio! Tempora, maxime</p>

					<h2 class="mt-4">Our Skill Partners</h2>

					<div class="skill-partner-slider">
						<ul class="franchise-banner-list-points3">
							<!-- First Set -->
							<li><img src="assets/images/nsdc-logo.webp" alt="NSDC Certification" class="img-fluid"></li>
							<li><img src="assets/images/ms-logo.webp" alt="Microsoft Certification" class="img-fluid"></li>
							<li><img src="assets/images/sap-fico-logo.webp" alt="SAP Certification" class="img-fluid"></li>
							<li><img src="assets/images/zoho-logo.webp" alt="ZOHO Certification" class="img-fluid"></li>
							<!-- Duplicate -->
							<li><img src="assets/images/nsdc-logo.webp" alt="NSDC Certification" class="img-fluid"></li>
							<li><img src="assets/images/ms-logo.webp" alt="Microsoft Certification" class="img-fluid"></li>
							<li><img src="assets/images/sap-fico-logo.webp" alt="SAP Certification" class="img-fluid"></li>
							<li><img src="assets/images/zoho-logo.webp" alt="ZOHO Certification" class="img-fluid"></li>
						</ul>
					</div>

					<div class="banner-address-item">
						<div class="banner-address-icon">
							<i class="fas fa-map-marker-alt"></i>
						</div>

						<div class="address-content">
							<h4>Address</h4>
							<p>ICA Edu Skills 2nd Floor, City Centre Building, Park Street, Kolkata, West Bengal - 700016</p>
						</div>
					</div>


				</div>
				
				
				<div class="col-lg-5 col-md-7">
					<div class="new-form-banner">
						<h3>Enquire Now</h3>
						<form id="enquiryForm">
							<div class="form-group">
								<input type="text" class="form-control" id="name" placeholder=" " required>
								<label for="name">Full Name</label>
							</div>
						<div class="form-group">
							<input type="email" class="form-control" id="email" placeholder=" " required>
							<label for="email">Email Address</label>
						</div>
						<div class="form-group">
							<input type="tel" class="form-control" id="mobile" placeholder=" " maxlength="10" required>
							<label for="mobile">Mobile Number</label>
						</div>
						<div class="form-group">
							<input type="text" class="form-control" id="pincode" placeholder=" " maxlength="6" required>
							<label for="pincode">Pincode</label>
						</div>
						<div class="consent-area">
						<div class="custom-control custom-checkbox">
							<input type="checkbox" class="custom-control-input" id="consent1" required>
							<label class="custom-control-label" for="consent1">
								I consent to receive communications from <strong>ICA</strong> via WhatsApp, RCS, Email, and other approved channels.
							</label>
						</div>
						<div class="custom-control custom-checkbox">
							<input type="checkbox" class="custom-control-input" id="consent2" required>
							<label class="custom-control-label" for="consent2">
								I agree to the <a href="#">Privacy Policy</a> &amp; overriding DNC/NDNC request for Call/SMS.
							</label>
						</div>
						</div>
							<a href="#" class="btn-submit">
								Apply Now 
							</a>
						</form>
					</div>
				    <div class="dynamic-form">
                        <x-form :form-id="$contentMain->form_id" />
                    </div>
				</div>
			</div>
		</div>
	</div>


	<section class="section-new-center-about-wrapper" id="about">
		<div class="container">
		<div class="about-grid">
			<!-- Left Column -->
			<div class="left-col">
			<div class="img-wrap">
				<img src="{{ url('assets/images/center-d-img.webp') }}" alt="ICA centre building and facilities" class="center-img"/>
			</div>

			<div class="director-card">
				<div class="director-meta">
				<div class="avatar" aria-hidden="true">RK</div>
				<div class="director-info">
					<p class="director-name">Dr. Ravi Kumar</p>
					<p class="director-title">Centre Director, ICA LOCALITY</p>
				</div>
				</div>
				<div class="quote-divider"></div>
				<blockquote class="director-quote">
				"Our mission is to make world-class computing education accessible to every student in this region. We believe that hands-on training and mentorship are the true drivers of lasting careers in technology."
				</blockquote>
			</div>
			</div>

			<!-- Right Column -->
			<div class="right-col">
			<p class="eyebrow">About this centre</p>
			<h2 class="section-heading">Inside ICA <span class="heading-accent">LOCALITY</span></h2>
			<div class="heading-rule"></div>

			<p class="section-desc">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi, obcaecati rem officiis aliquid perferendis quibusdam similique ab libero accusantium incidunt culpa commodi, unde ipsum praesentium deserunt error perspiciatis aperiam in unde ipsum praesentium deserunt error perspiciatis aperiam in obcaecati rem officiis aliquid perferendis quibusdam similique ab libero accusantium </p>

			<ul class="meta-list">
				<li class="meta-item">
				<span class="meta-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
				</span>
				<span>Established <strong>ESTABLISHED_YEAR</strong></span>
				</li>
				<li class="meta-item">
				<span class="meta-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
				</span>
				<span><strong>LAB_SEATS seats</strong> in the practical lab</span>
				</li>
				<li class="meta-item">
				<span class="meta-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
				</span>
				<span>Training in <strong>LANGUAGES</strong></span>
				</li>
				<li class="meta-item">
				<span class="meta-icon">
					<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
				</span>
				<span>LOCAL_NOTE</span>
				</li>
			</ul>

			<a href="#" class="cta-link">
				Explore all courses
				<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
			</a>
			</div>
		</div>
		</div>
	</section>

	<section class="section-new-center-contact-wrapper" id="enquire">
		<div class="container">
			<div class="contact-box">
				<div class="text-center">
					<span class="eyebrow">Contact</span>
					<h2>Contact ICA Kolkata</h2>
				</div>
				<div class="contact">
					<div class="row">
						<div class="col-lg-6">
							<div class="info">
								<!-- <div class="info-item">
									<h4><i class="fas fa-map-marker-alt"></i> Address</h4>
									<p>ICA Edu Skills 2nd Floor, City Centre Building, Park Street, Kolkata, West Bengal - 700016</p>
								</div> -->
								<div class="info-item">
									<h4><i class="fas fa-phone"></i> Phone</h4>
									<p>
										<a href="tel:+919876543210">
											+91 98765 43210
										</a>
									</p>
								</div>
								<div class="info-item">
									<h4><i class="fas fa-envelope"></i> Email</h4>
									<p>
										<a href="mailto:kolkata@icaedu.co.in">
											kolkata@icaedu.co.in
										</a>
									</p>
								</div>

								<ul class="transport-list">
									<li>
										<span><i class="fas fa-train"></i></span>
										<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit repellat inventore expedita</p>
									</li>

									<li>
										<span><i class="fas fa-bus"></i></span>
										<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit repellat inventore expedita</p>
									</li>

									<li>
										<span><i class="fas fa-car"></i></span>
										<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugit repellat inventore expedita</p>
									</li>

									
								</ul>


							</div>
						</div>

						<div class="col-lg-6">
							<div class="map-wrapper">
								<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d29480.29636173401!2d88.347275!3d22.540285!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a027715f3792d11%3A0x5edfe766291f4911!2sICA%20Edu%20Skills%20%7C%20Accounting%20%26%20Taxation%20Training%20Institute%20%7C%20Chowringhee%20%7C%20Exide%20More!5e0!3m2!1sen!2sin!4v1783663139793!5m2!1sen!2sin" width="100%" height="614" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
							</div>
						</div>
						
					</div>					
				</div>
			</div>
		</div>
	</section>
	
	
	<!-- ================= COURSES ================= -->
	<!-- <section class="section-new-center-courses">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="sec-head">
						<span class="eyebrow">Programs at this center</span>
						<h2>Courses you can start now</h2>
						<p>Each course has a direct enquiry button — so a visitor can raise their hand on the exact program they want.</p>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="wrap">
						<div class="course-grid">
						<div class="course">
							<h4>Accounting</h4>
							<p>Practical bookkeeping & financial accounting for real jobs.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							
							<button class="enq" onclick="openModal('Accounting')">Enquire →</button>
							
						</div>
						<div class="course">
							<h4>Tally Prime + GST</h4>
							<p>Industry-standard accounting software with GST compliance.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('Tally Prime + GST')">Enquire →</button>
						</div>
						<div class="course">
							<h4>GST</h4>
							<p>Returns, filing and compliance the way employers expect.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('GST')">Enquire →</button>
						</div>
						<div class="course">
							<h4>Advanced Excel</h4>
							<p>Formulas, dashboards & data analysis for finance roles.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('Advanced Excel')">Enquire →</button>
						</div>
						<div class="course">
							<h4>SAP FICO</h4>
							<p>Financial accounting & controlling on SAP.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('SAP FICO')">Enquire →</button>
						</div>
						<div class="course">
							<h4>SAP MM / SD / PP</h4>
							<p>Materials, sales & production modules on SAP.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('SAP MM/SD/PP')">Enquire →</button>
						</div>
						<div class="course">
							<h4>MIS</h4>
							<p>Management information & reporting skills.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('MIS')">Enquire →</button>
						</div>
						<div class="course">
							<h4>MS Office</h4>
							<p>Word, Excel, PowerPoint for the workplace.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('MS Office')">Enquire →</button>
						</div>
						<div class="course">
							<h4>ZOHO</h4>
							<p>Cloud business apps for modern offices.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('ZOHO')">Enquire →</button>
						</div>
						<div class="course">
							<h4>Cambridge English</h4>
							<p>Spoken English & communication for interviews.</p>
							<div>
								<div class="comment-ratting float-left ul-li mr-3">
									<ul>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
										<li><i class="fas fa-star"></i></li>
									</ul>
								</div>
								<div class="comment-ratting float-left ul-li">
									<h5>269,279 Votes </h5>
								</div>
								<div class="comment-ratting float-left ul-li my-2">
									<h5>305,523 Students </h5>
								</div>
							</div>
							<button class="enq" onclick="openModal('Cambridge English')">Enquire →</button>
						</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section> -->


<section class="section-new-course-table">
    <div class="container">

        <div class="row">
            <div class="col-lg-6">
                <div class="sec-head">
                    <span class="eyebrow">Programs at this Center</span>
                    <h2>Courses You Can Start Now</h2>
                    <p>Each course has a direct enquiry button so a visitor can enquire about their preferred course.</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">

                <div class="table-responsive">

                    <table class="course-table">

                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Modules</th>
                                <th>Duration</th>
                                <th>Enquiry</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>
                                    <h4>Accounting</h4>

                                    <div class="course-review">
                                        <span class="rating">4.8</span>

                                        <span class="stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star-half-alt"></i>
                                        </span>

                                        <strong>(1,245 Reviews)</strong>

                                        <span>2,850 Students</span>
                                    </div>
                                </td>

                                <td>24</td>

                                <td>3 Months</td>

                                <td>
                                    <a href="javascript:void(0);" class="btn-enquire" onclick="openModal('Accounting')">
                                        Enquire Now
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <h4>TallyPrime + GST</h4>

                                    <div class="course-review">
                                        <span class="rating">4.9</span>

                                        <span class="stars">
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </span>

                                        <strong>(2,596 Reviews)</strong>

                                        <span>3,108 Students</span>
                                    </div>
                                </td>

                                <td>32</td>

                                <td>4 Months</td>

                                <td>
                                    <a href="javascript:void(0);" class="btn-enquire" onclick="openModal('TallyPrime + GST')">
                                        Enquire Now
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <h4>GST</h4>

                                    <div class="course-review">
                                        <span class="rating">4.7</span>

                                        <span class="stars">
                                            ★★★★★
                                        </span>

                                        <strong>(875 Reviews)</strong>

                                        <span>1,220 Students</span>
                                    </div>
                                </td>

                                <td>18</td>

                                <td>2 Months</td>

                                <td>
                                    <a href="javascript:void(0);" class="btn-enquire" onclick="openModal('GST')">
                                        Enquire Now
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <h4>Advanced Excel</h4>

                                    <div class="course-review">
                                        <span class="rating">4.8</span>

                                        <span class="stars">
                                            ★★★★★
                                        </span>

                                        <strong>(980 Reviews)</strong>

                                        <span>1,540 Students</span>
                                    </div>
                                </td>

                                <td>20</td>

                                <td>2 Months</td>

                                <td>
                                    <a href="javascript:void(0);" class="btn-enquire" onclick="openModal('Advanced Excel')">
                                        Enquire Now
                                    </a>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <h4>SAP FICO</h4>

                                    <div class="course-review">
                                        <span class="rating">4.9</span>

                                        <span class="stars">
                                            ★★★★★
                                        </span>

                                        <strong>(1,542 Reviews)</strong>

                                        <span>2,210 Students</span>
                                    </div>
                                </td>

                                <td>45</td>

                                <td>6 Months</td>

                                <td>
                                    <a href="javascript:void(0);" class="btn-enquire" onclick="openModal('SAP FICO')">
                                        Enquire Now
                                    </a>
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </div>
</section>








	<section class="new-centre-gallery-section">
		<div class="container">
			<div class="section-title text-center">
				<h2>Centre Gallery</h2>
				<p>Explore our classrooms, events, workshops and student activities.</p>
			</div>

			<!-- Gallery Tabs -->
			<ul class="nav nav-pills justify-content-center new-gallery-tabs mb-5" id="galleryTab" role="tablist">

				<li class="nav-item">
					<a class="nav-link active" data-toggle="pill" href="#gallery1">Gallery 1</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" data-toggle="pill" href="#gallery2">Gallery 2</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" data-toggle="pill" href="#gallery3">Gallery 3</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" data-toggle="pill" href="#gallery4">Gallery 4</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" data-toggle="pill" href="#gallery5">Gallery 5</a>
				</li>

			</ul>

			<div class="tab-content">

				<!-- Gallery 1 -->
				<div class="tab-pane fade show active" id="gallery1">

					<div class="row new-gallery-popup">
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-1.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-1.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-2.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-2.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-3.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-3.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
					</div>

				</div>

				<!-- Gallery 2 -->
				<div class="tab-pane fade" id="gallery2">
					<div class="row new-gallery-popup">
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-1.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-1.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-2.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-2.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-3.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-3.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>

				<!-- Gallery 3 -->
				<div class="tab-pane fade" id="gallery3">
					<div class="row new-gallery-popup">
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-1.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-1.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-2.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-2.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-3.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-3.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>

				<!-- Gallery 4 -->
				<div class="tab-pane fade" id="gallery4">
					<div class="row new-gallery-popup">
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-1.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-1.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-2.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-2.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-3.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-3.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>
				<!-- Gallery 5 -->
				<div class="tab-pane fade" id="gallery5">
					<div class="row new-gallery-popup">
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-1.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-1.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-2.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-2.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
						<div class="col-lg-3 col-md-4 col-6">
							<div class="new-gallery-item">
								<a href="{{ url('assets/images/center-gallery-img-3.webp') }}">
									<img src="{{ url('assets/images/center-gallery-img-3.webp') }}" alt="" class="img-fluid">
									<div class="new-gallery-overlay">
										<i class="fas fa-search-plus"></i>
									</div>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	



	<!-- <section class="section-new-center-reach">
		<div class="container">
			<div class="row">
			<div class="col-lg-6">
				<div class="sec-head">
				<span class="eyebrow">
					<i class="fas fa-map-marker-alt"></i>
					How to reach
				</span>
				<h2>Getting to ICA Locality</h2>
				<p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Deserunt ad, sed tempore perferendis, commodi, accusantium ipsum vero rem facere sint molestiae est velit harum dicta cumque sequi placeat unde provident.</p>
				<div class="map-info">
					<div class="map-info-item">
					<div class="icon-box">
						<i class="fas fa-map-marker-alt"></i>
					</div>
						<span>ICA Edu Skills, Chowringhee, Kolkata</span>
					</div>
					<div class="map-info-item">
					<div class="icon-box">
						<i class="far fa-clock"></i>
					</div>
						<span>Mon – Sat: 9:00 AM – 7:00 PM</span>
					</div>
					<div class="map-info-item">
						<div class="icon-box">
							<i class="fas fa-phone"></i>
						</div>
					<span>+91 98765 43210</span>
					</div>
				</div>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="map-wrapper">
				<iframe
					src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4382.272957634086!2d88.34701556326105!3d22.540263439700077!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a027715f3792d11%3A0x5edfe766291f4911!2sICA%20Edu%20Skills%20%7C%20Accounting%20%26%20Taxation%20Training%20Institute%20%7C%20Chowringhee%20%7C%20Exide%20More!5e0!3m2!1sen!2sin!4v1782213054249!5m2!1sen!2sin"
					allowfullscreen=""
					loading="lazy"
					referrerpolicy="no-referrer-when-downgrade"
					title="ICA Locality Map">
				</iframe>
				</div>
			</div>
			</div>
		</div>
	</section> -->



	
	<section class="section-new-center-placements-wrapper">
		<div class="container">
			<div class="sec-head">
				<span class="eyebrow">Outcomes</span>
				<h2>Placements from ICA LOCALITY</h2>
				<p>Recent alumni of this centre. Placement assistance is provided subject to eligibility.</p>
			</div>
			<!-- <div class="row">
				<div class="col-lg-3">
					<div class="new-center-placements-bar">

						<div class="media">
							<img class="mr-3" src="..." alt="Generic placeholder image">
							<div class="media-body">
								<h4 class="mt-0">Soumita Dey</h4>
								<h5>Studied From : Dunlop</h5>
								<p>Placed At: HDB Financial Services</p>
							</div>
						</div>

						<img src="https://placehold.co/100x100" alt="">
						<h4></h4>
						<h5></h5>
						<h6>Placed At: mPokket</h6>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="new-center-placements-bar">
						<img src="https://placehold.co/100x100" alt="">
						<h4>Anish Gandhi</h4>
						<h5>Accounts Executive</h5>
						<h6>TCS</h6>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="new-center-placements-bar">
						<img src="https://placehold.co/100x100" alt="">
						<h4>Anish Gandhi</h4>
						<h5>Accounts Executive</h5>
						<h6>TCS</h6>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="new-center-placements-bar">
						<img src="https://placehold.co/100x100" alt="">
						<h4>Anish Gandhi</h4>
						<h5>Accounts Executive</h5>
						<h6>TCS</h6>
					</div>
				</div>
			</div> -->
			<div class="row">
				<div class="col-lg-12">
					<ul>
						<li>
							<img src="https://placehold.co/100x100" alt="" class="img-fluid">
							<h4>Soumita Dey</h4>
							<h5>Studied From : Dunlop</h5>
							<p><strong>Placed At:</strong> HDB Financial Services</p>
							<h6><strong>CTC:</strong> 20000</h6>
						</li>
						<li>
							<img src="https://placehold.co/100x100" alt="" class="img-fluid">
							<h4>Soumita Dey</h4>
							<h5>Studied From : Dunlop</h5>
							<p><strong>Placed At:</strong> HDB Financial Services</p>
							<h6><strong>CTC:</strong> 20000</h6>
						</li>
						<li>
							<img src="https://placehold.co/100x100" alt="" class="img-fluid">
							<h4>Soumita Dey</h4>
							<h5>Studied From : Dunlop</h5>
							<p><strong>Placed At:</strong> HDB Financial Services</p>
							<h6><strong>CTC:</strong> 20000</h6>
						</li>
						<li>
							<img src="https://placehold.co/100x100" alt="" class="img-fluid">
							<h4>Soumita Dey</h4>
							<h5>Studied From : Dunlop</h5>
							<p><strong>Placed At:</strong> HDB Financial Services</p>
							<h6><strong>CTC:</strong> 20000</h6>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</section>


	<div class="section-comments2" id="testimonials">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h2 class="heading text-white mb-5">What Our <span>Students' Says</span></h2>
                </div>
                <div class="col-lg-4 px-2">
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/vikas-srivastava.webp" class="align-self-start profile-comments-img mr-3" alt="Vikash Srivastava">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Vikash Srivastava</h5>
                                        <h6 class="mt-0 mb-0">Financial Analyst, Tradebull Securities</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>What impressed me most is the program’s 360-degree approach—combining technical analysis, macro insights, and fundamental analysis into clear, actionable strategies. It offers a complete roadmap for building a disciplined trading career</p>
                    </div>
                    
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/sayan.webp" class="align-self-start profile-comments-img mr-3" alt="Sayan Majumder">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Sayan Majumder</h5>
                                        <h6 class="mt-0 mb-0">Option Trader, Excel Stock Broking</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>Unlike most surface-level programs, this 5-course track delivers a true market-ready journey—seamlessly moving from macro fundamentals to advanced F&O strategies. It’s the most complete roadmap I’ve seen for anyone serious about trading at a professional level.</p>
                    </div>
                    
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/alok.webp" class="align-self-start profile-comments-img mr-3" alt="Aloke Ghorami">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Aloke Ghorami</h5>
                                        <h6 class="mt-0 mb-0">Option Trader, Excel Stock Broking</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>This program stands out for its professional approach to derivatives trading. It seamlessly integrates Technical Analysis with Futures & Options, focusing on risk-defined strategies, Greeks, and volatility—rather than directional gambling. A clear roadmap for trading with discipline and a professional mindset.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 px-2">
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/abhijit-dey.webp" class="align-self-start profile-comments-img mr-3" alt="Abhijit Dey">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Abhijit Dey</h5>
                                        <h6 class="mt-0 mb-0">Research Analyst, VC Corporate Advisors</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>Successful investing isn’t about chasing hot tips—it’s about understanding intrinsic value. This curriculum’s strong focus on Fundamental Analysis equips students to cut through market noise, analyze balance sheets, assess management quality, and build a solid foundation for Macroeconomics, equity advisory</p>
                    </div>
                
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/asish-kr-singh.webp" class="align-self-start profile-comments-img mr-3" alt="Ashish Kumar Singh">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Ashish Kumar Singh</h5>
                                        <h6 class="mt-0 mb-0">Mutual Fund Advisor, Shine Capital</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>Having seen the markets from inside Shine Capital Advisors, I find this 5-course curriculum exceptionally structured. It goes beyond trading to build strong analytical skills by integrating Macroeconomics and Technical Analysis—ideal for anyone aiming for consistent, data-driven investing over speculation.</p>
                    </div>
                    
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/dhruv-jaiswal.webp" class="align-self-start profile-comments-img mr-3" alt="Dhruv Jaiswal">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Dhruv Jaiswal</h5>
                                        <h6 class="mt-0 mb-0">Financial Anlyst, VC Corporate Advisors</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>These courses effectively bridge academic theory and real-world trading by integrating Macroeconomics with Technical Analysis. Instead of treating them separately, the program shows how macro shifts impact market charts.</p>
                    </div>
                </div>
                
                <div class="col-lg-4 px-2">
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/subrata-dutta.webp" class="align-self-start profile-comments-img mr-3" alt="Subrata Dutta">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Subrata Dutta</h5>
                                        <h6 class="mt-0 mb-0">Financial Analyst, Tradebull Securities</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>Most traders struggle by relying on a single indicator. What stands out about this program is its integration of Macroeconomics with Technical Analysis—teaching the global why before the chart-based when. Working at Tradebulls, I see the value of this structured approach every day.</p>
                    </div>
                    
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/shivum-chakraborty-new.webp" class="align-self-start profile-comments-img mr-3" alt="Shivum Chakraborty">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Shivum Chakraborty</h5>
                                        <h6 class="mt-0 mb-0">Relation Manager, Sharekhan</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>Institutional research is driven by data, not guesswork. This 5-course program delivers the rigor used by firms like Sharekhan, integrating Macroeconomics and Fundamental Analysis into a professional framework that most retail courses miss. It’s a clear roadmap to understanding how big players evaluate the market.</p>
                    </div>
                    
                    <div class="comments-box mb-3">
                        <div class="d-flex justify-content-between">
                            <div class="item">
                                <div class="media">
                                    <img src="/assets/frontend/stock-market-courses/images/rohit-biswas.webp" class="align-self-start profile-comments-img mr-3" alt="Rohit Biswas">
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-0">Rohit Biswas</h5>
                                        <h6 class="mt-0 mb-0">Trader, HDFC Securrities</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="item">
                                <img src="/assets/frontend/stock-market-courses-v1/images/google-img.webp" class="align-self-start mr-3" alt="..." style="width: 23px;">
                            </div>
                        </div>
                        <div class="mb-4">
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-star-s-fill text-warning"></i>
                            <i class="ri-checkbox-circle-fill text-primary"></i>
                        </div>
                        <p>This 5-course program is a highly practical toolkit for real-time trading. The Technical Analysis and F&O modules offer a proven framework to spot high-probability trades and manage risk—perfect for anyone ready to trade professionally, not gamble.</p>
                    </div>
                </div>

                <div class="col-lg-12 text-center mt-5">
                    <a onclick="lead_capture_form_btn(1,'')" href="javascript:;" class="btn btn-center-page">Take a FREE Demo Class<i class="ri-arrow-right-up-line"></i></a>
                </div>

            </div>
        </div>
    </div>


	<!-- <section class="new-alumni-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="text-center my-5">
						<h6>Land Your Dream Job with Expert Guidance</h6>
						<h3 class="text-highlight fw-bold mt-3 mb-4">Our Alumni work with <span>Brands Like</span></h3>    
						<p>We ensure that our students are placed among the best companies in the industry to have a bright future in their career. So we offer grooming and best in class placement opportunities for our students.</p>                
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
	</section> -->




	<!-- <section class="new-alumni-wrapper">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-8">
					<div class="section-title text-center">
						<h2>Our Alumni Worked At</h2>
						<p>We ensure that our students are placed among the best companies in the industry through professional grooming and placement support.</p>
					</div>
				</div>
			</div>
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
	</section> -->




	<!-- <section class="section-city-wrapper">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center mb-5">
                    <h2 class="section-heading mb-3">Certification</h2>
                    <p class="mb-4">Lorem ipsum dolor sit, amet consectetur adipisicing elit Odio eaque facere consequatur quidem sequi et tempora est, autem atque ex ipsum reprehenderit.</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-3 px-2 col-md-6 text-center">
                    <img src="https://www.icajobguarantee.com/assets/img/ica-plus.webp" alt="GST Certification">
                    <h4 class="mt-4">ICA + NSDC Certificate</h4>
                </div>
                <div class="col-lg-3 px-2 col-md-6 text-center">
                    <img src="https://www.icajobguarantee.com/assets/img/sap-certificate.jpeg" alt="GST Certification">
                    <h4 class="mt-4">SAP FICO End User Certificate</h4>
                </div>
                <div class="col-lg-3 px-2 col-md-6 text-center">
                    <img src="https://www.icajobguarantee.com/assets/img/ms-office-course-certification.jpeg" alt="GST Certification">
                    <h4 class="mt-4">Microsoft Office Certificate</h4>
                </div>
                <div class="col-lg-3 px-2 col-md-6 text-center">
                    <img src="https://www.icajobguarantee.com/assets/img/zoho-books-certification.jpeg" alt="GST Certification">
                    <h4 class="mt-4">ZOHO Training Shop Certification</h4>
                </div>
            </div>
        </div>
    </section> -->



	<section class="section-hiring-partners">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-9 text-center mb-5">
					<h2>Hiring Partners</h2>
					<h3 class="section-heading">Local Employers Who’ve Hired Our Alumni</h3>
					<p>Companies in and around <strong>Kolkata</strong> that have recruited students from this centre.</p>
				</div>
			</div>
			<ul>
				<li>
					<img src="https://placehold.co/180x80?text=HDFC" class="img-fluid" alt="">
					<h4>HDFC Bank</h4>
				</li>
				<li>
					<img src="https://placehold.co/180x80?text=ICICI" class="img-fluid" alt="">
					<h4>ICICI Bank</h4>
				</li>
				<li>
					<img src="https://placehold.co/180x80?text=Axis" class="img-fluid" alt="">
					<h4>Axis Bank</h4>
				</li>
				<li>
					<img src="https://placehold.co/180x80?text=TCS" class="img-fluid" alt="">
					<h4>TCS</h4>
				</li>
				<li>
					<img src="https://placehold.co/180x80?text=Infosys" class="img-fluid" alt="">
					<h4>Infosys</h4>
				</li>
			</ul>
		</div>
	</section>


	<section class="section-city-wrapper">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-7 text-center section-title">
					<h2>Professional Certification</h2>
					<p>Click any certificate to view it in full size.</p>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-3 col-md-6 mb-4">

				<div class="certificate-card">

				<a class="popup-gallery" href="https://www.icajobguarantee.com/assets/img/ica-plus.webp">

				<div class="certificate-image">

				<img src="https://www.icajobguarantee.com/assets/img/ica-plus.webp" class="img-fluid">

				<div class="certificate-overlay">

				<i class="fas fa-search-plus"></i>

				</div>

				</div>

				</a>

				<div class="certificate-content">

				<h4>ICA + NSDC Certificate</h4>

				</div>

				</div>

				</div>

				<div class="col-lg-3 col-md-6 mb-4">

				<div class="certificate-card">

				<a class="popup-gallery" href="https://www.icajobguarantee.com/assets/img/sap-certificate.jpeg">

				<div class="certificate-image">

				<img src="https://www.icajobguarantee.com/assets/img/sap-certificate.jpeg" class="img-fluid">

				<div class="certificate-overlay">

				<i class="fas fa-search-plus"></i>

				</div>

				</div>

				</a>

				<div class="certificate-content">

				<h4>SAP FICO Certificate</h4>

				</div>

				</div>

				</div>

				<div class="col-lg-3 col-md-6 mb-4">

				<div class="certificate-card">

				<a class="popup-gallery" href="https://www.icajobguarantee.com/assets/img/ms-office-course-certification.jpeg">

				<div class="certificate-image">

				<img src="https://www.icajobguarantee.com/assets/img/ms-office-course-certification.jpeg" class="img-fluid">

				<div class="certificate-overlay">

				<i class="fas fa-search-plus"></i>

				</div>

				</div>

				</a>

				<div class="certificate-content">

				<h4>Microsoft Office Certificate</h4>

				</div>

				</div>

				</div>

				<div class="col-lg-3 col-md-6 mb-4">

				<div class="certificate-card">

				<a class="popup-gallery" href="https://www.icajobguarantee.com/assets/img/zoho-books-certification.jpeg">

				<div class="certificate-image">

				<img src="https://www.icajobguarantee.com/assets/img/zoho-books-certification.jpeg" class="img-fluid">

				<div class="certificate-overlay">

				<i class="fas fa-search-plus"></i>

				</div>

				</div>

				</a>

				<div class="certificate-content">

				<h4>ZOHO Books Certificate</h4>

				</div>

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
					<div class="accordion">
                        <input type="checkbox" id="section3" class="accordion-input" />
                        <label for="section3" class="accordion-label">Are these job oriented courses suitable for non-commerce students?</label>
                        <div class="accordion-content">
                            <p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
                        </div>
                    </div>
					<div class="accordion">
                        <input type="checkbox" id="section4" class="accordion-input" />
                        <label for="section4" class="accordion-label">Are these job oriented courses suitable for non-commerce students?</label>
                        <div class="accordion-content">
                            <p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
                        </div>
                    </div>
					<div class="accordion">
                        <input type="checkbox" id="section5" class="accordion-input" />
                        <label for="section5" class="accordion-label">Are these job oriented courses suitable for non-commerce students?</label>
                        <div class="accordion-content">
                            <p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
                        </div>
                    </div>
					<div class="accordion">
                        <input type="checkbox" id="section6" class="accordion-input" />
                        <label for="section6" class="accordion-label">Are these job oriented courses suitable for non-commerce students?</label>
                        <div class="accordion-content">
                            <p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
                        </div>
                    </div>
					<div class="accordion">
                        <input type="checkbox" id="section7" class="accordion-input" />
                        <label for="section7" class="accordion-label">Are these job oriented courses suitable for non-commerce students?</label>
                        <div class="accordion-content">
                            <p>Yes. While a commerce background helps, our job oriented courses start from the fundamentals, making it possible for non-commerce students to learn and secure a job in the finance sector.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>		
	
	



<div class="center-new-img-bar">
    <div class="container">
        <div class="row justify-content-center">
			<div class="col-lg-9">
				<div class="location-toolbar mb-5">

					<!-- Heading -->
					<h2 class="location-heading">Find By Location</h2>

					<!-- State dropdown -->
					<div class="location-filter">
						<div class="location-icon">
							<i class="fas fa-map-marker-alt"></i>
						</div>

						<div class="location-field">
							<label class="location-label" for="center-find-state">
								Find By States
							</label>

							<select class="location-select"
									id="center-find-state"
									name="state">

								<option value="West Bengal" selected>West Bengal</option>
								<option value="Andhra Pradesh">Andhra Pradesh</option>
								<option value="Arunachal Pradesh">Arunachal Pradesh</option>
								<option value="Assam">Assam</option>
								<option value="Bihar">Bihar</option>
								<option value="Chhattisgarh">Chhattisgarh</option>
								<option value="Goa">Goa</option>
								<option value="Gujarat">Gujarat</option>
								<option value="Haryana">Haryana</option>
								<option value="Himachal Pradesh">Himachal Pradesh</option>
								<option value="Jharkhand">Jharkhand</option>
								<option value="Karnataka">Karnataka</option>
								<option value="Kerala">Kerala</option>
								<option value="Madhya Pradesh">Madhya Pradesh</option>
								<option value="Maharashtra">Maharashtra</option>
								<option value="Manipur">Manipur</option>
								<option value="Meghalaya">Meghalaya</option>
								<option value="Mizoram">Mizoram</option>
								<option value="Nagaland">Nagaland</option>
								<option value="Odisha">Odisha</option>
								<option value="Punjab">Punjab</option>
								<option value="Rajasthan">Rajasthan</option>
								<option value="Sikkim">Sikkim</option>
								<option value="Tamil Nadu">Tamil Nadu</option>
								<option value="Telangana">Telangana</option>
								<option value="Tripura">Tripura</option>
								<option value="Uttar Pradesh">Uttar Pradesh</option>
								<option value="Uttarakhand">Uttarakhand</option>
								<option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
								<option value="Chandigarh">Chandigarh</option>
								<option value="Dadra and Nagar Haveli and Daman and Diu">Dadra and Nagar Haveli and Daman and Diu</option>
								<option value="Delhi">Delhi</option>
								<option value="Jammu and Kashmir">Jammu and Kashmir</option>
								<option value="Ladakh">Ladakh</option>
								<option value="Lakshadweep">Lakshadweep</option>
								<option value="Puducherry">Puducherry</option>
							</select>
						</div>
					</div>

					<!-- Divider -->
					<div class="location-divider"></div>

					<!-- City dropdown: 20 options -->
					<div class="location-filter">
						<div class="location-icon">
							<i class="fas fa-crosshairs"></i>
						</div>

						<div class="location-field">
							<label class="location-label" for="center-find-city">
								Find By City
							</label>

							<select class="location-select" id="center-find-city"name="city">
								<option value="Kolkata" selected>Kolkata</option>
								<option value="Mumbai">Mumbai</option>
								<option value="Delhi">Delhi</option>
								<option value="Bengaluru">Bengaluru</option>
								<option value="Chennai">Chennai</option>
								<option value="Hyderabad">Hyderabad</option>
								<option value="Pune">Pune</option>
								<option value="Ahmedabad">Ahmedabad</option>
								<option value="Jaipur">Jaipur</option>
								<option value="Lucknow">Lucknow</option>
								<option value="Bhopal">Bhopal</option>
								<option value="Patna">Patna</option>
								<option value="Bhubaneswar">Bhubaneswar</option>
								<option value="Ranchi">Ranchi</option>
								<option value="Guwahati">Guwahati</option>
								<option value="Chandigarh">Chandigarh</option>
								<option value="Kochi">Kochi</option>
								<option value="Surat">Surat</option>
								<option value="Indore">Indore</option>
								<option value="Dehradun">Dehradun</option>
							</select>
						</div>
					</div>

					<!-- Find Nearby -->
					<a href="/centers/" class="location-nearby-btn">
						Find Nearby
					</a>

				</div>
			</div>						

            <div class="col-lg-4 col-md-6 col-12">
                <article class="center-card">
                    <!-- Image Banner -->
                    <div class="center-banner">
                        <div class="center-banner-image" style="background-image: url('{{ url('assets/images/dalhousie-centre.webp') }}');"></div>
                        <img src="{{ url('assets/images/blue-safe.png') }}" alt="" class="center-blue-shape">
                        <div class="center-banner-content">
                            <h3 class="center-brand">ICA</h3>
                            <h4 class="center-location-title">Dalhousie</h4>
                            <div class="center-title-line"></div>
                            <div class="center-location-list">
                                <div class="center-location-item">
                                    <span>Kolkata</span>
                                </div>
                                <div class="center-location-item">
                                    <span>West Bengal</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div class="center-card-body">
                        <h5 class="center-card-heading">ICA Dalhousie Centre</h5>
                        <p class="center-card-description">Explore practical accounting, taxation and career-focused courses at our Dalhousie centre in Kolkata.</p>
                        <div class="center-card-footer text-center">
                            <div class="course-type-list">														
								<a class="btn-filled" href="javascript:void(0)" onclick=""><i class="fas fa-download"></i> Brochure</a>
							</div>
							<div class="course-type-list">														
								<a class="btn-outline" target="_blank" href="" >Know More <i class="fas fa-caret-right"></i></a>
							</div>
                        </div>
                    </div>
                </article>
            </div>

			<div class="col-lg-4 col-md-6 col-12">
                <article class="center-card">
                    <!-- Image Banner -->
                    <div class="center-banner">
                        <div class="center-banner-image" style="background-image: url('{{ url('assets/images/dalhousie-centre.webp') }}');"></div>
                        <img src="{{ url('assets/images/blue-safe.png') }}" alt="" class="center-blue-shape">
                        <div class="center-banner-content">
                            <h3 class="center-brand">ICA</h3>
                            <h4 class="center-location-title">Dalhousie</h4>
                            <div class="center-title-line"></div>
                            <div class="center-location-list">
                                <div class="center-location-item">
                                    <span>Kolkata</span>
                                </div>
                                <div class="center-location-item">
                                    <span>West Bengal</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div class="center-card-body">
                        <h5 class="center-card-heading">ICA Dalhousie Centre</h5>
                        <p class="center-card-description">Explore practical accounting, taxation and career-focused courses at our Dalhousie centre in Kolkata.</p>
                        <div class="center-card-footer">
                            <a href="#" class="center-card-link">
                                Brochure
                                <i class="fas fa-download"></i>
                            </a>
                            <a href="#" class="center-card-link">
                                View More
                                <i class="fas fa-caret-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>

			<div class="col-lg-4 col-md-6 col-12">
                <article class="center-card">
                    <!-- Image Banner -->
                    <div class="center-banner">
                        <div class="center-banner-image" style="background-image: url('{{ url('assets/images/dalhousie-centre.webp') }}');"></div>
                        <img src="{{ url('assets/images/blue-safe.png') }}" alt="" class="center-blue-shape">
                        <div class="center-banner-content">
                            <h3 class="center-brand">ICA</h3>
                            <h4 class="center-location-title">Dalhousie</h4>
                            <div class="center-title-line"></div>
                            <div class="center-location-list">
                                <div class="center-location-item">
                                    <span>Kolkata</span>
                                </div>
                                <div class="center-location-item">
                                    <span>West Bengal</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Details -->
                    <div class="center-card-body">
                        <h5 class="center-card-heading">ICA Dalhousie Centre</h5>
                        <p class="center-card-description">Explore practical accounting, taxation and career-focused courses at our Dalhousie centre in Kolkata.</p>
                        <div class="center-card-footer">
                            <a href="#" class="center-card-link">
                                Brochure
                                <i class="fas fa-download"></i>
                            </a>
                            <a href="#" class="center-card-link">
                                View More
                                <i class="fas fa-caret-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>

        </div>
    </div>
</div>								










	

	<!-- <section class="section-new-center-tags-wrapper">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<p><strong>Tags:</strong> Education Franchise | Franchise India | Vocational Training | ICA Edu Skills | Skill Development | Business Investment</p>
				</div>
			</div>
		</div>
	</section> -->




	
    @endsection
@section('script')
<!-- ============================================================== -->
<!-- CHARTS -->
@endsection