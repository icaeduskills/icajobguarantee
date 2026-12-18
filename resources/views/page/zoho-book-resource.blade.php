@extends('layouts.main')
    @section('content')
	<!-- Start of breadcrumb section
		============================================= -->
	<section id="breadcrumb" class="inner-banner relative-position backgroud-style"  style="background-image: url({{ (isset($contentMain->banner_image))?getSizedImage('',$contentMain->banner_image):url('assets/img/banner/brt-1.jpg') }});">
		<div class="container">
			<div class="row">
				<div class="col-md-9">

					<div class="inner-banner-breadcrumb" >
						<!--<span class="breadcrumbElement"> 
							<a href="{{url('/')}}" > Home </a> 
						</span>
						<span class="breadcrumbElement"> 
							 <i class="fas fa-chevron-right"> </i>
						</span> 
						<span class="breadcrumbElement"> 
							{{(isset($contentMain))?$contentMain->name:"Default Page" }}
						 </span>
					    -->
					    <span class="breadcrumbElement"> 
							<a href="{{url('/')}}" > Home </a> 
						</span>
						<span class="breadcrumbElement"> 
							 <i class="fas fa-chevron-right"> </i>
						</span> 
						<span class="breadcrumbElement"> 
							<a href="https://www.icajobguarantee.com/resources">Education</a>
						 </span>
						<span class="breadcrumbElement"> 
							 <i class="fas fa-chevron-right"> </i>
						</span> 
						<span class="breadcrumbElement"> 
							ZOHO Books Resources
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
	

	<div class="section-resource">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 my-4 border-right">
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/zoho-books-accounting-software" target="_blank">Zoho Books Accounting Software: Key to Financial Success</a>
						<p class="mt-2">Organize your business finances effectively with Zoho Books Accounting Software. Learn about its features, plans, and benefits to get the most out of it.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/zoho-accounting" target="_blank">How To Use Zoho Accounting Software: Process, Application, And Usage</a>
						<p class="mt-2">Application of the Zoho Accounting Software is essential to keep a proper track of accounting records in meeting your needs. Feel free to share your views.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/zoho-books-features" target="_blank">Zoho Books Features: Transforming Financial Management</a>
						<p class="mt-2">Streamline your finances with Zoho Books features such as automated invoicing, expense tracking, and more. Learn how to use it for maximum benefits</p>
					</div>
					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" style="margin: auto;">
						<a target="_blank" href="https://www.icajobguarantee.com/blog/zoho-books" target="_blank"> Explore More <i class="fas fa-caret-right"></i></a>
					</div>
					
				</div>
				<div class="col-lg-4 my-4">
					<h2 class="mb-4">Educational Series</h2>
					<div class="right-bar mb-3">
						<a href="https://www.icajobguarantee.com/blog/tag/interview-questions-and-answers" target="_blank">Interview Questions & Answers</a>
					</div>
					<div class="right-bar mb-3">
						<a href="https://www.icajobguarantee.com/blog/tag/career-path-guides" target="_blank">Career Path Guides</a>
					</div>
					<div class="right-bar mb-3">
						<a href="https://www.icajobguarantee.com/blog/tag/problem-solution-content" target="_blank">Problem–Solution Content</a>
					</div>
					<!-- <div class="right-bar mb-3">
						<a href="#">Subject Terminology</a>
					</div> -->
					<div class="right-bar mb-3">
						<a href="https://www.icajobguarantee.com/blog/tag/skill-knowledge-benefits" target="_blank">Skill/Knowledge Benefits</a>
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