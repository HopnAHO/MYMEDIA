@extends('admin.layout.master')

@section('content')
<div class="col">
    <div class="row">
        <div class="col-4 ">
            <form action="" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="div">
                    Title: <input type="text" name="title" value="" class="form-control " id="">

                    <img width="200px" class="rounded shadow-sm mt-2 img-thumbnail"  id="output">
                    <input type="file" name="image" class="form-control" onchange="loadFile()">


                    <select name="categoryID" id="" class="form-control mt-2 "></select>

                    Description <textarea name="description" value="" class="form-control " cols="30" rows="5" id=""></textarea>

                    <input type="submit" value="Update Post" class="btn btn-primary mt-2">
                </div>
            </form>
        </div>
        <div class="col-lg-8 col-md-6 mt-2">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Category Table</h3>

                <div class="card-tools">
                  <form action="" method="">
                    @csrf
                    <div class="input-group input-group-sm" style="width: 150px;">
                        <input type="text" name="categorySearch" class="form-control float-right" placeholder="Search by Title">

                        <div class="input-group-append">
                          <button type="submit" class="btn btn-default">
                            <i class="fas fa-search"></i>
                          </button>
                        </div>
                      </div>
                  </form>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap text-center">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Title</th>
                      <th>Description</th>
                      <th>Image</th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>


                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><img width="100px" class="rounded shadow-sm"
                             alt=""></td>
                        <td></td>
                        <td>
                            <a href="" class="btn btn-sm bg-dark text-white"><i class="fas fa-edit"></i></a>
                            <a href="" class="btn btn-sm bg-danger text-white"><i class="fas fa-trash-alt"></i></a>
                        </td>
                      </tr>



                    </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
    </div>
</div>
@endsection
