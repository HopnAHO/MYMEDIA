@extends('admin.layout.layout')

@section('content')
    <div class="container">
        {{-- create content form start --}}
        <div class="col-5 d-flex justify-content-center card ">
            <div class="card-header BG TEXT d-flex justify-content-center ">
                <h5 class="p-3">Edit Post</h5>
            </div>
            <div class="card-body">
                <form action="{{route('editPostProcess')}}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="postId" value="{{$data->post_id}}">
                    <input type="hidden" name="oldPhoto" value="{{$data->image}}">
                    <div class="div">
                        <h6>Title:</h6> <input type="text" name="title" value="{{ old('title',$data->title) }}" class="form-control "id="">
                        @error('title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <img src="{{asset('postImage/'.$data->image)}}" id="imageId" alt="Image preview" width="400px" class="mx-3 my-3 img-thumbnail">
                        <input type="file" name="image" class="form-control" onchange="loadfile(event)" >
                        @error('image')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <select name="categoryID" id="" class="form-control mt-2 ">
                            <option value="">Choose Category</option>
                            @foreach ($categorytitle as $item)
                                <option value="{{ $item->category_id }}" @if($item->category_id == $data->category_id) selected @endif>{{ $item->title }}</option>
                            @endforeach
                        </select>
                        @error('categoryID')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <h6 class="mt-3">Description:</h6>
                        <textarea name="description" value="" class="form-control " cols="30" rows="5" id="">{{ old('description',$data->description) }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <input type="submit" value="Update Post" class="btn btn-primary mt-2">
                    </div>
                </form>
            </div>
        </div>
        {{-- create content form end --}}
    </div>
@endsection
@section('script')
    <script>
        function loadfile(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('imageId');
                output.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
