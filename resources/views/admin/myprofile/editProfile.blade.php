@extends('admin.layout.layout')

@section('content')
    <div class="container">
        <div class="col-5 offset-1">
            <h2 class="m-3 text-center BG TEXT rounded rounded-2 p-3">Edit Profile</h2>
            <form action="{{route('profileEdit')}}" method="post">
                @csrf
                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Name</span>
                    <input type="text" name="name" value="{{old('name',$user->name)}}" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('name')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Email</span>
                    <input type="email" name='email' value="{{old('email',$user->email)}}" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('email')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Phone</span>
                    <input type="text" name="phone" value="{{old('phone',$user->phone)}}" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('phone')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Address</span>
                    <input type="text" name="address" value="{{old('address',$user->address)}}" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('address')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Gender</span>
                    <select type="text" name="gender" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                        <option value="male" @if($user->gender == 'male') selected @endif>Male</option>
                        <option value="female" @if($user->gender == 'female') selected @endif>Female</option>
                        <option value="other" @if($user->gender == 'other') selected @endif>Other</option>
                    </select>
                </div>
                @error('gender')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-primary">Edit</button>
                </div>
            </form>

        </div>
    </div>
@endsection
