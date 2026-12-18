@extends('administrator.layouts.admin')
@section('content')

    <div class="col-12">
        @if($users)
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Options</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $value)
                                    <tr>
                                        <td>{{ $value->name }}</td>
                                        <td>{{ $value->email }}</td>
                                        <td>{{ $value->mobile }}</td>
                                        <td>
                                            <a href="#" class="btn btn-sm btn-icon">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            @can('update')
                                                <a href="#" class="btn btn-sm btn-icon">
                                                    <i class="bx bx-edit"></i>
                                                </a>
                                            @endcan
                                            @can('delete')
                                                <a href="#" class="btn btn-sm btn-icon">
                                                    <i class="bx bx-trash"></i>
                                                </a>
                                            @endcan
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