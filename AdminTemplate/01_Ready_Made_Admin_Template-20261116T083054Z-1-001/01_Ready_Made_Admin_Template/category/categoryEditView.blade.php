@extends('admin.layout.master')

@section('content')
<div class="col">
    <div class="row">
        <div>
            <a href="" class="btn bg-dark text-white form-control">Back</a>
        </div>
        <div class="col-12">
            <form action="" method="POST">
                @csrf
                <div class="div">

                    Title: <input type="text" name="title" value="" class="form-control" >

                    Description <textarea name="description" value="" class="form-control " cols="30" rows="5" id=""></textarea>

                    <input type="submit" value="Update" class="btn btn-primary mt-2">
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
