@extends('admin.layout.layout')

@section('content')
    <div class="container">
        <div class="col-7 offset-1">
            <h2 class="m-3 text-center BG TEXT rounded rounded-2 p-3">Change Password</h2>
            <form action="{{route('changePassword')}}" method="post">
                @csrf
                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Old Password</span>
                    <input type="password" name="oldPass" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('oldPass')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">New Password</span>
                    <input type="password" name='newPass' class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('newPass')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="input-group mb-1 mt-3">
                    <span class="input-group-text fs-4 BG TEXT" id="inputGroup-sizing-default">Comfirm New password</span>
                    <input type="password" name="confirmPass" class="form-control" aria-label="Sizing example input" aria-describedby="inputGroup-sizing-default">
                </div>
                @error('confirmPass')
                    <div class="error mb-3 text-danger">{{ $message }}</div>
                @enderror

                <div class="d-flex justify-content-center mt-4">
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>

        </div>
    </div>
@endsection

