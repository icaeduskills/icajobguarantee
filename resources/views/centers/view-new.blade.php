@extends('layouts.main')
@section('content')
	<div class="hero-wrapper-center-page">
		<div class="container">
			<div class="row justify-content-between align-items-center">
				<div class="col-lg-6">
					<h4 class="pre-heading"><i class="fas fa-map-marker-alt mr-2"></i>ICA EDU SKILLS {{ $contentMain->name }}

					</h4>

					<h1>{{ $contentMain->banner_title }}</h1>
					<div class="banner-sub-text">
						<p>{{ $contentMain->excerpt }}</p>
					</div>
					<h2 class="mt-4">Our Skill Partners</h2>

					<div class="skill-partner-slider">

						<ul class="franchise-banner-list-points3">

							<li><img src="/assets/images/nsdc-logo.webp" alt="NSDC Certification" class="img-fluid"></li>

							<li><img src="/assets/images/ms-logo.webp" alt="Microsoft Certification" class="img-fluid"></li>

							<li><img src="/assets/images/sap-fico-logo.webp" alt="SAP Certification" class="img-fluid"></li>

							<li><img src="/assets/images/zoho-logo.webp" alt="ZOHO Certification" class="img-fluid"></li>

							<li><img src="/assets/images/nsdc-logo.webp" alt="NSDC Certification" class="img-fluid"></li>

							<li><img src="/assets/images/ms-logo.webp" alt="Microsoft Certification" class="img-fluid"></li>

							<li><img src="/assets/images/sap-fico-logo.webp" alt="SAP Certification" class="img-fluid"></li>

							<li><img src="/assets/images/zoho-logo.webp" alt="ZOHO Certification" class="img-fluid"></li>

						</ul>

					</div>

					<div class="banner-address-item">

						<div class="banner-address-icon">

							<i class="fas fa-map-marker-alt"></i>

						</div>

						<div class="address-content">

							<h4>Address</h4>

							<p>{{ $contentMain->address }}

							</p>

						</div>

					</div>

				</div>

				<div class="col-lg-5 col-md-7">

					<div class="highlighted-content-wrapper text-center">

                    <div class="ad_banner_form_wrapeer bg-white" >

                        <div class="register-fomr-title text-center">

                            <h3 class="bold-font" style="font-size: 23px!important;"><span> Become a </span><br /> Certified Accounting Professional </h3>

                            <p style="color: #222!important;" class="bold-font">Get expert guidance to choose the right career course and build job-ready skills for a successful career.</p>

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



	<section class="section-new-center-about-wrapper" id="about">

		<div class="container">

			<div class="about-grid">

				<!-- Left Column -->

				<div class="left-col">

					<div class="img-wrap">

						<img src="{{ url('/public/custom-fields/images/' . $contentMain->director_photo) }}"

							alt="Center Director" class="center-img" />

					</div>



					<div class="director-card">

						<div class="director-meta">

							<div class="avatar" aria-hidden="true">RK</div>

							<div class="director-info">

								<p class="director-name"> {{ $contentMain->director_name }}</p>

								<p class="director-title">Centre Director, ICA {{ $contentMain->name }}</p>

							</div>

						</div>

						<div class="quote-divider"></div>

						<blockquote class="director-quote">

							"{{ $contentMain->director_msg }}"

						</blockquote>

					</div>

				</div>



				<!-- Right Column -->

				<div class="right-col">

					<p class="eyebrow">About this centre</p>

					<h2 class="section-heading">Inside ICA <span class="heading-accent">{{ $contentMain->name }}</span></h2>

					<div class="heading-rule"></div>



					<p class="section-desc"> {!! $contentMain->description !!}</p>



					<ul class="meta-list">

						

						<li class="meta-item">

							<span class="meta-icon">

								<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"

									fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"

									stroke-linejoin="round" aria-hidden="true">

									<rect x="2" y="3" width="20" height="14" rx="2" />

									<line x1="8" y1="21" x2="16" y2="21" />

									<line x1="12" y1="17" x2="12" y2="21" />

								</svg>

							</span>

							<span><strong>{{ $contentMain->lab_seats }} seats</strong> in the practical lab</span>

						</li>

						<li class="meta-item">

							<span class="meta-icon">

								<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"

									fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"

									stroke-linejoin="round" aria-hidden="true">

									<polyline points="16 18 22 12 16 6" />

									<polyline points="8 6 2 12 8 18" />

								</svg>

							</span>

							<span>Training in <strong>{{ $contentMain->languages }}</strong></span>

						</li>

						<li class="meta-item">

							<span class="meta-icon">

								<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"

									fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round"

									stroke-linejoin="round" aria-hidden="true">

									<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z" />

									<circle cx="12" cy="10" r="3" />

								</svg>

							</span>

							<span>{{ $contentMain->local_note }}</span>

						</li>

					</ul>



					<a href="#" class="cta-link">

						Explore all courses

						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none"

							stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"

							aria-hidden="true">

							<line x1="5" y1="12" x2="19" y2="12" />

							<polyline points="12 5 19 12 12 19" />

						</svg>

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

					<h2>{{ $contentMain->contact_title}}</h2>

				</div>

				<div class="contact">

					<div class="row">

						<div class="col-lg-6">

							<div class="info">

								<div class="info-item">

									<h4><i class="fas fa-phone"></i> Phone</h4>

									<p>

										<a href="tel:{{ $contentMain->mobile}}">

											{{ $contentMain->mobile}}

										</a>

									</p>

								</div>

								<div class="info-item">

									<h4><i class="fas fa-envelope"></i> Email</h4>

									<p>

										<a href="mailto:{{ $contentMain->email}}">

											{{ $contentMain->email}}

										</a>

									</p>

								</div>

								<div class="transport-list">

									{!! $contentMain->route_map !!}

								</div>



							</div>

						</div>



						<div class="col-lg-6">

							<div class="map-wrapper">

								{!! $contentMain->gmap_location!!}

							</div>

						</div>



					</div>

				</div>

			</div>

		</div>

	</section>

	 

	@if(!empty($gallery))

		<section class="new-centre-gallery-section">
			<div class="container">
				<div class="section-title text-center">
					<h2>Centre Gallery</h2>
					<p>Explore our classrooms, events, workshops and student activities.</p>
				</div>



				<!-- Gallery Tabs -->

				<!-- <ul class="nav nav-pills justify-content-center new-gallery-tabs mb-5" id="galleryTab" role="tablist">

					@php 

					$counter = 0;

					@endphp

					@foreach($gallery as $key => $value)

					<li class="nav-item">

						<a class="nav-link @if($counter == 0) active @endif" data-toggle="pill" href="#gallery{{$key}}">{{$value['name']}}</a>

					</li>

					@php $counter++; @endphp

					@endforeach

				</ul>



				<div class="tab-content">

					@php

					$counter = 0;

					@endphp

					@foreach($gallery as $key => $value)

					<div class="tab-pane fade show @if($counter == 0) active @endif" id="gallery{{$key}}">

						<div class="row new-gallery-popup">

							@foreach($value['images'] as $img)

							<div class="col-lg-3 col-md-4 col-6">

								<div class="new-gallery-item">

									<a href="{{url('/public/gallery/'.$img)}}">

										<img src="{{url('/public/gallery/'.$img)}}" alt="" class="img-fluid">

										<div class="new-gallery-overlay">

											<i class="fas fa-search-plus"></i>

										</div>

									</a>

								</div>

							</div>

							@endforeach

						</div>

					</div>

					@php $counter++; @endphp

					@endforeach

				</div> -->



<ul class="nav nav-pills justify-content-center new-gallery-tabs mb-5"
    id="galleryTab"
    role="tablist">

    @foreach($gallery as $key => $value)

        <li class="nav-item" role="presentation">

            <button
                class="nav-link @if($loop->first) active @endif"
                id="gallery-tab-{{ $loop->index }}"
                data-bs-toggle="pill"
                data-bs-target="#gallery{{ $loop->index }}"
                type="button"
                role="tab"
                aria-controls="gallery{{ $loop->index }}"
                aria-selected="{{ $loop->first ? 'true' : 'false' }}">

                {{ $value['name'] }}

            </button>

        </li>

    @endforeach

</ul>


<div class="tab-content" id="galleryTabContent">

    @foreach($gallery as $key => $value)

        <div
            class="tab-pane fade @if($loop->first) show active @endif"
            id="gallery{{ $loop->index }}"
            role="tabpanel"
            aria-labelledby="gallery-tab-{{ $loop->index }}"
            tabindex="0">

            <div class="row new-gallery-popup">

                @foreach($value['images'] as $img)

                    <div class="col-lg-3 col-md-4 col-6">

                        <div class="new-gallery-item">

                            <a href="{{ url('/public/gallery/'.$img) }}">

                                <img
                                    src="{{ url('/public/gallery/'.$img) }}"
                                    alt="{{ $value['name'] }}"
                                    class="img-fluid">

                                <div class="new-gallery-overlay">
                                    <i class="fas fa-search-plus"></i>
                                </div>

                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    @endforeach

</div>


			</div>

		</section>

	@endif



	<section class="section-new-center-courses">

		<div class="container">

			<div class="row">

				<div class="col-lg-6">

					<div class="sec-head">

						<span class="eyebrow">Programs at this center</span>

						<h2>Courses you can start now</h2>

						<p>Each course has a direct enquiry button — so a visitor can raise their hand on the exact program

							they want.</p>

					</div>

				</div>

				<div class="col-lg-12">

					<div class="wrap">

						<div class="course-grid">

							@foreach($courses_of_center as $value)

								<div class="course">

									<h4>{{ $value->name }}</h4>

									<p>{{ substr($value->excerpt, 0, 100) }}...</p>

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

											<h5>{{ number_format($value->number_of_rating) }} Votes </h5>

										</div>

										<div class="comment-ratting float-left ul-li my-2">

											<h5>{{ number_format($value->number_of_enrolled) }} Students </h5>

										</div>

									</div>



									<button class="enq" onclick="openModal('Accounting')">Enquire →</button>



								</div>

							@endforeach



						</div>

					</div>

				</div>

			</div>

		</div>

	</section>



	@if(count(getJoinees($contentMain->id)) > 0)

		<section class="section-new-center-placements-wrapper">

			<div class="container">

				<div class="sec-head">

					<span class="eyebrow">Outcomes</span>

					<h2>Placements from {{ $contentMain->name }}</h2>

					<p>Recent alumni of this centre. Placement assistance is provided subject to eligibility.</p>

				</div>



				<div class="row">

					<div class="col-lg-12">

						<ul>

							@foreach(getJoinees($contentMain->id) as $value)

								<li>

									<img src="{{ url('/public/placements/' . strtolower(str_replace(' ', '-', $value->name)) . '.png') }}"

										alt="Student {{ $value->name }} placement in {{getCourseById($value->course_id)->name}} in {{ getCenterById($value->center_id)->name }}"

										class="img-fluid">

									<h4>{{ $value->name }}</h4>

									<h5>Studied From : {{ getCenterById($value->center_id)->name }}</h5>

									<p><strong>Placed At:</strong> {{ $value->placed_at }} </p>

								</li>

							@endforeach

						</ul>

					</div>

				</div>

			</div>

		</section>

	@endif

	@if(count(getRecruiters($contentMain->id)) > 1 )
	<section class="section-hiring-partners">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-9 text-center mb-5">
					<h2>Hiring Partners</h2>
					<h3 class="section-heading">{{$contentMain->hiring_title}}</h3>
					<p>{{$contentMain->hiring_subtitle}}</p>
				</div>
			</div>
			<ul>
				@foreach(getRecruiters($contentMain->id) as $value)
					<li>
						<img src="{{ (isset($value->featured_image)) ? getSizedImage('thumb', $value->featured_image) : 'https://placehold.co/180x80?text=HDFC' }}"
							class="img-fluid" alt="{{ $value->name }}">
					</li>
				@endforeach
			</ul>
		</div>
	</section>
	@endif
	<section class="section-city-wrapper">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-7 text-center section-title">
					<span>Professional Certification</span>
					<h2>Certification</h2>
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
						<a class="popup-gallery"
							href="https://www.icajobguarantee.com/assets/img/ms-office-course-certification.jpeg">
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
						<a class="popup-gallery"
							href="https://www.icajobguarantee.com/assets/img/zoho-books-certification.jpeg">
							<div class="certificate-image">
								<img src="https://www.icajobguarantee.com/assets/img/zoho-books-certification.jpeg"
									class="img-fluid">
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




	@if($contentMain->career_heading)
	<section class="ica-dombivli-training">
        <div class="container">
            <div class="ica-dombivli-training-inner">

                <div class="ica-dombivli-training-heading">
                    <span class="ica-section-label">BUILD YOUR CAREER</span>

                    <h2>
                        {{ $contentMain->career_heading }}
                    </h2>

                    <p>
                       {{ $contentMain->career_subheading }}
                    </p>
                </div>

               {!! $contentMain->career_description !!}

            </div>
        </div>
    </section>


    <!-- ==========================================
         SECTION 2: COMPANIES & JOB PROFILES
    =========================================== -->

    <section class="ica-dombivli-jobs">
        <div class="container">

            <div class="ica-jobs-heading">
                <span class="ica-section-label">LOCAL CAREER OPPORTUNITIES</span>

                <h2>{{ $contentMain->career_opportunities_heading }}</h2>

                <p>{{ $contentMain->career_opportunities_subheading }}</p>
            </div>


            <!-- Job Statistics -->

            <div class="ica-job-stats">
                {!! $contentMain->career_opportunities_description !!}
            </div>


            <!-- Job Listings Table -->

            <div class="ica-job-table-wrap">

                <div class="ica-job-table-heading">
                    <div>
                        <span class="ica-job-table-label">EXPLORE OPPORTUNITIES</span>
                        <h3>Accounting Job Profiles</h3>
                    </div>

                    <div class="ica-job-table-count">
                        4 Local Areas
                    </div>
                </div>

                <div class="table-responsive">
                    {!! $contentMain->career_opportunities_description_low !!}
                </div>
            </div>


            <!-- Source Note -->

            <p class="ica-jobs-note">
                Source: Public listings on Naukri, LinkedIn, Indeed, Glassdoor, Apna and Job Hai.
                Openings change daily and may already be filled. Company names are shown for
                information only and do not indicate a tie-up with ICA Edu Skills.
            </p>

        </div>
    </section>
	@endif








	<!-- Google Reviews Section with Owl Carousel for this Specific Center -->
	@php 
		$googleReviews = getGoogleReviews($contentMain->uuid, null, 6);
		$avatarColors = ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#7B1FA2', '#009688', '#FF6D00'];
	@endphp
	<section class="google-reviews-section">
		<div class="container">
			<div class="g-summary-card">
				<div class="row align-items-center g-4">
					<div class="col-lg-4 col-md-5 text-center text-md-start">
						<div class="g-brand-badge">
							<svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg">
								<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
								<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
								<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
								<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
							</svg>
							<span>Google Business Profile </span>
						</div>
						<div class="d-flex align-items-baseline justify-content-center justify-content-md-start gap-3">
							<div class="g-rating-big">{{ $googleReviews->rating }}</div>
							<div>
								<div class="g-stars-row">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<div class="g-total-label">Based on {{ number_format($googleReviews->total) }} reviews</div>
							</div>
						</div>
						<p class="text-muted small mt-2 mb-0">
							<i class="fas fa-check-circle text-success me-1"></i> 100% Authentic Student Feedback Pan-India
						</p>
					</div>
					<div class="col-lg-5 col-md-7">
						<div class="g-histogram">
							@foreach($googleReviews->starCountsinPercents as $key => $value)
								<div class="g-hist-row" title="Click to filter by {{ $key }} stars">
									<span class="g-hist-num">{{ $key }}</span>
									<i class="fas fa-star g-hist-star"></i>
									<div class="g-hist-track">
										<div class="g-hist-fill" style="width: {{ $value }}%;"></div>
									</div>
									<span class="g-hist-pct">{{ $value }}%</span>
								</div>
							@endforeach
						</div>
					</div>
					<div class="col-lg-3 col-md-12">
						<div class="g-action-box">
							<a href="https://search.google.com/local/writereview?placeid={{ $contentMain->place_id ?? 'ChIJZy0u3W53AjoRQ1ZJpw_lQGY' }}" target="_blank" rel="noopener noreferrer" class="g-btn-write-review">
								<i class="fas fa-pen"></i> Write a Review
							</a>
							<ul class="g-trust-list">
								<li><i class="fas fa-check"></i> 100+ Centers Across India </li>
								<li><i class="fas fa-check"></i> 30+ Years Educational Legacy </li>
								<li><i class="fas fa-check"></i> Any Time Job (ATJ) Card </li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="g-toolbar">
				<div class="row g-3 align-items-center justify-content-between">
					<div class="col-lg-12">
						<div class="g-chips-container">
							<span class="g-chip active" data-filter="all">
								All Reviews ({{ $googleReviews->total }})
							</span>
							<span class="g-chip" data-filter="5star">
								<i class="fas fa-star text-warning"></i> 5 Stars Only
							</span>
							<span class="g-chip" data-filter="rating" data-rating-val="4">
								<i class="fas fa-star text-warning"></i> 4 Stars
							</span>
							<span class="g-chip" data-filter="photos">
								<i class="fas fa-camera text-primary"></i> With Photos
							</span>
							<span class="g-chip" data-filter="course" data-keyword="cia">
								CIA Accounts
							</span>
							<span class="g-chip" data-filter="course" data-keyword="sap">
								SAP FICO
							</span>
							<span class="g-chip" data-filter="course" data-keyword="gst">
								GST & Tax
							</span>
							<span class="g-chip" data-filter="course" data-keyword="tally">
								TallyPrime
							</span>
						</div>
					</div>

					<div class="col-lg-4">
						<div class="d-flex gap-2">
							@if(!empty($centers) && (is_array($centers) || $centers instanceof \Countable) && count($centers) > 0)
								<select id="centerFilterSelect" class="g-center-select">
									<option value="">All Centers</option>
									@foreach($centers as $c)
										<option value="{{ strtolower($c->name) }}">{{ $c->name }}</option>
									@endforeach
								</select>
							@endif
						</div>
					</div>
				</div>
			</div>

			<div class="g-reviews-grid" id="reviewsContainer">
				@foreach($googleReviews->reviews as $index=> $rev) 
					<div class="g-review-card" data-rating="{{ (int)round($rev->rating) }}">
						<div>
							<!-- Top Header: Reviewer Info + Google Icon -->
							<div class="g-card-top">
								<div class="g-reviewer-info">
									<div class="g-avatar">
										@if($rev->profile_photo_url)
											<img src="{{ $rev->profile_photo_url }}" alt="{{ $rev->author_name }}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
											<div class="g-avatar-letter" style="background: {{ $avatarColors[$index % 7] }}; display: none;">{{ strtoupper(substr(trim($rev->author_name), 0, 1)) ?: 'G' }}</div>
										@else
											<div class="g-avatar-letter" style="background: {{ $avatarColors[$index % 7] }};">{{ strtoupper(substr(trim($rev->author_name), 0, 1)) ?: 'G' }}</div>
										@endif
									</div>
									<div class="g-rev-user">
										<div class="g-author-name">{{ $rev->author_name }}</div>
										<div class="g-author-badge">
											<i class="fas fa-check-circle text-primary" style="font-size: 11px;"></i> {{ $rev->badge ?? 'Verified Student'}}
											@if(!empty($rev->center->name))
												<span class="text-muted ms-1">· 
													<a href="{{ route('view-centers',$rev->center->slug) }}" class="g-center-link text-decoration-none text-muted" title="View {{ $rev->center->name }} Details">{{ $rev->center->name }}</a>
												</span>
											@endif
										</div>
									</div>
								</div>
								<svg class="g-google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
									<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
									<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
									<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
									<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
								</svg>
							</div>

							<!-- Stars, Relative Time & Center Location -->
							<div class="g-card-stars-row">
								<div class="g-card-stars">
									@for($s = 1; $s <= 5; $s++)
										@if($s <= $rev->rating)
											<i class="fas fa-star"></i>
										@elseif($s - 0.5 <= $rev->rating)
											<i class="fas fa-star-half-alt"></i>
										@else
											<i class="far fa-star text-muted opacity-50"></i>
										@endif
									@endfor
								</div>
								<span class="g-card-time">{{ timeAgo($rev->review_time) }}</span>
								@if(!empty($rev->center->name))
									<a href="{{ route('view-centers',$rev->center->slug) }}" class="g-center-pill g-center-link" title="Training Center: {{ $rev->center->name }}">
										<i class="fas fa-map-marker-alt"></i> {{ $rev->center->name }}
									</a>
								@endif
							</div>

							<!-- Course Tag -->
							@if($rev->course_tag)
								<div class="g-course-tag">
									<i class="fas fa-graduation-cap me-1"></i> {{ $rev->course_tag }}
								</div>
							@endif

							<!-- Review Text with Expand / Collapse -->
							<div class="g-review-body">
								@if(strlen($rev->comment) > 220)
									<span class="g-text-preview">{{ Str::limit($rev->comment, 200) }}</span>
									<span class="g-text-full d-none">{{ $rev->comment }}</span>
									<button type="button" class="g-read-more-btn" onclick="toggleReadMore(this)">More</button>
								@else
									{{ $rev->comment }}
								@endif
							</div>                        

							<!-- Response from Business Owner (Google My Business Style) -->
							@if($rev->response_from_owner)
								<div class="g-owner-reply-box">
									<div class="g-owner-reply-header">
										<span class="g-owner-reply-title">
											<i class="fas fa-reply"></i> Response from the owner
										</span>
										<span class="g-owner-reply-time">{{ $rev->response_time ?? 'Owner' }}</span>
									</div>
									<p class="g-owner-reply-text">{{ Str::limit($rev->response_from_owner, 100) }}</p>
								</div>
							@endif
						</div>

						<!-- Card Footer -->
						<div class="g-card-footer">
							<button type="button" class="g-helpful-btn" onclick="toggleHelpful(this)">
								<i class="far fa-thumbs-up"></i> Helpful (<span class="g-helpful-count">{{ $rev->likes_count }}</span>)
							</button>
							<span class="g-card-google-verified">
								<i class="fab fa-google text-danger"></i> Verified Google Review
							</span>
						</div>
					</div>
				@endforeach
			</div>

			<!-- Hidden Empty Search Result Indicator -->
			<div id="noMatchMessage" class="g-empty-state d-none mt-4">
				<i class="fas fa-search"></i>
				<h5>No matching Google reviews found</h5>
				<p class="text-muted">Try clearing your search keyword or selecting a different filter.</p>
				<button type="button" class="btn btn-outline-primary btn-sm rounded-pill mt-2" onclick="resetAllFilters()">
					Reset All Filters
				</button>
			</div>
			<div class="row justify-content-center">
				<div class="enroll-btn header-btn gradient-bg text-center text-uppercase ul-li-block bold-font">
					<a href="{{ route('page',['reviews','center_id'=> $contentMain->id]) }}"> See all reviews </a>
				</div>
			</div>
			
		</div>
	</section>
	
	<!-- Google GMB Posts Section with Owl Carousel for this Specific Center -->
	@php
		$centerPosts = getCenterPosts($contentMain->id, 10);
	@endphp
	@if(!empty($centerPosts) && count($centerPosts) > 0)
	<section class="google-post-carousel-section" id="center-posts">
		<div class="container">
			<div class="row mb-4 align-items-center">
				<div class="col-lg-8">
					<div class="g-center-badge">
						<svg viewBox="0 0 24 24" width="16" height="16" xmlns="http://www.w3.org/2000/svg">
							<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
							<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
							<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
							<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
						</svg>
						Google Business Profile Updates
					</div>
					<h2 class="center-posts-title">Updates &amp; Announcements &middot; ICA {{ $contentMain->name }}</h2>
					<p class="center-posts-sub">Stay informed with the latest batch announcements, corporate placement drives, offers, and workshops.</p>
				</div>
				<div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
					<a href="{{ url('/google-posts') }}?center_id={{ $contentMain->id }}" class="btn btn-outline-primary rounded-pill px-4 py-2 font-weight-bold shadow-sm">
						View All Updates <i class="fas fa-arrow-right ml-1"></i>
					</a>
				</div>
			</div>

			<div class="row">
				<div class="col-12">
					<div class="owl-carousel google-post-carousel">
						@foreach($centerPosts as $p)
							@php
								$topicType = $p->topic_type ?? 'STANDARD';
								$isOffer = strtoupper($topicType) === 'OFFER';
								$isEvent = strtoupper($topicType) === 'EVENT';
								$isStandard = strtoupper($topicType) === 'STANDARD';

								$imageUrl = $p->featured_image ?: ($p->image_url ?? null);
								$summary = $p->summary ?? '';
								$isLongText = strlen($summary) > 170;

								// Post Center Info
								$postCenterName = $p->center ? ($p->center->name ?? '') : ($p->centre_title ?? $contentMain->name);
								$postCenterSlug = $p->center ? ($p->center->slug ?? '') : ($contentMain->slug ?? '');
								$postCenterUrl = $postCenterSlug ? url('/centers/' . $postCenterSlug) : url('/centers/' . ($contentMain->slug ?? ''));

								// Call to Action
								$ctaText = $p->cta_button_text ?? null;
								$ctaUrl = $p->cta_button_url ?: ($p->cta_url ?? null);
								if (!$ctaText && !empty($p->call_to_action)) {
									$action = is_array($p->call_to_action) ? ($p->call_to_action['actionType'] ?? null) : null;
									if ($action) {
										$labels = ['BOOK' => 'Book Now', 'ORDER' => 'Order Online', 'SHOP' => 'Shop Now', 'LEARN_MORE' => 'Learn More', 'SIGN_UP' => 'Sign Up', 'CALL' => 'Call Now'];
										$ctaText = $labels[$action] ?? ucwords(strtolower(str_replace('_', ' ', $action)));
									}
								}
								if (!$ctaText) {
									$ctaText = $isOffer ? 'Claim Offer' : ($isEvent ? 'Book Now' : 'Learn More');
								}
								if (!$ctaUrl) {
									$ctaUrl = $p->search_url ?: url('/courses');
								}

								// Event / Offer data
								$eventData = is_array($p->event) ? $p->event : (is_string($p->event) ? json_decode($p->event, true) : null);
								$offerData = is_array($p->offer) ? $p->offer : (is_string($p->offer) ? json_decode($p->offer, true) : null);

								// Formatted time
								$postTime = $p->create_time ?? null;
								if ($postTime instanceof \Carbon\Carbon) {
									$timeDiff = $postTime->diffForHumans();
								} elseif ($postTime) {
									try {
										$timeDiff = \Carbon\Carbon::parse($postTime)->diffForHumans();
									} catch (\Exception $e) {
										$timeDiff = 'Recently';
									}
								} else {
									$timeDiff = 'Recently';
								}

								$badgeClass = 'g-badge-standard';
								$badgeLabel = "What's New";
								if ($isOffer) {
									$badgeClass = 'g-badge-offer';
									$badgeLabel = 'Special Offer';
								} elseif ($isEvent) {
									$badgeClass = 'g-badge-event';
									$badgeLabel = 'Event';
								}

								$shareUrl = $p->search_url ?: url()->current();
							@endphp

							<div class="item">
								<div class="g-post-card">
									<!-- Top Header: Business Info + Google Badge -->
									<div class="g-post-header">
										<div class="g-post-brand">
											<div class="g-post-avatar">
												<img src="{{ url('assets/images/logo.png') }}" onerror="this.src='https://lh3.googleusercontent.com/d/placeholder';" alt="ICA Edu Skills">
											</div>
											<div class="g-post-meta">
												<div class="g-post-business-title">
													ICA Edu Skills
													@if(!empty($postCenterName))
														<span class="g-post-center-name">&middot; <a href="{{ $postCenterUrl }}" class="g-center-link" title="Training Center: {{ $postCenterName }}">{{ $postCenterName }}</a></span>
													@endif
												</div>
												<div class="g-post-time">
													<i class="far fa-clock"></i> {{ $timeDiff }} &middot; 
													<span class="g-post-badge-inline {{ $badgeClass }}">
														{{ $badgeLabel }}
													</span>
												</div>
											</div>
										</div>
										<div class="g-post-gbp-icon" title="Posted on Google Business Profile">
											<svg viewBox="0 0 24 24" width="20" height="20" xmlns="http://www.w3.org/2000/svg">
												<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
												<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
												<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
												<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
											</svg>
										</div>
									</div>

									<!-- Featured Post Image -->
									@if($imageUrl)
										<div class="g-post-media" onclick="openPostLightbox('{{ $imageUrl }}')">
											<img src="{{ $imageUrl }}" alt="{{ Str::limit($summary, 50) }}" loading="lazy">
											@if($isOffer)
												<div class="g-post-ribbon g-ribbon-offer">
													<i class="fas fa-tag"></i> Special Offer
												</div>
											@elseif($isEvent)
												<div class="g-post-ribbon g-ribbon-event">
													<i class="fas fa-calendar-alt"></i> Event
												</div>
											@endif
										</div>
									@endif

									<!-- Event Banner (if Event) -->
									@if($isEvent && !empty($eventData))
										<div class="g-post-event-banner">
											<div class="g-event-title">{{ $eventData['title'] ?? 'Upcoming Workshop / Event' }}</div>
											@if(!empty($eventData['schedule']))
												@php
													$schedStr = formatGmbEventSchedule($eventData['schedule']);
												@endphp
												@if($schedStr)
													<div class="g-event-time">
														<i class="far fa-calendar-alt"></i> {{ $schedStr }}
													</div>
												@endif
											@endif
										</div>
									@endif

									<!-- Offer Banner (if Offer) -->
									@if($isOffer && !empty($offerData))
										<div class="g-post-offer-banner">
											@if(!empty($offerData['couponCode']))
												<div class="g-offer-coupon">
													<span class="g-coupon-label">Coupon:</span>
													<span class="g-coupon-code">{{ $offerData['couponCode'] }}</span>
												</div>
											@endif
											@if(!empty($offerData['termsConditions']))
												<small class="text-muted" style="font-size: 11px;">*T&amp;C Apply</small>
											@endif
										</div>
									@endif

									<!-- Body Content -->
									<div class="g-post-content">
										<div class="g-post-text">
											@if($isLongText)
												<span class="g-post-text-preview">{{ Str::limit($summary, 180) }}</span>
												<span class="g-post-text-full d-none">{{ $summary }}</span>
												<button type="button" class="g-post-read-more-btn" onclick="togglePostReadMore(this)">More</button>
											@else
												{{ $summary }}
											@endif
										</div>
									</div>

									<!-- Center Bar (Linked) -->
									@if(!empty($postCenterName))
										<div class="g-post-center-bar">
											<i class="fas fa-map-marker-alt"></i>
											<span class="g-center-label">Center:</span>
											<a href="{{ $postCenterUrl }}" class="g-center-title g-center-link" title="View {{ $postCenterName }} Details">
												<strong>{{ $postCenterName }}</strong>
											</a>
										</div>
									@endif

									<!-- Actions / CTA Section -->
									<div class="g-post-actions">
										@if(!empty($ctaUrl))
											<a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer" class="g-post-cta-btn">
												<span>{{ $ctaText }}</span>
												<i class="fas fa-external-link-alt"></i>
											</a>
										@elseif(!empty($p->search_url))
											<a href="{{ $p->search_url }}" target="_blank" rel="noopener noreferrer" class="g-post-cta-btn g-btn-outline">
												<span>View on Google</span>
												<i class="fas fa-external-link-alt"></i>
											</a>
										@else
											<a href="tel:+919831318675" class="g-post-cta-btn g-btn-outline">
												<i class="fas fa-phone-alt"></i> Call Now
											</a>
										@endif

										<div class="g-post-secondary-actions">
											@if(!empty($p->search_url))
												<a href="{{ $p->search_url }}" target="_blank" rel="noopener noreferrer" class="g-post-icon-btn" title="View on Google Search">
													<i class="fab fa-google"></i>
												</a>
											@endif
											<button type="button" class="g-post-icon-btn" title="Share Post" onclick="shareGmbPost('{{ $shareUrl }}', '{{ addslashes(Str::limit($summary, 60)) }}')">
												<i class="fas fa-share-alt"></i>
											</button>
										</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Image Lightbox Modal -->
	<div id="gPostLightbox" class="g-lightbox-modal" onclick="closePostLightbox(event)">
		<span class="g-lightbox-close" onclick="closePostLightbox(event)">&times;</span>
		<img id="gPostLightboxImg" class="g-lightbox-content" src="" alt="Google Post Image">
	</div>

	<!-- Share Toast Notification -->
	<div id="gShareToast" class="g-copy-toast">
		<i class="fas fa-check-circle text-success"></i>
		<span>Post link copied to clipboard!</span>
	</div>
	@endif
	@include('common.faq')
	
	<section class="find-course-location-section py-0"> 
        <div class="container"> 
            <div class="row"> 
                <div class="col-lg-12"> 
                    <div class="find-course-location-heading"> 
                        <h2>{{$contentMain->courses_city_title}}</h2>
                    </div> 
                </div>
                <div class="col-lg-12"> 
                  {!! $contentMain->courses_city !!}
                </div> 
            </div> 
        </div> 
    </section>

@endsection
@section('script')
<script>
	$(document).ready(function() {
		if ($('.google-review-carousel').length > 0) {
			$('.google-review-carousel').owlCarousel({
				loop: true,
				margin: 20,
				responsiveClass: true,
				nav: true,
				dots: true,
				autoplay: true,
				autoplayTimeout: 4500,
				autoplayHoverPause: true,
				navText: [
					"<i class='fas fa-chevron-left'></i>",
					"<i class='fas fa-chevron-right'></i>"
				],
				responsive: {
					0: { items: 1 },
					768: { items: 2 },
					1024: { items: 3 }
				}
			});
		}

		if ($('.google-post-carousel').length > 0) {
			$('.google-post-carousel').owlCarousel({
				loop: true,
				margin: 20,
				responsiveClass: true,
				nav: true,
				dots: true,
				autoplay: true,
				autoplayTimeout: 5500,
				autoplayHoverPause: true,
				navText: [
					"<i class='fas fa-chevron-left'></i>",
					"<i class='fas fa-chevron-right'></i>"
				],
				responsive: {
					0: { items: 1 },
					768: { items: 2 },
					1024: { items: 3 }
				}
			});
		}
	});

	function toggleReadMore(btn) {
		var wrapper = $(btn).closest('.g-review-body');
		var preview = wrapper.find('.g-text-preview');
		var full = wrapper.find('.g-text-full');
		if (full.hasClass('d-none')) {
			full.removeClass('d-none');
			preview.addClass('d-none');
			$(btn).text('Less');
		} else {
			full.addClass('d-none');
			preview.removeClass('d-none');
			$(btn).text('More');
		}
	}

	function togglePostReadMore(btn) {
		var textWrapper = $(btn).closest('.g-post-text');
		var preview = textWrapper.find('.g-post-text-preview');
		var full = textWrapper.find('.g-post-text-full');
		if (full.hasClass('d-none')) {
			full.removeClass('d-none');
			preview.addClass('d-none');
			$(btn).text('Less');
		} else {
			full.addClass('d-none');
			preview.removeClass('d-none');
			$(btn).text('More');
		}
	}

	function openPostLightbox(imgSrc) {
		var modal = document.getElementById('gPostLightbox');
		var img = document.getElementById('gPostLightboxImg');
		if (modal && img) {
			img.src = imgSrc;
			modal.classList.add('active');
			document.body.style.overflow = 'hidden';
		}
	}

	function closePostLightbox(e) {
		if (e.target.id === 'gPostLightbox' || $(e.target).hasClass('g-lightbox-close')) {
			var modal = document.getElementById('gPostLightbox');
			if (modal) {
				modal.classList.remove('active');
				document.body.style.overflow = '';
			}
		}
	}

	function shareGmbPost(url, title) {
		if (navigator.share) {
			navigator.share({
				title: 'ICA Edu Skills - Google Business Update',
				text: title,
				url: url
			}).catch(function() { copyPostToClipboard(url); });
		} else {
			copyPostToClipboard(url);
		}
	}

	function copyPostToClipboard(text) {
		navigator.clipboard.writeText(text).then(function() {
			var toast = document.getElementById('gShareToast');
			if (toast) {
				toast.style.display = 'flex';
				setTimeout(function() {
					toast.style.display = 'none';
				}, 3000);
			}
		});
	}
</script>
@endsection