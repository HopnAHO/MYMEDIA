@extends('admin.layout.layout')

@section('content')
    <div class="container">
        @if (Session::has('successUpdate'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                <strong>{{ Session::get('successUpdate') }}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="row">
            <div class="col-4">
                <img src="{{ asset('postImage/' . $data->image) }}" alt="" class="img-thumbnail" style="width: 400px;">
            </div>
            <div class="col">
                <h4 class="BG TEXT p-3">{{ $data->title }}</h4>
                <div class="row">
                    <div class="col-1">
                        <a href="{{ route('editPostPage', ['id' => $data->post_id]) }}" class="btn btn-secondary"><i
                                class="fa-regular fa-pen-to-square"></i></a>
                    </div>
                    <div class="col ms-3">
                        <a href="{{route('deletePost',['id' => $data->post_id])}}" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i></a>
                    </div>
                </div>
                <div>
                    <h5 class="mt-3">{{ $data->category_title }} <small class="text-secondary">(Category)</small></h5>
                </div>
                <div>
                    <i class="fa-solid fa-eye"></i>
                    <span>{{$viewData}}</span>
                </div>
            </div>
        </div>
        <hr>
        <div class="mt-3">
            <h5 class="mb-2">Description:</h5>
            <p>{{ $data->description }}</p>
        </div>
    </div>
@endsection
