@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($contacts)
			<div class="card">
				<div class="card-body">
					<div class="table-responsive">
						<table id="zero_config" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Email</th>
									<th>Mobile</th>
									<th>Created At</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($contacts as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->email }}</td>
										<td>{{ $value->mobile }}</td>
										<td>{{ date('d M, Y', strtotime($value->created_at)) }}</td>
										<td>
											<a href="{{ route('admin-view-contact', $value->uuid) }}" class="btn btn-sm btn-icon">
												<i class="bx bx-show"></i>
											</a>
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
@endsection