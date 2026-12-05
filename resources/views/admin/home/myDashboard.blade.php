@extends('admin.layout.layout')

@section('content')
    <div class="container">
        <div class="row">
            <div class="card col me-3" style="width: 18rem;">
                <div class="card-body p-3">
                    <h4 class="card-title text-center">Admins</h4>
                    <h5 class="card-subtitle mb-2 text-body-secondary text-center text-danger fw-bold">{{$adminData}}</h5>
                </div>
            </div>
            <div class="card col me-3" style="width: 18rem;">
                <div class="card-body p-3">
                    <h4 class="card-title text-center">Users</h4>
                    <h5 class="card-subtitle mb-2 text-body-secondary text-center text-danger fw-bold">{{$userData}}</h5>
                </div>
            </div>
            <div class="card col me-3" style="width: 18rem;">
                <div class="card-body p-3">
                    <h4 class="card-title text-center">Categories</h4>
                    <h5 class="card-subtitle mb-2 text-body-secondary text-center text-danger fw-bold">{{$category}}</h5>
                </div>
            </div>
            <div class="card col me-3" style="width: 18rem;">
                <div class="card-body p-3">
                    <h4 class="card-title text-center">Posts</h4>
                    <h5 class="card-subtitle mb-2 text-body-secondary text-center text-danger fw-bold">{{$post}}</h5>
                </div>
            </div>
            {{-- <div class="card col me-3" style="width: 18rem;">
                <div class="card-body p-3">
                    <h4 class="card-title text-center">Trend Posts</h4>
                    <h5 class="card-subtitle mb-2 text-body-secondary text-center">..</h5>
                </div>
            </div> --}}
        </div>
    </div>
@endsection
