@extends('administrator.layouts.admin')

@section('content')
	<div class="col-12">
		<div class="card">
			<form class="form-horizontal" method="post" action="{{ route('admin-update-lam-center') }}">
				@csrf
				@method('put')
				<div class="card-body">
					<h4 class="card-title"> Edit Center </h4>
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
							<div class="form-group row">
								<label for="code" class="col-sm-3 text-right control-label col-form-label">Unique
									Code</label>
								<div class="col-sm-9">
									<input type="text" class="form-control" name="code" id="code"
										placeholder="Enter Unique Code Here" value="{{ $lamCenter->code }}">
								</div>
							</div>
							<div class="form-group row">
								<label for="city_id" class="col-sm-3 text-right control-label col-form-label">City</label>
								<div class="col-sm-9">
									<select name="city_id" id="city_id" class="select2 form-control custom-select">
										<option value="">Select City</option>
										@foreach($cities as $city)
											<option value="{{ $city->id }}" {{ ($lamCenter->city_id == $city->id) ? 'selected' : '' }}>
												{{ $city->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="form-group row">
								<label for="center_id"
									class="col-sm-3 text-right control-label col-form-label">Center</label>
								<div class="col-sm-9">
									<select name="center_id" id="center_id" class="select2 form-control custom-select">
										<option value="">Select Center</option>
										@foreach($centers as $center)
											<option value="{{ $center->id }}" {{ ($lamCenter->center_id == $center->id) ? 'selected' : '' }}>
												{{ $center->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group row">
								<label for="state" class="col-sm-3 text-right control-label col-form-label">Status</label>
								<div class="col-sm-9">
									<select name="status" id="status" class="select2 form-control custom-select"
										style="width: 100%; height:36px;">
										<option value="">Update Status</option>
										<option value="1" {{ ($lamCenter->status == '1') ? 'selected' : '' }}> Publish
										</option>
										<option value="0" {{ ($lamCenter->status == '0') ? 'selected' : '' }}> Private
										</option>
									</select>
								</div>
							</div>
						</div>
					</div>

				</div>

				<div class="border-top">
					<div class="card-body">
						<button type="submit" class="btn btn-primary">Submit</button>
						<input type="hidden" name="uuid" id="uuid" value="{{ $lamCenter->uuid }}">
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