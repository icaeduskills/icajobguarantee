@extends('layouts.main')
    @section('content')
	<style>
		.faq-tab-content {
			display: none;
		}
	</style>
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
		@php
			$faqData = getFaqsModule('Course','5',1);
		@endphp
		@if($faqData)
		<section id="faq" class="faq-section">
			<div class="container">
				<div class="section-title mb45 headline text-center">
					<span class="subtitle text-uppercase">GENIUS COURSE FAQ</span>
					<h2>Frequently<span> Ask & Questions</span></h2>
				</div>
				

				<div class="faq-tab mb45">
					<div class="faq-tab-ques  ul-li">
						<div class="tab-button text-center mb45">
							<ul class="product-tab">
								@foreach($faqData as $id => $value)
									<li rel="tab{{ $id }}"> {{ explode('-',$value['name'])[1] }} </li>
								@endforeach
							</ul>
						</div>					
						<div class="tab-container">
						@foreach($faqData as $id => $faqs)
							<div id="tab{{ $id }}" class="tab-content-1 pt35 faq-tab-content">
								<div id="accordion" class="panel-group">
									@foreach($faqs['value'] as $key => $faq)
									<div class="panel">
										<div class="panel-title" id="heading_{{ $id }}-{{$key+1}}">
											<h3 class="mb-0">
												<button class="btn btn-link" data-toggle="collapse" data-target="#collapse_{{ $id }}-{{$key+1}}" aria-controls="collapse_{{ $id }}-{{$key+1}}">
													{{ $faq->question }}
												</button>
											</h3>
										</div>
										<div id="collapse_{{ $id }}-{{$key+1}}" class="collapse" aria-labelledby="heading_{{ $id }}-{{$key+1}}" data-parent="#accordion">
											<div class="panel-body">
												{!! $faq->answer !!}
											</div>
										</div>
									</div>
									@endforeach
								</div>
							</div>
						@endforeach
						</div>
					</div>
				</div>

				<div class="about-btn text-center">
					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font">
						<a href="#">Make Question <i class="fas fa-caret-right"></i></a>
					</div>
					<div class="genius-btn gradient-bg text-center text-uppercase ul-li-block bold-font">
						<a href="#">contact us <i class="fas fa-caret-right"></i></a>
					</div>
				</div>
			</div>
		</section>
		@endif
    @endsection
@section('script')
<!-- ============================================================== -->
<!-- CHARTS -->
@endsection