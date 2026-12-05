@extends('admin.layout.layout')

@section('content')
    <div class="col-12">
    @if (Session::has('deleteSucess'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <strong>{{ Session::get('deleteSucess') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif (Session::has('updateSucess'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <strong>{{ Session::get('updateSucess') }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
        <div class="row">
            <div class="col-4">
                <form action="{{ route('createCategory') }}" method="post">
                    @csrf
                    <div class="div">
                        Title: <input type="text" name="title" value="{{ old('title') }}" class="form-control "
                            id="">
                        @error('title')
                            <div class="text-danger mb-3">{{ $message }}</div>
                        @enderror
                        Description:
                        <textarea name="description" value="" class="form-control" cols="30" rows="5" id="">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger mb-3">{{ $message }}</div>
                        @enderror
                        <input type="submit" value="Create" class="btn btn-primary mt-3">
                    </div>
                </form>
            </div>
            <div class="col-7">
                <div class="card">
                    <div class="card-header BG TEXT">
                        <h3 class="card-title my-3" >Category Table</h3>

                        <div class="card-tools">
                            <form action="{{route('categoryPage',['search'=>'searchKey'])}}" method="GET">
                                @csrf
                                <div class="input-group input-group-sm" style="width: 150px;">
                                    <input type="text" name="searchKey" class="form-control float-right"
                                        placeholder="Search by Title">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search TEXT"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <div class="mt-3">
                                <a href="{{route('categoryPage')}}" class="btn btn-outline-success"><i
                                        class="fa-solid fa-rotate me-3"></i>All</a>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover text-nowrap text-center">
                            <thead>
                                <tr>
                                    <th class="col-1">ID</th>
                                    <th class="col-2">Title</th>
                                    <th class="col-6">Description</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $item)
                                    <tr>
                                        <td class="col-1">{{ $item->category_id }}</td>
                                        <th class="col-2">{{ $item->title }}</th>
                                        <td class="col-6">{{ $item->description }}</td>
                                        <td>
                                            <a href="{{ route('editCategory', ['id' => $item->category_id]) }}"
                                                class="btn btn-sm bg-dark text-white"><i class="fas fa-edit"></i></a>
                                            <a href="{{ route('deleteCategory', ['id' => $item->category_id]) }}"
                                                class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
            <div>{{$data->links()}}</div>
        </div>
    </div>
@endsection
