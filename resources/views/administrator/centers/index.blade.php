@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($centers)
			<div class="card">
				<div class="card-header d-flex flex-wrap justify-content-between gap-3">
					<div class="card-title mb-0 me-1">
						<h5 class="mb-1"> {{ count($centers) }} Records found</h5>
					</div>
					<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
						<div class="position-relative">
							<a href="{{ route('admin-add-center') }}" class="btn btn-secondary add-new btn-primary"
								tabindex="0">
								<span>
									<i class="bx bx-plus me-0 me-sm-1"></i>
									<span class="d-none d-sm-inline-block">Add New Records</span>
								</span>
							</a>
							<a class="btn create-new btn-danger" href="{{ route('admin-trash-centers') }} ">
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
						<table id="zero_config" class="table table-striped">
							<thead>
								<tr>
									<th>Name</th>
									<th>Slug</th>
									<th>Status</th>
									<th>Options</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($centers as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->slug }}</td>
										<td>{{ $value->status }}</td>
										<td>
											<div class="d-inline-block">
												<a href="{{ route('view-centers', $value->slug) }}" class="btn btn-sm btn-icon">
													<i class="bx bx-show"></i>
												</a>
												@can('update')
													<a href="{{ route('admin-view-center', $value->uuid) }}"
														class="btn btn-sm btn-icon">
														<i class="bx bx-edit"></i>
													</a>
												@endcan
												<a href="javascript:void(0);" class="btn btn-icon dropdown-toggle hide-arrow"
													data-bs-toggle="dropdown">
													<i class="icon-base bx bx-dots-vertical-rounded"></i>
												</a>
												<ul class="dropdown-menu dropdown-menu-end m-0">
													<li>
														<form method="post" action="{{ route('admin-duplicator') }}"
															onsubmit="return confirm('Are you sure to duplicate record?')">
															@csrf
															<input type="hidden" name="id" value="{{ $value->id }}">
															<input type="hidden" name="model" value="centers">
															<button class="dropdown-item" type="submit" title="Record Duplicator">
																<i class="bx bx-copy"></i> Record Duplicator
															</button>
														</form>
													</li>
													<li>
														@if($value->status == '1')
															<a href="{{ route('admin-generate-pink-form', $value->code) }}"
																class="dropdown-item" title="Pink Form">
																<i class="bx bx-file"></i> Pink Form
															</a>
														@endif
													</li>
													<div class="dropdown-divider"></div>
													@can('delete')
														<li>
															<form method="post" action="{{ route('admin-delete-center') }}"
																onsubmit="return confirm('Are you sure to delete this record?')">
																@csrf
																@method('delete')
																<input type="hidden" value="{{ $value->uuid }}" name="uuid">
																<button class="dropdown-item text-danger delete-record" type="submit">
																	<i class="bx bx-trash"></i> Delete
																</button>
															</form>
														</li>
													@endcan
												</ul>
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