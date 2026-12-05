@extends('admin.layout.layout')

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header BG TEXT">
                <h3 class="card-title">Admin List Table</h3>
                @if (Session::has('successDelete'))
                    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                        <strong>{{ Session::get('successDelete') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif (Session::has('warningMessage'))
                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                        <strong>{{ Session::get('warningMessage') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @elseif (Session::has('warning'))
                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                        <strong>{{ Session::get('warning') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card-tools">
                    <form action="{{ route('adminListPage', ['search' => 'searchKey']) }}" method="get">
                        @csrf
                        <div class="input-group input-group-sm" style="width: 150px;">
                            <input type="text" name="searchKey" class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-outline-white">
                                    <i class="fas fa-search TEXT"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                    <div class="mt-3">
                        <a href="{{ route('adminListPage') }}" class="btn btn-outline-success"><i
                                class="fa-solid fa-rotate me-3"></i>All</a>
                    </div>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap text-center">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Gender</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $item)
                            <tr>
                                <th>{{ $item->id }}</th>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->address }}</td>
                                <td>{{ $item->gender }}</td>
                                <td>
                                    {{-- <button class="btn btn-sm bg-dark text-white"><i class="fas fa-edit"></i></button> --}}
                                    <form action="{{ route('deleteAdmin') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="userId" value="{{ $item->id }}">
                                        <button type="submit" class="btn btn-sm bg-dark text-white"><i
                                                class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
            <span>{{ $data->links() }}</span>
        </div>
        <!-- /.card -->
    </div>
@endsection
