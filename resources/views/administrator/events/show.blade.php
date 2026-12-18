@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-event') }}">
				@csrf
				@method('put')
				<div class="card-body">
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

						<div class="col-md-8">

							<div class="form-group row mb-2">

								<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="name" id="name" placeholder="Name Here"
										value="{{ $event->name }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here"
										value="{{ $event->slug }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="excerpt"
									class="col-sm-3 text-right control-label col-form-label">Excerpt</label>

								<div class="col-sm-9">

									<textarea class="form-control" name="excerpt" id="mceEditor"
										placeholder="Enter excerpt Here">{{ $event->excerpt }}</textarea>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="description"
									class="col-sm-3 text-right control-label col-form-label">Description</label>

								<div class="col-sm-9">

									<textarea class="form-control editor" name="description" id="description"
										placeholder="Enter description Here">{{ $event->description }}</textarea>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="speaker" class="col-sm-3 text-right control-label col-form-label">Speaker
									Name</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="speaker" id="speaker"
										placeholder="Speaker Name Here" value="{{ $event->speaker }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="start_date" class="col-sm-3 text-right control-label col-form-label">Start
									Date</label>

								<div class="col-sm-9">

									<input type="datetime-local" class="form-control" name="start_date" id="start_date"
										placeholder="Start Date" value="{{ $event->start_date }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="end_date" class="col-sm-3 text-right control-label col-form-label">End
									Date</label>

								<div class="col-sm-9">

									<input type="datetime-local" class="form-control" name="end_date" id="end_date"
										placeholder="Start Date" value="{{ $event->end_date }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="online_link" class="col-sm-3 text-right control-label col-form-label">Online
									Link</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="online_link" id="online_link"
										placeholder="Online Link" value="{{ $event->online_link }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="venue" class="col-sm-3 text-right control-label col-form-label">Venue</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="venue" id="venue" placeholder="Venue"
										value="{{ $event->venue }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="gmap" class="col-sm-3 text-right control-label col-form-label">Google
									Map</label>

								<div class="col-sm-9">

									<textarea class="form-control" name="gmap" id="mceEditor"
										placeholder="Enter gmap Here">{{ $event->gmap }}</textarea>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="interested"
									class="col-sm-3 text-right control-label col-form-label">Interested</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="interested" id="interested"
										placeholder="Interested" value="{{ $event->interested }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="center_id"
									class="col-sm-3 text-right control-label col-form-label">Center</label>

								<div class="col-sm-9">

									<select name="center_id" id="center_id" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">

										@foreach ($center as $value)

											<option value="{{  $value->id }}" {{ ($event->center_id == $value->id) ? 'selected' : '' }}> {{  $value->name }} </option>

										@endforeach

										<select>

								</div>

							</div>



						</div>

						<div class="col-md-4">

							<div class="form-group row mb-2">

								<label for="event_type_id"
									class="col-md-12 text-left control-label col-form-label">Cateogry</label>

								<div class="col-sm-12">

									<select name="event_type_id" id="event_type_id"
										class="select2 form-control custom-select" style="width: 100%; height:36px;">
										<option value=""> Select Event Type </option>
										@foreach ($eventType as $value)

											<option value="{{  $value->id }}" {{ ($value->id == $event->event_type_id) ? 'selected' : '' }}> {{  $value->title }} </option>

										@endforeach

										<select>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="state" class="col-md-12 text-left control-label col-form-label">Enable
									OTP</label>

								<div class="col-sm-12">

									<select name="enable_otp" id="enable_otp" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">

										<option value="">Enable Otp</option>

										<option value="1" {{ ($event->enable_otp == '1') ? 'selected' : '' }}> Yes</option>

										<option value="0" {{ ($event->enable_otp == '0') ? 'selected' : '' }}> No </option>

										<select>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="state" class="col-md-12 text-left control-label col-form-label">Status</label>

								<div class="col-sm-12">

									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">

										<option value="">Update Status</option>

										<option value="1" {{ ($event->status == '1') ? 'selected' : '' }}> Publish</option>

										<option value="0" {{ ($event->status == '0') ? 'selected' : '' }}> Private </option>

										<select>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="featured_image" class="col-md-6 text-left control-label col-form-label">Featured
									Image</label>

								<div class="col-sm-6 text-center">

									<a href="#imageBox" class="image-profile open-popup-link">

										<img src="{{ (isset($event->featured_image)) ? getSizedImage('thumb', $event->featured_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}"
											alt="">

										<input type="hidden" name="featured_image" id="featured_image"
											value="{{ $event->featured_image }}">

									</a>

									@if(isset($event->featured_image))

										<a href="javascript:void(0)" class="removeImage"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>

									@endif

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="banner_image" class="col-md-6 text-left control-label col-form-label">Banner
									Image</label>

								<div class="col-sm-6 text-center">

									<a href="#imageBox" class="image-profile open-popup-link">

										<img src="{{ (isset($event->banner_image)) ? getSizedImage('thumb', $event->banner_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}"
											alt="">

										<input type="hidden" name="banner_image" id="banner_image"
											value="{{ $event->banner_image }}">

									</a>

									@if(isset($event->banner_image))

										<a href="javascript:void(0)" class="removeImage"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>

									@endif

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="speaker_avatar" class="col-md-6 text-left control-label col-form-label">Speaker
									Image</label>

								<div class="col-sm-6 text-center">

									<a href="#imageBox" class="image-profile open-popup-link">

										<img src="{{ (isset($event->speaker_avatar)) ? getSizedImage('thumb', $event->speaker_avatar) : 'https://dummyimage.com/150x150?text=Add%20Image' }}"
											alt="">

										<input type="hidden" name="speaker_avatar" id="speaker_avatar"
											value="{{ $event->speaker_avatar }}">

									</a>

									@if(isset($event->speaker_avatar))

										<a href="javascript:void(0)" class="removeImage"
											style="color: #c90f0f;font-weight: 600;"> Remove Image </a>

									@endif

								</div>

							</div>

						</div>

					</div>

					<h4 class="card-title"> Search Engine Options </h4>

					<div class="row">

						<div class="col-md-8">

							<div class="form-group row mb-2">

								<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="title" id="title" placeholder="Title Here"
										value="{{ $event->title }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
									Description</label>

								<div class="col-sm-9">

									<textarea class="form-control" name="meta_description" id="meta_description"
										placeholder="Enter Meta Description Here">{{ $event->meta_description }}</textarea>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
									Code</label>

								<div class="col-sm-9">

									<textarea class="form-control" name="schema" id="schema"
										placeholder="Enter Schema Code">{{ $event->schema }}</textarea>

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="utm_campaign"
									class="col-sm-3 text-right control-label col-form-label">Campaign</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="utm_campaign" id="utm_campaign"
										placeholder="Enter Utm Campaign Here" value="{{ $event->utm_campaign }}">

								</div>

							</div>



							<div class="form-group row mb-2">

								<label for="utm_source"
									class="col-sm-3 text-right control-label col-form-label">Source</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="utm_source" id="utm_source"
										placeholder="Enter Utm Source Here" value="{{ $event->utm_source }}">

								</div>

							</div>



							<div class="form-group row mb-2">

								<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
									Content</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="robots" id="robots"
										placeholder="Enter Center Pincode Here" value="{{ $event->robots }}">

								</div>

							</div>

							<div class="form-group row mb-2">

								<label for="canonical" class="col-sm-3 text-right control-label col-form-label">Cronical
									Url</label>

								<div class="col-sm-9">

									<input type="text" class="form-control" name="canonical" id="canonical"
										placeholder="Enter Center Pincode Here" value="{{ $event->canonical }}">

								</div>

							</div>

						</div>
					</div>
					<div class="border-top">
						<div class="card-body">
							<button type="submit" class="btn btn-primary">Submit</button>
							<input type="hidden" name="uuid" id="uuid" value="{{ $event->uuid }}">
						</div>
					</div>
			</form>
		</div>
	</div>
@endsection
@section('script')
@endsection