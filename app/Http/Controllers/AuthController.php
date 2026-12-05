<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function userLogin(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (isset($user)) {
            if (Hash::check($request->password, $user->password)) {
                return response()->json([
                    'user' => $user,
                    'token' => $user->createToken(time())->plainTextToken,
                ]);
            } else {
                return response()->json([
                    'user' => null,
                    'token' => null,
                ]);
            }
        } else {
            return response()->json([
                'user' => null,
                'token' => null,
            ]);
        }
    }

    //register
    public function register(Request $request){
        $exictEmail = User::where('email',$request->email)->exists();
        //logger($exictEmail);
        if($exictEmail == ''){
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'user'
            ];
            // logger($data);
            User::create($data);
            $newUser = User::where('email',$request->email)->first();

            return response()->json([
                'user' => $newUser,
                'token' => $newUser->createToken(time())->plainTextToken,
            ]);
        }else{
            return response()->json([
                'user' => null,
                'token' => null,
            ]);
        }

    }

    //get category
    public function category(){
        $category = Category::get();

        return response()->json([
            'category' => $category,
        ]);
    }
}
