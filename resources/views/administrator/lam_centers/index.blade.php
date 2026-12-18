@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($lamCenters)
			<div class="card">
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

				<div class="card-body">
					<h5 class="card-title"> <a href="{{ route('admin-add-lam-center') }}" class="btn btn-primary btn">Add New
							API Centers</a></h5>
					<div class="table-responsive">
						<table id="zero_config" class="table table-striped table-bordered">
							<thead>
								<tr>
									<th>Code</th>
									<th>Center ID</th>
									<th>Status</th>
									<th>Options</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($lamCenters as $value)
									<tr>
										<td>{{ $value->code }}</td>
										<td>{{ getCenterById($value->center_id)->name }}</td>
										<td>{{ $value->status }}</td>
										<td>
											<a href="{{ route('admin-view-lam-center', $value->id) }}"
												class="btn btn-primary btn">Edit</a>
										</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				</div>

			</div>

		@endif

	</div>
@endsection
@section('script')
	<!-- ============================================================== -->
	<!-- CHARTS -->
@endsection