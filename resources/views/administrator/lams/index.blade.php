@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($lams)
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
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($lams) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-add-lam-page') }}" class="btn btn-secondary add-new btn-primary"
								tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Record</span>
								</span>
							</a>
							<a class="btn create-new btn-danger" href="{{ route('admin-trash-lam-pages') }} ">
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
								@foreach ($lams as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->slug }}</td>
										<td>
											<div class="d-inline-block text-nowrap d-flex	">
												<a href="{{ route('lam-page', $value->slug) }}" class="btn btn-sm btn-icon">
													<i class="bx bx-show"></i>
												</a>
												@can('update')
													<a href="{{ route('admin-lam-view-page', $value->uuid) }}"
														class="btn btn-sm btn-icon">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												@can('delete')
													<form method="post" action="{{ route('admin-delete-lam-page') }}"
														onsubmit="return confirm('Are you sure to delete record?')">
														@csrf
														@method('DELETE')
														<input type="hidden" value="{{ $value->uuid }}" name="uuid">
														<button class="btn btn-sm btn-icon">
															<i class="bx bx-trash"></i>
														</button>
													</form>
												@endcan
												@can('update')
													<form method="post" action="{{ route('admin-duplicator') }}"
														onsubmit="return confirm('Are you sure to duplicate record?')">
														@csrf
														<input type="hidden" name="id" value="{{ $value->id }}">
														<input type="hidden" name="model" value="lams">
														<button class="btn btn-sm btn-icon" type="submit" title="Record Duplicator">
															<i class="bx bx-copy"></i>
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