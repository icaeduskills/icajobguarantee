@extends('administrator.layouts.admin')
@section('content')
<div class="col-12">
	@if($blogs)
		<div class="card">
			<div class="card-header d-flex flex-wrap justify-content-between gap-3">
				<div class="card-title mb-0 me-1">
					<h5 class="mb-1"> {{ count($blogs) }} Records found</h5>
				</div>
				<div class="d-flex justify-content-md-end align-items-center gap-3 flex-wrap">
					<div class="position-relative">
						<a href="{{ route('admin-sync-blogs') }}" class="btn btn-secondary add-new btn-primary"
							tabindex="0">
							<span>
								<i class="bx bx-plus me-0 me-sm-1"></i>
								<span class="d-none d-sm-inline-block">Sync Blogs</span>
							</span>
						</a>
						<a href="{{ route('admin-sync-blog-categories') }}" class="btn btn-secondary add-new btn-primary"
							tabindex="0">
							<span>
								<i class="bx bx-plus me-0 me-sm-1"></i>
								<span class="d-none d-sm-inline-block">Sync Categories</span>
							</span>
						</a>
					</div>
				</div>
			</div>
			<div class="card-body">
				<h5 class="card-title"> Datatable</h5>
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
				<div class="table-responsive">
					<table id="zero_config" class="table table-striped table-bordered">
						<thead>
							<tr>
								<th>Name</th>
								<th>Categories</th>
								<th>Excerpt</th>
							</tr>
						</thead>
						<tbody>
							@foreach ($blogs as $value)
							<tr>
								<td>{{ $value->title }}</td>
								<td>
									@if($value->category_list && $value->category_list->count() > 0)
										@foreach($value->category_list as $cat)
											<span class="badge bg-label-primary me-1">{{ $cat->name }}</span>
										@endforeach
									@else
										<span class="text-muted">N/A</span>
									@endif
								</td>													
								<td>{{ $value->excerpt }}</td>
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

