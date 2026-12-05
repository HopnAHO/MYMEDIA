<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function categoryPage(){
        $data = Category::select('*')
                        ->when(request('searchKey'),function($query){
                            $query->where('title','like','%'.request('searchKey').'%');
                        })
                        ->orderBy('created_at','desc')
                        ->paginate('10');
        return view('admin.category.index',compact('data'));
    }

    //set data to category table
    public function createCategory(Request $request){
        $this->checkValidate($request);
        $setData = $this->setData($request);
        Category::updateOrCreate($setData);
        return back();
    }

    //delet category
    public function deleteCategory($id){
        Category::where('category_id',$id)->delete();
        return back()->with(['deleteSucess'=>'Delete Successful!']);
    }

    //edit category page
    public function editCategory($id){
        $data = Category::where('category_id',$id)->first();
        return view('admin.category.edit',compact('data'));
    }

    //edit category process
    public function editCategoryProcess(Request $request){
        // dd($request->all());
        $this->checkValidate($request);
        $setdata = $this->setData($request);
        Category::where('category_id',$request->categoryId)->update($setdata);
        return to_route('categoryPage')->with(['updateSucess'=>'Update Successful!']);
    }

    //check validate
    private function checkValidate($request){
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);
    }

    //set data to db
    private function setData($request){
        return [
            'title' => $request->title,
            'description' => $request->description,
        ];
    }
}
