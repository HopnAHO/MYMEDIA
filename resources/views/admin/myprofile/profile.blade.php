@extends('admin.layout.layout')

@section('content')
    <div class="container">
        @if (Session::has('updateSession'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                <strong>{{Session::get('updateSession')}}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card BG TEXT">
            <div class="row">
                <div class="col-5">
                    <img src="{{ asset(Auth::user()->image == '' ? 'MyImage/GImage.jpg' : 'adminProfile/' . Auth::user()->image) }}"
                        class="card-img-top" alt="...">
                </div>
                <div class="card-body col-5 offset-1">
                    <h3 class="cart-title text-center mt-3 mb-3">My Profile</h3>
                    <h4 class="card-title mt-3">Name : {{ $user->name }}</h4>
                    <h4 class="card-txet mt-3">Email : {{ $user->email }} </h4>
                    <h4 class="card-txet mt-3">Phone : {{ $user->phone }} </h4>
                    <h4 class="card-txet mt-3">Address : {{ $user->address }} </h4>
                    <h4 class="card-txet mt-3">Gender : {{ $user->gender }} </h4>
                    <div class="row mt-5">
                        <a href="{{ route('editProfilePage') }}" class="btn btn-primary col-4 ">Edit</a>
                        <a href="{{ route('changePasswordPage') }}" class="btn btn-primary col-5 offset-1">Change
                            Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
