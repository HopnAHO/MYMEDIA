<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Content;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function dashboardPage(){
        $adminData = User::where('role',null)->count('id');
        $userData = User::where('role','user')->count('id');
        $category = Category::count('category_id');
        $post = Content::count('post_id');
        return view('admin.home.myDashboard',compact('userData','category','post','adminData'));
    }

    public function profilePage(){
        $user = User::select('id','name','email','phone','address','gender','image')
                    ->where('id',Auth::user()->id)
                    ->first();
        return view('admin.myProfile.profile',compact('user'));
    }

    public function editProfilePage(){
        $user = User::select('id','name','email','phone','address','gender','image')
                    ->where('id',Auth::user()->id)
                    ->first();
        return view('admin.myProfile.editProfile',compact('user'));
    }

    //profile edit process
    public function profileEdit(Request $request){
        // dd($request->all());
        $userData = $this->userDataUpdate($request);
        $this->validateData($request);
        User::where('id',Auth::user()->id)->update($userData);
        return to_route('profilePage')->with(['updateSession'=>'update Process Successrul!']);
    }

    public function changePasswordPage(){
        return view('admin.myProfile.changePassword');
    }

    //change password process
    public function changePassword(Request $request){
        // dd($request->all());
        $this->validatePassword($request);
        $newPass = Hash::make($request->newPass);
        $dbData = User::where('id',Auth::user()->id)->first();
        $dbOldPass = $dbData->password;

        if (Hash::check($request->oldPass, $dbOldPass)) {
            User::where('id',Auth::user()->id)->update([
                'password' => $newPass,
            ]);
        }
        return to_route('profilePage')->with(['updateSession'=>'Update Process Successrul!']);
    }

    private function userDataUpdate($request){
        return [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'gender' => $request->gender,
        ];
    }
    private function validateData($request){
        $request->validate([
            'name' => 'required',
            'email'=>'required|unique:users,email,'.Auth::user()->id,
            'phone' => 'required',
            'address' => 'required',
            'gender' => 'required',
        ]);
    }

    private function validatePassword($request){
        $request->validate([
            'oldPass' => 'required',
            'newPass' => 'required|min:8',
            'confirmPass' => 'required|same:newPass',
        ],[
            'confirmPass.same' => 'Comfirm password is must be same New Password',
        ]);
    }

}
