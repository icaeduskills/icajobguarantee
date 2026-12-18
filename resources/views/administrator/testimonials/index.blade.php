@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($testimonials)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($testimonials) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-add-testimonial') }}" class="btn btn-secondary add-new btn-primary"
								tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Testimonial</span>
								</span>
							</a>
							<a href="{{ route('admin-trash-testimonials') }}" class="btn btn-secondary add-new btn-danger"
								tabindex="0">
								<span>
									<i class="bx bx-trash me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Trash</span>
								</span>
							</a>
						</div>
					</div>
				</div>
				<div class="card-body">
					<div class="table-responsive">
						<table id="zero_config" class="table table-striped table-bordered">
							<thead>
								<tr>
									<th>Name</th>
									<th>Comment</th>
									<th>Dasignation</th>
									<th>Status</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($testimonials as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{!! $value->comment !!}</td>
										<td>{{ $value->dasignation }}</td>
										<td>{{ ($value->status == 1) ? "Active" : "Deactivate" }}</td>
										<td>
											<div class="d-flex">
												@can('update')
													<a href="{{ route('admin-view-testimonial', $value->uuid) }}"
														class="btn btn-sm btn-icon"><i class="bx bx-edit"></i></a>
												@endcan
												@can('delete')
													<form method="post" action="{{ route('admin-delete-testimonial') }}"
														onsubmit="return confirm('Are you sure to delete this testimonial?')">
														@csrf
														@method('DELETE')
														<input type="hidden" name="uuid" value="{{ $value->uuid }}">
														<button type="submit" class="btn btn-sm btn-icon delete-record">
															<i class="bx bx-trash"></i>
														</button>
													</form>
												@endcan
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

	<!-- ============================================================== -->

	<!-- CHARTS -->

@endsection