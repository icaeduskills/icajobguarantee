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
							SAP Resources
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
						<a href="https://www.icajobguarantee.com/blog/accounts-payable-process-in-sap" target="_blank">Accounts Payable Process in SAP: Step by Step Guide</a>
						<p class="mt-2">In this blog post, we will talk about the Accounts Payable Process in SAP and how it can assist you in transforming your business’s financial operations.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/general-ledger-accounting-in-sap" target="_blank">General Ledger Accounting In SAP: A Complete Overview</a>
						<p class="mt-2">General ledger accounting in SAP can offer you the scope to develop your record-keeping in perfect order. Go through the facts to make things work in your way.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/accounts-receivable-process-in-sap" target="_blank">Accounts Receivable Process In SAP:A Step-by-Step Process</a>
						<p class="mt-2">The Accounts receivable process in SAP can make the process of accounts generation easier and more effective. Share your views in this regard.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/sap-fico-transaction-codes" target="_blank">SAP FICO Transaction Codes: List Of T -Codes To Remember</a>
						<p class="mt-2">SAP FICO Transaction codes can help you to keep the process of transaction smooth and effective. This article can solve your issues regarding it.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/sap-fico-enterprise-structure" target="_blank">SAP FICO Enterprise Structure: A Comprehensive Guide</a>
						<p class="mt-2">The SAP FICO Enterprise structure will help you to meet your goals with complete ease. Share your views in this regard. Ensure you know the process perfectly.</p>
					</div>
					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" style="margin: auto;">
						<a target="_blank" href="https://www.icajobguarantee.com/blog/sap" target="_blank"> Explore More <i class="fas fa-caret-right"></i></a>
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