@extends('administrator.layouts.admin')
@section('content')
	<div class="card">
		<div class="card-body">
			@if($tag)
				<div class="card-body">
					@if ($errors->any())
						<div class="alert alert-danger">
							<ul>
								@foreach ($errors->all() as $error)
									<li>{{ $error }}</li>
								@endforeach
							</ul>
						</div>
					@endif
					<div class="row">
						<div class="col-md-7">
							<form class="form-horizontal" method="post" action="{{ route('admin-update-tag') }}">
								@csrf
								@method('put')
								<div class="form-group row mb-2">
									<label for="name" class="col-sm-3 text-right control-label col-form-label">Name</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="name" id="name"
											placeholder="Enter Course Name Here" value="{{ $tag->name }}">
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="slug" class="col-sm-3 text-right control-label col-form-label">Slug</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="slug" id="slug" placeholder="Slug Here"
											value="{{ $tag->slug }}">
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="excerpt"
										class="col-sm-3 text-right control-label col-form-label">Excerpt</label>
									<div class="col-sm-9">
										<textarea class="form-control" name="excerpt" id="excerpt"
											placeholder="Enter Excerpt Here">{{ $tag->excerpt }}</textarea>
									</div>
								</div>
								<div class="form-group row">
									<label for="short_description"
										class="col-sm-3 text-right control-label col-form-label">Short Description</label>
									<div class="col-sm-9">
										<textarea class="form-control editor" name="short_description" id="short_description"
											placeholder="Enter short description Here">{{ $tag->short_description }}</textarea>
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="description"
										class="col-sm-3 text-right control-label col-form-label">Description</label>
									<div class="col-sm-9">
										<textarea class="form-control editor" name="description" id="description"
											placeholder="Enter description Here">{{ $tag->description }}</textarea>
									</div>
								</div>

								<div class="form-group row mb-2">
									<label for="state" class="col-sm-3 text-right control-label col-form-label">Status</label>
									<div class="col-sm-9">
										<select name="status" id="status" class="select2 form-control custom-select"
											style="width: 100%; height:36px;">
											<option value="">Update Status</option>
											<option value="1" {{ ($tag->status == '1') ? 'selected' : '' }}> Publish</option>
											<option value="0" {{ ($tag->status == '0') ? 'selected' : '' }}> Private
											</option>
										</select>
									</div>
								</div>
								<div class="form-group row">
									<label for="tags" class="col-md-4 text-left control-label col-form-label">Banner
										Image</label>
									<div class="col-sm-8 text-center">
										<a href="#imageBox" class="image-profile open-popup-link">
											<img src="{{ (isset($tag->banner_image)) ? getSizedImage('thumb', $tag->banner_image) : 'https://dummyimage.com/150x150?text=Add%20Image' }}"
												alt="" style="width:100%">
											<input type="hidden" name="banner_image" id="banner_image"
												value="{{ $tag->banner_image }}">
										</a>
										@if(isset($tag->banner_image))
											<a href="javascript:void(0)" class="removeImage"
												style="color: #c90f0f;font-weight: 600;"> Remove Image </a>
										@endif
									</div>
								</div>
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<label for="title" class="col-sm-3 text-left control-label col-form-label">Select
												Questions</label>
											<div class="col-sm-9">
												<select name="faq[]" class="form-control" multiple style="height:300px">
													@foreach(getAllFaqs() as $key => $value)
														<option value="{{ $value->id }}" {{ (in_array($value->id, $faq)) ? 'selected' : '' }}>{{$key + 1}}. {{ $value->question }}
														</option>
													@endforeach
												</select>
											</div>
										</div>
									</div>
								</div>
								<h4 class="card-title"> Search Engine Options </h4>
								<div class="form-group row mb-2">
									<label for="title" class="col-sm-3 text-right control-label col-form-label">Title</label>
									<div class="col-sm-9">
										<input type="text" class="form-control" name="title" id="title" placeholder="Title Here"
											value="{{ $tag->title }}">
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="meta_description" class="col-sm-3 text-right control-label col-form-label">Meta
										Description</label>
									<div class="col-sm-9">
										<textarea class="form-control" name="meta_description" id="meta_description"
											placeholder="Enter Meta Description Here">{{ $tag->meta_description }}</textarea>
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="schema" class="col-sm-3 text-right control-label col-form-label">Schema
										Code</label>
									<div class="col-sm-9">
										<textarea class="form-control" name="schema" id="schema"
											placeholder="Enter Schema Code">{{ $tag->schema }}</textarea>
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="utm_campaign"
										class="col-sm-3 text-right control-label col-form-label">Campaign</label>
									<div class="col-sm-9">
										<input type="text" value="{{ $tag->utm_campaign }}" class="form-control"
											name="utm_campaign" id="utm_campaign" placeholder="Enter Utm Campaign Here">
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="utm_source"
										class="col-sm-3 text-right control-label col-form-label">Source</label>
									<div class="col-sm-9">
										<input type="text" value="{{ $tag->utm_source }}" class="form-control" name="utm_source"
											id="utm_source" placeholder="Enter Utm Source Here">
									</div>
								</div>
								<div class="form-group row mb-2">
									<label for="robots" class="col-sm-3 text-right control-label col-form-label">Robots
										Content</label>
									<div class="col-sm-9">
										<input type="text" value="{{ $tag->robots }}" class="form-control" name="robots"
											id="robots" value="index, follow" placeholder="Enter Robots Here">
									</div>
								</div>
								<div class="border-top">
									<div class="card-body">
										<button type="submit" class="btn btn-primary">Submit</button>
										<input type="hidden" name="uuid" id="uuid" value="{{ $tag->uuid }}">
									</div>
								</div>
							</form>
						</div>
						<div class="col-md-5">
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
										@foreach ($tags as $value)
											<tr>
												<td>{{ $value->name }}</td>
												<td>{{ $value->slug }}</td>
												<td>
													<div class="d-flex">
														<a href="{{ route('admin-show-tag', $value->uuid) }}" class=""><i
																class="bx bx-edit"></i></a>
														@can('delete')
															<form method="post" action="{{ route('admin-delete-tag') }}"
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
				</div>
			@endif
		</div>
	</div>
@endsection
@section('script')
	<!-- ============================================================= -->
	<!-- CHARTS -->
@endsection