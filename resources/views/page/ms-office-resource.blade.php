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
							Ms Office Resources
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
						<a href="https://www.icajobguarantee.com/blog/top-25-shortcut-keys-for-excel" target="_blank">Top 25+ Shortcut Keys For Excel: Work Like A Pro</a>
						<p class="mt-2">Discover the top 25 shortcut keys for Excel to enhance your productivity. Master these keyboard shortcuts and work like a pro in accounting today!</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/benefits-of-microsoft-office-specialist-certification-courses" target="_blank">All-Purpose Benefits Of Microsoft Office Specialist Certification Courses</a>
						<p class="mt-2">Experience is necessary but one needs knowledge and skills that employers are companies looking for. Microsoft Office Specialist Certification Courses are industry courses that help you perform roles and skills necessary for corporates. That’s what makes Microsoft Certification so valuable.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/learn-from-the-best-advanced-excel-courses-online" target="_blank">Learn From The Best Advanced Excel Courses Online</a>
						<p class="mt-2">Empower your skill by scaling up the best Advanced Excel Course Online, and join an online training program to compete in the dynamic industry.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/excel-lookup-and-reference-functions" target="_blank">Excel Lookup And Reference Functions: A Step By Step Guide</a>
						<p class="mt-2">Excel lookup and reference functions can help you to get the work done within a shorter version of time. If you know the process of using it perfectly.</p>
					</div>
					<div class="resource-box mb-4">
						<a href="https://www.icajobguarantee.com/blog/mail-merge-in-word" target="_blank">How To Use Mail Merge In Word</a>
						<p class="mt-2">Mail Merge in Word can help you in streamlining your work to solve complex problems. It can reduce your manual work. So, use it properly from your end.</p>
					</div>

					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font" style="margin: auto;">
						<a target="_blank" href="https://www.icajobguarantee.com/blog/ms-office" target="_blank"> Explore More <i class="fas fa-caret-right"></i></a>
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