@extends('layouts.main')
    @section('content')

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

	<div class="section py-5">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<img src="{{ url('assets/images/submit-complaint.webp') }}" alt="" class="img-fluid">
				</div>
				<div class="col-lg-6">
					<div class="my-4">
						<h1 class="text-black mb-4">Submit a Complaint</h1>
						<p>At ICA Edu Skill, your success and satisfaction are our top priorities. We are committed to providing high-quality training, placement assistance, and student support. If you have faced any issues related to our courses, services, or support, we encourage you to let us know.</p>
						
						<p>Your feedback helps us improve our services and ensures that every student receives the best experience possible. All complaints are handled with confidentiality and reviewed by our dedicated support team.</p>
						
						<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" bis_skin_checked="1">
							<a href="https://forms.gle/ex9bgU1Qikek2GWA6" target="_blank" bis_skin_checked="1">Submit a Complaint <i class="fas fa-caret-right"></i></a>
						</div>
					</div>
				</div>				
			</div>
		</div>
	</div>

	<div class="section-complaint">
		<div class="container">
			<div class="row justify-content-center mb-5">
				<div class="col-lg-7 text-center">
					<h2>Our Commitment to You</h2>
					<p class="heading-content">At ICA Edu Skill, we truly value every student’s voice. With over {{ $foundationAge }} years of trusted experience in shaping careers, we’ve built our foundation on listening, learning, and improving. Your feedback isn’t just heard — it drives real action. We believe in transparency, accountability, and continuous improvement. When you submit a complaint, here’s what you can expect from us</p>
				</div>
			</div>
			<div class="row">
				<div class="col-lg-4">
					<div class="service-box">
						<div class="icon">
						<img src="https://cdn-icons-png.flaticon.com/512/597/597177.png" alt="Call Icon">
						</div>
						<h3>Respectful and Confidential Handling</h3>
						<p>Your concern is important to us. Every complaint is treated with respect, dignity, and strict confidentiality. We ensure your personal information remains secure and is shared only with the team responsible for resolving your issue.</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="service-box">
						<div class="icon">
							<img src="https://cdn-icons-png.flaticon.com/512/1828/1828640.png" alt="Acknowledgment Icon">
						</div>
						<h3>Prompt Acknowledgment and Action</h3>
						<p>Once your complaint is submitted, you’ll receive an acknowledgment within 24–48 working hours. Our support team will review the details carefully and assign it to the relevant department for quick action.</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="service-box">
						<div class="icon">
							<img src="https://cdn-icons-png.flaticon.com/512/2965/2965358.png" alt="Resolution Icon">
						</div>
						<h3>Fair and Transparent Resolution</h3>
						<p>We believe in resolving every concern fairly, without bias or delay. Our investigation process is structured, and every step is documented to ensure accountability.</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="service-box">
						<div class="icon">
							<img src="https://cdn-icons-png.flaticon.com/512/1827/1827349.png" alt="Update Icon">
						</div>
						<h3>Regular Updates and Communication</h3>
						<p>We won’t leave you in the dark. You’ll receive timely updates on the status and progress of your complaint, so you know exactly what’s happening at each stage.</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="service-box">
						<div class="icon">
							<img src="https://cdn-icons-png.flaticon.com/512/992/992651.png" alt="Timeline Icon">
						</div>
						<h3>Resolution Within a Defined Timeline</h3>
						<p>Our goal is to resolve most complaints within 7–10 working days. If the issue requires more time, we will inform you in advance with clear reasons and next steps.</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="service-box">
						<div class="icon">
							<img src="https://cdn-icons-png.flaticon.com/512/992/992700.png" alt="Feedback Icon">
						</div>
						<h3>Continuous Improvement Through Feedback</h3>
						<p>Every complaint helps us identify gaps and make our systems stronger. Your feedback enables us to improve training, support services, and student experience across all ICA branches.</p>
					</div>
				</div>
			</div>
		</div>
	</div>


	<div class="section py-5">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-6">
					<img src="{{ url('/assets/images/indian-customer.webp') }}" alt="" class="img-fluid">
				</div>
				<div class="col-lg-6">
					<div class="my-4">
						<h1 class="text-black mb-4">Help Center</h1>
						<p>Visit our Help Center to quickly find clear answers, practical solutions, and step-by-step guidance — all in one place. Whether you’re a student, parent, or partner, our Help Center is designed to make your experience smooth and effortless.</p>
						<p>If you can’t find exactly what you need, don’t worry - our dedicated support team is just a message away and ready to assist you personally.</p>
						<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" bis_skin_checked="1">
							<a href="https://www.icajobguarantee.com/help-center" target="_blank" bis_skin_checked="1">Browse Help Center <i class="fas fa-caret-right"></i></a>
						</div>
					</div>
				</div>					
			</div>
		</div>
	</div>
@endsection
@section('script')
@endsection