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
                            <form method="post" action="{{ route('admin-restore-all-testimonial') }} "
                                onsubmit="return confirm('are you sure to restore all records?')">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn create-new btn-primary">
                                    <span class="d-flex align-items-center gap-2">
                                        <i class="icon-base bx bx-refresh icon-sm"></i>
                                        <span class="d-none d-sm-inline-block">Restore all</span>
                                    </span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Comment</th>
                                    <th>Designation</th>
                                    <th>Options</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($testimonials as $value)
                                    <tr>
                                        <td>{{ $value->name }}</td>
                                        <td>{!! $value->comment !!}</td>
                                        <td>{{ $value->designation }}</td>
                                        <td>
                                            <div class="d-inline-block text-nowrap">
                                                @can('update')
                                                    <form method="post" action="{{ route('admin-restore-testimonial') }}"
                                                        onsubmit="return confirm('Are you sure to restore this testimonial?')">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="uuid" value="{{ $value->uuid }}">
                                                        <button type="submit" class="btn btn-sm btn-icon">
                                                            <i class="bx bx-refresh"></i>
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