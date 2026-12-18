@extends('layouts.main')
@section('content')

	<section id="breadcrumb" class="inner-banner relative-position backgroud-style"
		style="background-image: url({{ (isset($contentMain->banner_image)) ? getSizedImage('', $contentMain->banner_image) : url('assets/img/banner/brt-1.jpg') }});">
		<div class="container">
			<div class="row">
				<div class="col-md-9">
					<div class="inner-banner-breadcrumb">
						<span class="breadcrumbElement">
							<a href="{{url('/')}}"> Home </a>
						</span>
						<span class="breadcrumbElement">
							<i class="fas fa-chevron-right"> </i>
						</span>
						<span class="breadcrumbElement">
							{{(isset($contentMain)) ? $contentMain->name : "Default Page" }}
						</span>
					</div>
					<div class="inner-banner-content">
						<div class="inner-banner-title">
							<h1>{{(isset($contentMain)) ? $contentMain->name : "Default Page" }}</h1>
						</div>
						<!-- <div class="inner-banner-description">
								{!! (isset($contentMain))?$contentMain->description:"Default Description" !!}
							</div> -->
					</div>
				</div>
				<div class="col-md-3">
				</div>
			</div>
		</div>
	</section>

	<!--  Body Content -->
	<section class="section-welcome-gift-about">
		<div class="container">
			<div class="row justify-content-center mt60">
				<div class="col-md-12 text-center">
					<div class="section-title relative-position mb20 headline ">
						<span class="success-icon"> <i class="fas fa-gift"></i> </span>
						<h2 class="mb-5">Complete these <span>4 steps within 30 days of Admission</span> and the <span> Gift
							</span> is on your Way... </h2>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="section-welcome-gift">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-lg-6">
					<div class="media welcome-gift-box mb-3">
						<div class="number-box">
							<h3>1</h3>
						</div>
						<div class="media-body ml-3">
							<h5 class="mb-2">Follow ICA Social Profiles</h5>
							<p class="mb-2">Follow our official pages</p>
							<ul>
								<li><a href="https://www.facebook.com/ICAJobguarantee" target="_blank"><i
											class="fab fa-facebook-f mr-3"></i>Facebook</a></li>
								<li><a href="https://www.instagram.com/icaeduskills/" target="_blank"><i
											class="fab fa-instagram mr-3"></i>Instagram</a></li>
							</ul>

						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="media welcome-gift-box mb-3">
						<div class="number-box">
							<h3>2</h3>
						</div>
						<div class="media-body ml-3">
							<h5>Click a photo</h5>
							<p>Take a photo inside your ICA centre <br> OR outside with the ICA signage clearly visible </p>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="media welcome-gift-box mb-3">
						<div class="number-box">
							<h3>3</h3>
						</div>
						<div class="media-body ml-3">
							<h5>Write a Short Caption</h5>
							<p>Just mention that you’ve taken admission at ICA and are starting your journey</p>
						</div>
					</div>
				</div>
				<div class="col-lg-6">
					<div class="media welcome-gift-box mb-3">
						<div class="number-box">
							<h3>4</h3>
						</div>
						<div class="media-body ml-3">
							<h5 class="mb-2">Post the Photo & Tag ICA</h5>
							<p class="mb-2">Share it on your Facebook and Instagram and tag us</p>
							<ul>
								<li><a href="https://www.facebook.com/ICAJobguarantee" target="_blank"><i
											class="fab fa-facebook-f mr-3"></i>Facebook</a></li>
								<li><a href="https://www.instagram.com/icaeduskills/" target="_blank"><i
											class="fab fa-instagram mr-3"></i>Instagram</a></li>
							</ul>

						</div>
					</div>
				</div>


				<div class="col-lg-12 text-center mt-4">
					<h4 class="gift-Welcome-text">Once verified, your Welcome Gift is CONFIRMED!<i class="fas fa-gift"></i>
					</h4>
				</div>
			</div>
		</div>
	</section>

	<section class="section-social-bar">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 text-center">
					<h2 class="mb-5">They got their Welcome Gifts. <br>Yours is just one Post away 😉</h2>
				</div>
			</div>
			<div class="owl-carousel social-slider">

				<div class="item">
					<img src="{{ url('assets/images/1st-slide-img.webp') }}" alt="Social Image 1" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/1st-slide-in-img.webp') }}" alt="Social Image 3" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/2st-slide-img.webp') }}" alt="Social Image 2" class="img-fluid">
				</div>

				<!-- <div class="item">
						<img src="{{ url('assets/images/2st-slide-in-img.webp') }}" alt="Social Image 4" class="img-fluid">
					</div> -->

				<div class="item">
					<img src="{{ url('assets/images/3rd-slide-img.webp') }}" alt="Social Image 2" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/3st-slide-in-img.webp') }}" alt="Social Image 3" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/4th-slide-img.webp') }}" alt="Social Image 4" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/4st-slide-in-img.webp') }}" alt="Social Image 2" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/5th-slide-img.webp') }}" alt="Social Image 3" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/5st-slide-in-img.webp') }}" alt="Social Image 4" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/6th-slide-img.webp') }}" alt="Social Image 3" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/6st-slide-in-img.webp') }}" alt="Social Image 4" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/7th-slide-img.webp') }}" alt="Social Image 3" class="img-fluid">
				</div>

				<div class="item">
					<img src="{{ url('assets/images/7st-slide-in-img.webp') }}" alt="Social Image 4" class="img-fluid">
				</div>

			</div>
		</div>
	</section>

	<div class="section" style="background-image: url('{{ url('assets/images/get-the-gift.webp') }}');">
		<div class="container">
			<div class="row justify-content-end">
				<div class="col-lg-6">
					<div class="get-gift">
						<h2>Where will you get the gift?</h2>
						<ul class="mb-2">
							<li>You can collect the Welcome Gift from the ICA Centre</li>
							<li>Once your post is verified, the centre team will inform you when your gift is ready</li>
						</ul>
						<p class="text-white mt-4">Great careers deserve a warm and memorable welcome</p>
					</div>
				</div>
			</div>
		</div>
	</div>

@endsection
@section('script')
@endsection