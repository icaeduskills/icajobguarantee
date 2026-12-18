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
	

	<div class="section-resource">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 my-4 border-right">
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/cash-book-in-accounting" target="_blank">Cash Book In Accounting: Definition, Features, Format, Process, Faqs</a>
						<p class="mt-2">Learn in detail about Cash Book in Accounting with more focus on features, formats. process along with faqsproblems and solutions</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/rectification-of-errors-in-accounting" target="_blank">Rectification Of Errors In Accounting: Key Types & Methods</a>
						<p class="mt-2">Rectification of errors in accounting can reduce the chances of errors to a greater extent. It can boost the chances of accurate record keeping of accounts.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/companies-final-account" target="_blank">Companies Final Account: Meaning, Example, Format, And Adjustments</a>
						<p class="mt-2">Companies final account can reflect the financial status of your organization. So, ensure that you keep the records in proper parity.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/accounting-concepts-and-conventions" target="_blank">Master Key Accounting Concepts and Conventions: Essential Guide for Financial Clarity</a>
						<p class="mt-2">Learn the use of the accounting concepts and conventions to offer a common foundation for preparing dependable, uniform and similar financial statements.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/brs-in-accounting" target="_blank">BRS in Accounting – Purpose, Benefits, Format and Method of Preparation</a>
						<p class="mt-2">BRS in accounting will help you maintain the financial records with complete accuracy. It can also help you make financial decisions in the future.</p>
					</div>
					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" style="margin: auto;">
						<a target="_blank" href="{{ url('franchise-opportunity')}}"> Become Our Partner <i class="fas fa-caret-right"></i></a>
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