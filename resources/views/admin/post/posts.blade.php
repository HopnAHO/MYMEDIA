@extends('admin.layout.layout')

@section('content')
    <div class="col">
        {{-- create content form start --}}
        <div class="row">
            <div class="col-4 ">
                <form action="{{ route('createPost') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="div">
                        <h6>Title:</h6> <input type="text" name="title" value="{{ old('title') }}" class="form-control "
                            id="">
                        @error('title')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <img src="" id="imageId" alt="Image preview" width="400px"
                            class="mx-3 my-3 img-thumbnail">
                        <input type="file" name="image" class="form-control" onchange="loadfile(event)"
                            accept="image/*">
                        @error('image')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <select name="categoryID" id="" class="form-control mt-2 ">
                            <option value="">Choose Category</option>
                            @foreach ($categorytitle as $item)
                                <option value="{{ $item->category_id }}">{{ $item->title }}</option>
                            @endforeach
                        </select>
                        @error('categoryID')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <h6 class="mt-3">Description:</h6>
                        <textarea name="description" value="" class="form-control " cols="30" rows="5" id="">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror

                        <input type="submit" value="Create Post" class="btn btn-primary mt-2">
                    </div>
                </form>
                @if (Session::has('successCreate'))
                    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                        <strong>{{ Session::get('successCreate') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
            {{-- create content form end --}}

            {{-- content start --}}
            <div class="col-lg-8 col-md-6 mt-2">
                @if (Session::has('successDelete'))
                    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                        <strong>{{ Session::get('successDelete') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="card">
                    <div class="card-header BG TEXT">
                        <h3 class="card-title">Posts</h3>

                        <div class="card-tools">
                            <form action="{{ route('postPage') }}" method="get">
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
                                <a href="{{ route('postPage') }}" class="btn btn-outline-success"><i
                                        class="fa-solid fa-rotate me-3"></i>All</a>
                            </div>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body d-flex justify-content-center p-0 row">
                        @if (count($contentData) == 0)
                            <h3 class="BG TEXT">There is no Post</h3>
                        @else
                            @foreach ($contentData as $item)
                                <div class="card col-4 mx-3 my-3" style="width: 18rem;">
                                    <a href="{{route('detailPostPage',['id'=> $item->post_id])}}">
                                        <img src="{{ asset('postImage/' . $item->image) }}" class="card-img-top img-fluid mt-3"
                                            alt="..." >
                                    </a>
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $item->title }}</h5>
                                        <p class="card-text">{{ Str::limit($item->description, '50', ' .....') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                    <!-- /.card-body -->
                </div>
                <div class="mt-3 d-flex justify-content-center mb-5">{{ $contentData->links() }}</div>
                <!-- /.card -->
            </div>
            {{-- content end --}}
        </div>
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
