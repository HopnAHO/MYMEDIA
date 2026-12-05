<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use function PHPSTORM_META\type;

class ListController extends Controller
{
    public function adminListPage()
    {
        // dd(request('searchKey'));
        $data = User::select('*')
            ->when(request('searchKey'), function ($query) {
                $query->where('name', 'like', '%' . request('searchKey') . '%')
                    ->orWhere('email', 'like', '%' . request('searchKey') . '%')
                    ->orWhere('address', 'like', '%' . request('searchKey') . '%')
                    ->orWhere('gender', 'like', '%' . request('searchKey') . '%');
            })
            ->paginate('10');
        return view('admin.adminList.index', compact('data'));
    }

    public function deleteAdmin(Request $request){
        if (Auth::user()->id == $request->userId) {
            return back()->with(['warning' => 'Can not remove yourself!']);
        } else {
            if (Auth::user()->email == 'superadmin@gmail.com') {
                User::where('id', $request->userId)->delete();
                return back()->with(['successDelete' => 'Successful Delete!']);
                // dd('correct');
            } else {
                return back()->with(['warningMessage' => 'Super Admin only can remove from list!']);
                // dd('incorrect');
            };
        }
    }
}
