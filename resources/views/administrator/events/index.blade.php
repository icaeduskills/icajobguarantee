@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($events)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($events) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-add-event') }}" class="btn btn-secondary add-new btn-primary" tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Event</span>
								</span>
							</a>
							<a class="btn create-new btn-danger" href="{{ route('admin-trash-events') }} ">
								<span>
									<span class="d-flex align-items-center gap-2">
										<i class="icon-base bx bx-trash icon-sm"></i>
										<span class="d-none d-sm-inline-block">Trash</span>
									</span>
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
									<th>Slug</th>
									<th>Options</th>
								</tr>
							</thead>

							<tbody>
								@foreach ($events as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->slug }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex	">
												<a href="{{ route('view-event', $value->slug) }}" class="btn btn-sm btn-icon">
													<i class="bx bx-show"></i>
												</a>
												@can('update')
													<a href="{{ route('admin-view-event', $value->uuid) }}" class="btn btn-sm btn-icon">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												@can('delete')
													<form method="post" action="{{ route('admin-delete-event') }}"
														onsubmit="return confirm('Are you sure to delete record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" value="{{ $value->uuid }}" name="uuid">
														<button class="btn btn-sm btn-icon">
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
@endsection