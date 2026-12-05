@extends('admin.layout.layout')

@section('content')
    <div class="col">
        <div class="d-flex justify-content-center">
            <div class="col-6 ">
                <div class="BG TEXT mt-3"><h3 class="text-center p-3 ">Edit Category</h3></div>
                <form action="{{route('editCategoryProcess')}}" method="post">
                    @csrf
                    <input type="hidden" name="categoryId" value="{{$data->category_id}}">
                    <div class="div">
                        Title: <input type="text" name="title" value="{{old('title',$data->title)}}" class="form-control " id="">
                        @error("title")
                            <div class="text-danger mb-3">{{$message}}</div>
                        @enderror
                        Description:
                        <textarea name="description" value="" class="form-control" cols="30" rows="5" id="">{{old('description',$data->description)}}</textarea>
                        @error("description")
                            <div class="text-danger mb-3">{{$message}}</div>
                        @enderror
                        <input type="submit" value="Update" class="btn btn-primary mt-3">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
