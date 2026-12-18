@extends('administrator.layouts.admin')

@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-create-location') }}">
				@csrf
				<div class="card-body">
					<h4 class="card-title"> Add Location </h4>
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>

						</div>

					@endif
					@if(session()->has('message'))
						<div class="alert alert-success">
							{{ session()->get('message') }}
						</div>
					@endif
					<div class="row">
						<div class="col-md-7">
							<div class="form-group row mb-2">
								<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="name" id="name"
										placeholder="Enter Name Here">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="excerpt"
									class="col-sm-3 text-right control-label col-form-label">Excerpt</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="excerpt" id="excerpt"
										placeholder="Enter Excerpt Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="overview"
									class="col-sm-3 text-right control-label col-form-label">Overview</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="overview" id="overview"
										placeholder="Enter overview Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="course_demand" class="col-sm-3 text-right control-label col-form-label">Course
									Demand</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="course_demand" id="course_demand"
										placeholder="Enter course demand Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="opportunities"
									class="col-sm-3 text-right control-label col-form-label">Opportunities</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="opportunities" id="opportunities"
										placeholder="Enter opportunities Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="insights"
									class="col-sm-3 text-right control-label col-form-label">Insights</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="insights" id="insights"
										placeholder="Enter insights Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="activities"
									class="col-sm-3 text-right control-label col-form-label">Activities</label>
								<div class="col-sm-9">
									<textarea class="form-control editor" name="activities" id="activities"
										placeholder="Enter activities Here"></textarea>
								</div>
							</div>
						</div>
						<div class="col-md-5">
							<div class="form-group row mb-2">
								<label for="course_id"
									class="col-sm-3 text-right control-label col-form-label">Course</label>
								<div class="col-sm-9">
									<select name="course_id" id="course_id" class="select2 form-control custom-select">
										<option value="">Select Course</option>
										@foreach($courses as $course)
											<option value="{{ $course->id }}">{{ $course->name }}</option>
										@endforeach
										<select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="city_id" class="col-sm-3 text-right control-label col-form-label">City</label>
								<div class="col-sm-9">
									<select name="city_id" id="city_id" class="select2 form-control custom-select">
										<option value="">Select City</option>
										@foreach($cities as $city)
											<option value="{{ $city->id }}">{{ $city->name }}</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="template"
									class="col-sm-3 text-right control-label col-form-label">Template</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="template" id="template"
										placeholder="Template Here" value="default-template">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="enable_otp" class="col-sm-3 text-right control-label col-form-label">Enable
									OTP</label>
								<div class="col-sm-9">
									<select name="enable_otp" id="enable_otp" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Enable Otp</option>
										<option value="1"> Yes</option>
										<option value="0"> No </option>
										<select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="state" class="col-sm-3 text-right control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Status</option>
										<option value="1"> Publish</option>
										<option value="0"> Private </option>
										<select>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="tags" class="col-md-4 text-left control-label col-form-label">Banner
									Image</label>
								<div class="col-sm-8 text-page">
									<a href="#imageBox" class="image-profile open-popup-link">
										<img src="https://dummyimage.com/150x150?text=Add%20Image" alt=""
											style="width:100%">
										<input type="hidden" name="banner_image" id="banner_image" value="">
									</a>

								</div>
							</div>
						</div>

					</div>
					<h4 class="card-title"> FAQ Options </h4>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group row mb-2">
								<label for="title" class="col-sm-2 text-left control-label col-form-label">Select Faq
									Category</label>
								<div class="col-sm-6">
									<div class="multiselect-checkbox">
										@foreach(getAllFaqCategories() as $key => $value)
											<label><input type="checkbox" name="faq[]" value="{{ $value->id }}">
												{{ $value->name }} </label>
										@endforeach
									</div>
								</div>
							</div>
						</div>
					</div>
					<h4 class="card-title"> Search Engine Options </h4>
					<div class="row">
						<div class="col-md-7">
							<div class="form-group row mb-2">
								<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="title" id="title"
										placeholder="Title Here">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
									Description</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="meta_description" id="meta_description"
										placeholder="Enter Meta Description Here"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
									Code</label>
								<div class="col-sm-9">
									<textarea class="form-control" name="schema" id="schema"
										placeholder="Enter Schema Code"></textarea>
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="utm_campaign"
									class="col-sm-3 text-right control-label col-form-label">Campaign</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
										placeholder="Enter Utm Campaign Here">
								</div>
							</div>

							<div class="form-group row mb-2">
								<label for="utm_source"
									class="col-sm-3 text-right control-label col-form-label">Source</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="utm_source" id="utm_source"
										placeholder="Enter Utm Source Here">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
									Content</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="robots" id="robots"
										placeholder="Enter Page Pincode Here">
								</div>
							</div>
							<div class="form-group row mb-2">
								<label for="canonical" class="col-sm-3 text-right control-label col-form-label">Cronical
									Url</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="canonical" id="canonical"
										placeholder="Enter Canonical Url Here">
								</div>
							</div>
						</div>
						<div class="col-md-5">

						</div>
					</div>
					@include('administrator.custom-fields.form-fields', ['modelClass' => \App\Models\Location::class])
				</div>

				<div class="border-top">

					<div class="card-body">

						<button type="submit" class="btn btn-primary">Submit</button>
					</div>

				</div>

			</form>

		</div>
	</div>

@endsection

@section('script')

	<!-- ============================================================== -->

	<!-- CHARTS -->

@endsection