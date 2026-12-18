@extends('administrator.layouts.admin')
@section('content')
	<div class="col-12">
		@if($leads)
			<div class="card">
				<form id="filterForm" method="GET" action="">
					<div
						class="card-header d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom pb-2 mb-2">
						<div class="card-title mb-0 me-1">
							<h5 class="mb-0 text-primary fw-bold"><i class="bx bx-group me-1"></i> {{ method_exists($leads, 'total') ? $leads->total() : $leads->count() }} Records
								found</h5>
						</div>
						<div class="search-filter d-flex flex-wrap gap-2 align-items-center">
							<select name="per_page" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
								<option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 / page</option>
								<option value="20" {{ request('per_page', 20) == 20 ? 'selected' : '' }}>20 / page</option>
								<option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 / page</option>
								<option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 / page</option>
							</select>
							<div class="input-group input-group-merge" style="min-width: 250px; max-width: 350px;">
								<span class="input-group-text"><i class="bx bx-search"></i></span>
								<input type="text" name="search" class="form-control" placeholder="Quick search..."
									value="{{ request('search') }}">
							</div>
							<button type="submit" class="btn btn-primary btn-sm">
								<i class="bx bx-filter-alt me-1"></i> Apply
							</button>
							<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse"
								data-bs-target="#advancedFilters" aria-expanded="false" aria-controls="advancedFilters">
								<i class="bx bx-cog me-1"></i> Advanced
							</button>
							<a href="{{ request()->url() }}" class="btn btn-outline-danger btn-sm">
								<i class="bx bx-reset me-1"></i> Reset
							</a>
							<button type="button" onclick="exportCsv()" class="btn btn-success btn-sm">
								<i class="bx bx-download me-1"></i> Export CSV
							</button>
						</div>
					</div>
					<div class="card-body pt-2">
						@php
							$hasFilters = request()->filled('name') ||
								request()->filled('email') ||
								request()->filled('mobile') ||
								request()->filled('state') ||
								request()->filled('city') ||
								request()->filled('pincode') ||
								request()->filled('occupation') ||
								request()->filled('invest') ||
								request()->filled('utm_source') ||
								request()->filled('utm_campaign') ||
								request()->filled('source_url') ||
								request()->filled('otp_status') ||
								request()->filled('crm_status') ||
								request()->filled('store_area') ||
								request()->filled('created_from') ||
								request()->filled('created_to');
						@endphp
						<div class="collapse {{ $hasFilters ? 'show' : '' }}" id="advancedFilters">
							<div class="p-3 rounded border mb-3 shadow-sm">
								<h6 class="mb-3 fw-semibold text-secondary"><i class="bx bx-slider-alt me-1"></i> Search by
									Specific Columns</h6>
								<div class="row g-3">
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Name</label>
										<input type="text" name="name" value="{{ request('name') }}"
											class="form-control form-control-sm" placeholder="Name">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Email</label>
										<input type="text" name="email" value="{{ request('email') }}"
											class="form-control form-control-sm" placeholder="Email Address">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Mobile</label>
										<input type="text" name="mobile" value="{{ request('mobile') }}"
											class="form-control form-control-sm" placeholder="Mobile Number">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">State</label>
										<input type="text" name="state" value="{{ request('state') }}"
											class="form-control form-control-sm" placeholder="State">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">City</label>
										<input type="text" name="city" value="{{ request('city') }}"
											class="form-control form-control-sm" placeholder="City">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Pincode</label>
										<input type="text" name="pincode" value="{{ request('pincode') }}"
											class="form-control form-control-sm" placeholder="Pincode">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Occupation</label>
										<input type="text" name="occupation" value="{{ request('occupation') }}"
											class="form-control form-control-sm" placeholder="Occupation">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Ready to Invest</label>
										<select name="invest" class="form-select form-select-sm">
											<option value="">All Invest</option>
											<option value="Yes" {{ request('invest') === 'Yes' ? 'selected' : '' }}>Yes</option>
											<option value="No" {{ request('invest') === 'No' ? 'selected' : '' }}>No</option>
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Source URL</label>
										<input type="text" name="source_url" value="{{ request('source_url') }}"
											class="form-control form-control-sm" placeholder="Source URL">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">UTM Source</label>
										<input type="text" name="utm_source" value="{{ request('utm_source') }}"
											class="form-control form-control-sm" placeholder="UTM Source">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">UTM Campaign</label>
										<input type="text" name="utm_campaign" value="{{ request('utm_campaign') }}"
											class="form-control form-control-sm" placeholder="UTM Campaign">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Created From</label>
										<input type="date" name="created_from" value="{{ request('created_from') }}"
											class="form-control form-control-sm">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Created To</label>
										<input type="date" name="created_to" value="{{ request('created_to') }}"
											class="form-control form-control-sm">
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">CRM Status</label>
										<select name="crm_status" class="form-select form-select-sm">
											<option value="">All CRM Status</option>
											<option value="1" {{ request('crm_status') === '1' ? 'selected' : '' }}>1
												(Active/Uploaded)</option>
											<option value="0" {{ request('crm_status') === '0' ? 'selected' : '' }}>0
												(Pending/Failed)</option>
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">OTP Status</label>
										<select name="otp_status" class="form-select form-select-sm">
											<option value="">All OTP Status</option>
											<option value="1" {{ request('otp_status') === '1' ? 'selected' : '' }}>1 (Verified)
											</option>
											<option value="0" {{ request('otp_status') === '0' ? 'selected' : '' }}>0 (Unverified)
											</option>
										</select>
									</div>
									<div class="col-md-3 col-sm-6">
										<label class="form-label small fw-medium text-muted mb-1">Store Area</label>
										<select name="store_area" class="form-select form-select-sm">
											<option value="">All Store Area</option>
											<option value="1" {{ request('store_area') === '1' ? 'selected' : '' }}>1</option>
											<option value="0" {{ request('store_area') === '0' ? 'selected' : '' }}>0</option>
										</select>
									</div>
								</div>
							</div>
						</div>
						<div class="table-responsive mb-5">
							<table id="" class="table">
								<thead>
									<tr>
										<th>Name</th>
										<th>Mobile</th>
										<th>State</th>
										<th>City</th>
										<th>Pincode</th>
										<th>Occupation</th>
										<th>Invest</th>
										<th>Url</th>
										<th>OTP Status</th>
										<th>Crm Status</th>
										<th>Store Area</th>
										<th>Created At</th>
									</tr>
								</thead>
								<tbody>
									@forelse ($leads as $value)
										<tr>
											<td>
												<div class="d-flex justify-content-start align-items-center user-name">
													<div class="avatar-wrapper">
														<div class="avatar avatar-sm me-4">
															<span class="avatar-initial rounded-circle bg-label-primary">
																{{ strtoupper(mb_substr($value->name ?? '', 0, 1)) }}
															</span>
														</div>
													</div>
													<div class="d-flex flex-column">
														<a href="javascript:void(0)" class="text-heading text-truncate">
															<span class="fw-medium"> {{ $value->name }}
															</span>
														</a>
														<small>{{ $value->email }}</small>
													</div>
												</div>
											</td>
											<td>{{ $value->mobile }}</td>
											<td>{{ $value->state }}</td>
											<td>{{ $value->city }}</td>
											<td>{{ $value->pincode }}</td>
											<td>{{ $value->occupation }}</td>
											<td>{{ $value->invest }}</td>
											<td>
												@if($value->source_url)
													<a href="{{ $value->source_url }}" target="_blank"
														class="text-truncate d-inline-block" style="max-width: 150px;"
														title="{{ $value->source_url }}">{{ $value->source_url }}</a>
												@endif
											</td>
											<td>{{ $value->otp_status == 1 ? 'Verified' : 'Unverified' }}</td>
											<td>{{ $value->crm_status == 1 ? 'Active' : 'Pending' }}</td>
											<td>{{ $value->store_area == 1 ? 'CRM' : 'Local' }}</td>
											<td>{{ $value->created_at ? date('Y-m-d', strtotime($value->created_at)) : '' }}</td>
										</tr>
									@empty
										<tr>
											<td colspan="12" class="text-center py-4 text-muted">No records found</td>
										</tr>
									@endforelse
								</tbody>
							</table>
						</div>
						<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4 pt-2 border-top">
							<div class="text-muted small">
								@if(method_exists($leads, 'firstItem') && $leads->total() > 0)
									Showing {{ $leads->firstItem() }} to {{ $leads->lastItem() }} of {{ $leads->total() }} entries
								@elseif(method_exists($leads, 'total'))
									Showing {{ $leads->total() }} entries
								@else
									Showing {{ $leads->count() }} entries
								@endif
							</div>
							<div class="pagination mb-0">
								{{ $leads->links() }}
							</div>
						</div>
					</div>
				</form>
			</div>
		@endif
	</div>
@endsection
@section('script')
	<script>
		function exportCsv() {
			var form = document.getElementById('filterForm');
			var input = document.createElement('input');
			input.type = 'hidden';
			input.name = 'export';
			input.value = 'csv';
			input.id = 'export_field';
			form.appendChild(input);
			form.submit();
			setTimeout(function () {
				var el = document.getElementById('export_field');
				if (el) el.remove();
			}, 1000);
		}
	</script>
@endsection
