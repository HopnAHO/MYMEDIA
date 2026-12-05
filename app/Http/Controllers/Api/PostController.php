<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Content;
use Illuminate\Http\Request;

class PostController extends Controller
{
    //get post
    public function allPost(){
        $post = Content::get();

        return response()->json([
            'post' => $post,
        ]);
    }

    //search
    public function search(Request $request){
        $data = Content::where('title','like','%'.$request->key.'%')->get();
        return response()->json([
            "result" => $data,
        ]);
    }

    //detail post
    public function detailPost(Request $request){
        $data = Content::where('post_id',$request->detailId)->first();

        return response()->json([
            'details' => $data,
        ]);
    }
}
