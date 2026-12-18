@extends('administrator.layouts.admin')
@section('content')

	<div class="col-12">
		@if($status == 1)
			@if($enquiry)
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="" class="table table-striped table-bordered">
								<thead>
									<tr>
										<th>Name</th>
										<th>Mobile</th>
										<th>Options</th>
									</tr>
								</thead>
								<tbody>
									@foreach ($enquiry as $value)
										<tr>
											<td>{{ $value->name }}</td>
											<td>{{ $value->mobile }}</td>
											<td>
												<a href="{{ url('administrator/enquiry/' . $value->id) }}"
													class="btn btn-success btn-small">View</a>
											</td>
										</tr>
									@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
			@endif
		@else
			<div class="card">
				<div class="card-body text-center">
					<h4 class="card-title"> This features is Currently Locked </h4>
				</div>
			</div>
		@endif
	</div>

@endsection
@section('script')
@endsection