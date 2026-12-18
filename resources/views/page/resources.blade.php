@extends('layouts.main')
    @section('content')
	<!-- Start of breadcrumb section
		============================================= -->
	<section id="breadcrumb" class="inner-banner relative-position backgroud-style" style="background-image: url({{ url('assets/images/resource.webp') }});">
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
					<h2 class="mb-4">Popular Topics</h2>
					<div class="row mb-4">
						<div class="col-lg-6 col-md-6">
							<ul class="top-link">
								<li>
									<a href="https://www.icajobguarantee.com/blog/journal-entries-questions-and-answers" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Interview Questions on Journal Entries</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/trial-balance-questions" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Interview Questions on Trial Balance</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/groups-in-tally-prime" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Groups In Tally Prime</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/accounting-concepts-and-conventions" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Master Key Accounting Concepts</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/groups-in-tally-prime" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Groups in TallyPrime</h5>
											</div>
										</div>
									</a>
								</li>								
							</ul>
						</div>
						<div class="col-lg-6 col-md-6">
							<ul class="top-link">
								<li>
									<a href="https://www.icajobguarantee.com/blog/gst-interview-questions" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Top 50 GST Interview Questions</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/cash-book-in-accounting" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Cash Book In Accounting</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/rectification-of-errors-in-accounting" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Rectification of Errors in Accounting</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/rectification-of-errors-in-accounting" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Final Accounts Questions and Answers</h5>
											</div>
										</div>
									</a>
								</li>
								<li>
									<a href="https://www.icajobguarantee.com/blog/depreciation-questions" target="_blank">
										<div class="media">
											<img src="{{ url('assets/images/link.svg') }}" class="align-self-center mr-3" alt="..." class="img-fluid">
											<div class="media-body">
												<h5 class="mt-0">Questions and Answers on Depreciation</h5>
											</div>
										</div>
									</a>
								</li>								
							</ul>
						</div>
					</div>

					<h2>Explore Topics</h2>

					<div class="row">
						<div class="col-lg-4 col-md-6 col-6 my-4">
							<a href="https://www.icajobguarantee.com/accounting-resources" target="_blank"	 class="recommended-bar">
								<img src="{{ url('assets/images/accounts.webp') }}" alt="" class="img-fluid mb-2">
								<p>Accounts</p>
							</a>
						</div>
						<div class="col-lg-4 col-md-6 col-6 my-4">
							<a href="https://www.icajobguarantee.com/tally-resources" target="_blank" class="recommended-bar">
								<img src="{{ url('assets/images/tally.webp') }}" alt="" class="img-fluid mb-2">
								<p>Tally</p>
							</a>
						</div>
						<div class="col-lg-4 col-md-6 col-6 my-4">
							<a href="https://www.icajobguarantee.com/gst-resources" target="_blank" class="recommended-bar">
								<img src="{{ url('assets/images/gst.webp') }}" alt="" class="img-fluid mb-2">
								<p>GST</p>
							</a>
						</div>
						<div class="col-lg-4 col-md-6 col-6 my-4">
							<a href="https://www.icajobguarantee.com/sap-resources" target="_blank" class="recommended-bar">
								<img src="{{ url('assets/images/sap.webp') }}" alt="" class="img-fluid mb-2">
								<p>SAP FICO</p>
							</a>
						</div>
						<div class="col-lg-4 col-md-6 col-6 my-4">
							<a href="https://www.icajobguarantee.com/zohobook-resources" target="_blank" class="recommended-bar">
								<img src="{{ url('assets/images/zoho.webp') }}" alt="" class="img-fluid mb-2">
								<p>Zoho Books</p>
							</a>
						</div>
						<div class="col-lg-4 col-md-6 col-6 my-4">
							<a href="https://www.icajobguarantee.com/msoffice-resources" target="_blank" class="recommended-bar">
								<img src="{{ url('assets/images/ms-office.webp') }}" alt="" class="img-fluid mb-2">
								<p>MS Office</p>
							</a>
						</div>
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