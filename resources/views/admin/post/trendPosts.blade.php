@extends('admin.layout.layout')

@section('content')
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Trend Post Table</h3>
            </div>
            <!-- /.card-header -->
            {{-- <div class="card-body "> --}}
            <table class="table ">
                <thead>
                    <tr>
                        <th>Post Id</th>
                        <th>Created Date</th>
                        <th>Title</th>
                        <th>Image</th>
                        <th>View count</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                        <tr>
                            <td>{{ $item->postId }}</td>
                            <td>{{$item->CreatedDate}}</td>
                            <td>{{ $item->title }}</td>
                            @if ($item->image == null)
                                <td><img src="{{ asset('MyImage/GImage.jpg') }}" width="100px" height="100px" class="rounded shadow-sm"
                                        alt=""></td>
                            @else
                                <td><img src="{{ asset('postImage/' . $item->image) }}" width="100px" height="100px"
                                        class="rounded shadow-sm" alt=""></td>
                            @endif
                            <td><i class="fas fa-eye"></i> {{ $item->post_count }}</td>
                            <td>
                                <a href="{{ route('detailPostPage', $item->postId) }}"
                                    class="btn btn-sm bg-dark text-white"><i class="fa-solid fa-file-lines"></i></a>

                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
            <div class="d-flex justify-content-center"> {{ $data->links() }}</div>
            {{-- </div> --}}
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
@endsection
