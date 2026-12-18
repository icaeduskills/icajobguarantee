@extends('administrator.layouts.admin')
@section('content')

	<div class="col-12">
		@if($locations)
			<div class="card">
				<div class="card-body">
					<h5 class="card-title"> Datatable</h5>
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
								@foreach ($locations as $value)
									<tr>
										<td>{{ $value->name }}</td>
										<td>{{ $value->slug }}</td>
										<td>
											<form method="post" action="{{ route('admin-restore-location') }}"
												onsubmit="return confirm('Do you really want to restore this record?')">
												@csrf
												@method('PUT')
												<input type="hidden" name="uuid" value="{{ $value->uuid }}">
												<button class="btn btn-primary btn-small">
													Restore
												</button>
											</form>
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