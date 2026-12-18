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
							<a href="https://www.icajobguarantee.com/resources">Education</a>
						 </span>
						<span class="breadcrumbElement"> 
							 <i class="fas fa-chevron-right"> </i>
						</span> 
						<span class="breadcrumbElement"> 
							Tally Resources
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
						<a href="https://www.icajobguarantee.com/blog/groups-in-tally-prime" target="_blank">Groups In Tally Prime – Essential Concepts To Learn</a>
						<p class="mt-2">Groups in Tally Prime if you do not know accurately then handling this software can become complex for you. Try to figure out the best solution.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/how-to-delete-company-in-tally-prime" target="_blank">How To Delete Company In TallyPrime: Step By Step Details</a>
						<p class="mt-2">How To Delete company in Tally Prime will no longer be an issue for you once you read this entire article.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/purchase-entry-in-tally-prime" target="_blank">How To Handle Purchase Entry In Tally Prime</a>
						<p class="mt-2">Purchase Entry in Tally Prime forms an essential part of record keeping to meet your goals with complete ease. Feel free to share your views.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/tally-course-preparing-balance-sheet-in-tally" target="_blank">Preparing Balance Sheet in Tally</a>
						<p class="mt-2">Preparing a balance sheet in Tally is an important skill to learn in any Tally course. We have illustrated how to do that here.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/chart-of-accounts-in-tally-prime" target="_blank">Chart Of Accounts In Tally Prime: A Definitive Guide For Beginners</a>
						<p class="mt-2">A chart of accounts in Tally Prime will offer you a comprehensive guide for students while meeting your goals. Feel free to share your views.</p>
					</div>
					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" style="margin: auto;">
						<a target="_blank" href="https://www.icajobguarantee.com/blog/tally" target="_blank"> Explore More <i class="fas fa-caret-right"></i></a>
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