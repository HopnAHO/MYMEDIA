@extends('admin.layout.master')

@section('content')
<div class="col-8 offset-3 mt-5">
    <div class="col-md-9">
      <div class="card">
        <div class="card-header p-2">
          <legend class="text-center">Password Change</legend>
        </div>
        <div class="card-body">
          <div class="tab-content">
            <div class="active tab-pane" id="activity">
              <form class="form-horizontal" action="" method="POST">

                <div class="form-group row">

                  <div class="col-sm-10">
                    Old Password:<input type="text" class="form-control " name="oldPassword" value=""placeholder="Old Password...">

                </div>
                </div>
                <div class="form-group row">

                    <div class="col-sm-10">
                      NewPassword:<input type="text" class="form-control" name="newPassword" value=""placeholder="New Password">

                  </div>
                  </div>
                  <div class="form-group row">

                    <div class="col-sm-10">
                      Confirm Password:<input type="text" class="form-control " name="confirmPassword" value=""placeholder="Confirm Password">

                  </div>
                  </div>
                <div class="form-group row">
                  <div class="offset-sm-2 col-sm-10">
                    <button type="submit" class="btn bg-dark text-white">Change Password</button>
                  </div>
                </div>
              </form>

            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
