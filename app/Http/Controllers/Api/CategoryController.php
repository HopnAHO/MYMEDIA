<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Content;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function category(){
        $data = Category::select('category_id','title')->get();

        return response()->json([
            'category' => $data,
        ]);
    }

    //serch
    public function categorySearch(Request $request){
        $data = Content::where('category_id',$request->categoryId)->get();

        return response()->json([
            'result' => $data,
        ]);
    }
}
