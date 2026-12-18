@extends('layouts.main')
@section('content')

	<section id="breadcrumb" class="inner-banner relative-position backgroud-style"
		style="background-image: url({{ (isset($contentMain->banner_image)) ? getSizedImage('', $contentMain->banner_image) : url('assets/img/banner/brt-1.jpg') }});">
		<div class="container">
			<div class="row">
				<div class="col-md-9">
					<ol class="inner-banner-breadcrumb">
						<li class="breadcrumbElement">
							<a href="{{ route('website') }}">Home</a>
							<span>
								<i class="fas fa-chevron-right"> </i>
							</span>
						</li>
						<li class="breadcrumbElement">
							{{(isset($contentMain)) ? $contentMain->name : "Default Page" }}
						</li>
					</ol>
					<div class="inner-banner-content">
						<div class="inner-banner-title">
							<h1>{{(isset($contentMain)) ? $contentMain->name : "Default Page" }}</h1>
						</div>
						<div class="inner-banner-description">
							{!! (isset($contentMain)) ? $contentMain->description : "Default Description" !!}
						</div>
					</div>
				</div>
				<div class="col-md-3">
				</div>
			</div>
		</div>
	</section>
	<div class="center-new-img-bar">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-12">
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

								<select class="location-select gotoCourseCategory" id="center-find-state" name="state">
									<option value="">All States</option>
									@if(getStates())
										@foreach (getStates() as $value)
											<option value="{{ URL::to('/state') }}/{{ $value->slug }}" {{ (isset($state->slug) && ($value->slug == $state->slug)) ? "selected" : "" }}>
												{{ $value->name }}
											</option>
										@endforeach
									@endif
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
								<select class="gotoCourseCategory location-select" id="center-find-city" name="city">
									<option value="9" selected="">All Cities</option>
								</select>
							</div>
						</div>

						<!-- Find Nearby -->
						<a href="/centers/" class="location-nearby-btn">
							Find Nearby
						</a>

					</div>
				</div>						
				@if(getCenters() && count(getCenters()) > 0)
					@foreach(getCenters() as $value)
					<div class="col-lg-4 col-md-6 col-12 mb-3">
						<article class="center-card">
							<!-- Image Banner -->
							<div class="center-banner">
								<div class="center-banner-image" style="background-image: url('{{ url('assets/images/dalhousie-centre.webp') }}');"></div>
								<img src="{{ url('assets/images/blue-safe.png') }}" alt="" class="center-blue-shape">
								<div class="center-banner-content">
									<h3 class="center-brand">ICA</h3>
									<h4 class="center-location-title">{{ $value->name }}</h4>
									<div class="center-title-line"></div>
									<div class="center-location-list">
										<div class="center-location-item">
											<span>{{ (getCityById($value->city_id) !== null) ? getCityById($value->city_id)->name : '' }}</span>
										</div>
										<div class="center-location-item">
											<span>{{ getStateById($value->state_id)->name }}</span>
										</div>
									</div>
								</div>
							</div>

							<!-- Card Details -->
							<div class="center-card-body">
								<h5 class="center-card-heading"><a href="{{ route('view-centers',$value->slug) }}" >ICA {{ $value->name }}</a></h5>
								<p class="center-card-description"><i
												class="fas fa-map-marker"></i> {{ $value->address }}</p>
								<div class="course-meta mb10">
									
								</div>
								<div class="center-card-footer text-center">
									<div class="course-type-list">														
										<a class="btn-filled"  href="javascript:void(0)" onclick="lead_capture_form_btn('',{{ $value->id }})"><i class="fas fa-download"></i> Brochure</a>
									</div>
									<div class="course-type-list">														
										<a class="btn-outline" href="{{ route('view-centers',$value->slug) }}" >Know More <i class="fas fa-caret-right"></i></a>
									</div>
								</div>
							</div>
						</article>
					</div>
					@endforeach
				@else
					@include('centers.no-center-found')
				@endif
			</div>
		</div>
	</div>

	<section id="courses" class="best-course-section">
		<div class="container">
			<div class="section-title mb10 headline text-center">
				<span class="subtitle text-uppercase">SEARCH OUR COURSES</span>
				<h3>Check<span> Another Domain.</span></h3>
			</div>

			<div class="best-course-area mb10">
				<div class="row">
					@foreach (getCourseTypes() as $value)
						<div class="col-md-3">
							<div class="best-course-pic-text relative-position">
								<div class="best-course-pic relative-position">
									<img src="{{ (isset($value->featured_image)) ? getSizedImage('', $value->featured_image) : url('/assets/img/course/bc-1.jpg') }}"
										alt="">
									<div class="course-rate ul-li">
										<ul>
											<li><i class="fas fa-star"></i></li>
											<li><i class="fas fa-star"></i></li>
											<li><i class="fas fa-star"></i></li>
											<li><i class="fas fa-star"></i></li>
											<li><i class="fas fa-star"></i></li>
										</ul>
									</div>

									<div class="course-details-btn">
										<a target="_blank" href="{{ URL::to('/category') }}/{{ $value->slug }}">Know More <i
												class="fas fa-arrow-right"></i></a>
									</div>
									<div class="blakish-overlay"></div>
								</div>

								<div class="best-course-text">
									<div class="course-title mb10 headline relative-position">
										<h3><a href="{{ URL::to('/category') }}/{{ $value->slug }}">{{ $value->name }}</a></h3>
									</div>

									<div class="course-short-description mb10">
										{!! substr($value->excerpt, 0, 100) !!}...
									</div>
								</div>

								<div class="more-btn text-center">
									<div class="course-type-list">
										<a class="btn-filled" href="javascript:void(0)"
											onclick="lead_capture_form_btn({{ $value->id }},'')"><i class="fas fa-download"></i>
											Brochure</a>
									</div>

									<div class="course-type-list">
										<a class="btn-outline" href="{{ URL::to('/category') }}/{{ $value->slug }}">View More <i
												class="fas fa-caret-right"></i></a>
									</div>
								</div>
							</div>
						</div>
					@endforeach
				</div>
			</div>
		</div>
	</section>

@endsection
@section('script')
	<!-- ============================================================== -->
	<!-- CHARTS -->
@endsection