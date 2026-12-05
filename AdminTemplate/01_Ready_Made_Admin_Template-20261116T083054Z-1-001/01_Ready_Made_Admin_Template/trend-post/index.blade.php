@extends('admin.layout.master')
 @section('content')
 <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Trend Post Table</h3>

        <div class="card-tools">
          <div class="input-group input-group-sm" style="width: 150px;">
            <input type="text" name="table_search" class="form-control float-right" placeholder="Search">

            <div class="input-group-append">
              <button type="submit" class="btn btn-default">
                <i class="fas fa-search"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
      <!-- /.card-header -->
      <div class="card-body table-responsive p-0">
        <table class="table table-hover text-nowrap text-center">
          <thead>
            <tr>
              <th>Post Id</th>
              <th>Title</th>
              <th>Image</th>
              <th>View count</th>
              <th></th>
            </tr>
          </thead>
          <tbody>


            <tr>
                <td>{{ $item['id'] }}</td>
                <td>{{ $item['title'] }}</td>
                <td><img width="100px" class="rounded shadow-sm"
                    alt=""></td>
                <td><i class="fas fa-eye"></i></td>
                <td>
                    <a href="" class="btn btn-sm bg-dark text-white"><i class="fa-solid fa-file-lines"></i></a>

                </td>
              </tr>
            @endforeach

          </tbody>

        </table>
        {{-- <div class="d-flex justify-content-center"> {{ $posts->links()}}</div> --}}
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
 @endsection
