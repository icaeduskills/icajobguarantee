@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($forms)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($forms) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap mb-3">
						<div class="position-relative">
							<a class="btn create-new btn-primary" href="{{ route('admin-add-dynamic-form') }} ">
								<span>
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-plus icon-sm"></i>
										<span class="d-none d-sm-inline-block">Add New Form</span>
									</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Method</th>
									<th>Action Route</th>
									<th>Status</th>
									<th>Created At</th>
									<th>Actions</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($forms as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->post_method }}</td>
										<td>{{ $value->action_route ?? 'N/A' }}</td>
										<td>{{ ($value->status == "1") ? 'Active' : 'Deactive' }}</td>
										<td>{{ $value->created_at->format("d M, Y") }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex">
												<a href="{{ route('admin-edit-dynamic-form', $value->id) }}" class="btn btn-sm btn-icon">
													<i class="bx bx-edit"></i>
												</a>
												<form action="{{ route('admin-delete-dynamic-form', $value->id) }}" method="POST"
													onsubmit="return confirm('Are you sure to delete this record?')">
													@csrf
													@method('DELETE')
													<button type="submit" class="btn btn-sm btn-icon delete-record">
														<i class="bx bx-trash"></i>
													</button>
												</form>
											</div>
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
