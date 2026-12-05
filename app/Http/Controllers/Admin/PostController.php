<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use App\Models\Category;
use App\Models\Content;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function postPage(){
        $categorytitle = Category::select('category_id','title')->orderBy('created_at','desc')->get();
        $contentData = Content::select('*')
                                ->when(request('searchKey'),function($query){
                                    $query->where('title','like','%'.request('searchKey').'%');
                                })
                                ->orderBy('created_at','desc')
                                ->paginate('6');
        return view('admin.post.posts',compact('categorytitle','contentData'));
    }

    //create post
    public function createPost(Request $request){
        // dd($request->all());
        $this->checkPostValidate($request);
        $data = $this->createDbData($request);

        if($request->hasFile('image')){
            $img = uniqid().$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path().'/postImage/',$img);
            $data['image'] = $img;
        }

        Content::create($data);
        return back()->with(['successCreate' => 'Successful create post!']);
    }

    //posts detail page
    public function detailPostPage($id){
       $data = Content::select('contents.*','categories.title as category_title')
                ->where('post_id',$id)
                ->leftJoin('categories','categories.category_id','contents.category_id')
                ->first();
        $viewData = ActionLog::where('post_id',$id)->count('actionLog_id');
        // dd($data->toArray());
        return view('admin.post.detail',compact('data','viewData'));
    }

    //edit post page
    public function editPostPage($id){
        $categorytitle = Category::select('category_id','title')->orderBy('created_at','desc')->get();
        $data =  Content::where('post_id',$id)->first();
        // dd($data->toArray());
        return view('admin.post.edit',compact('categorytitle','data'));
    }

    //edit post process
    public function editPostProcess(Request $request){
        // dd($request->toArray());
        $this->updatePostValidate($request);
        $data = $this->createDbData($request);

        if($request->hasFile('image') != null){
            if(file_exists(public_path('postImage/'.$request->oldPhoto))){
                unlink(public_path('postImage/'.$request->oldPhoto));
            }

            $img = $request->file('image');
            $uniImg = uniqid().$img->getClientOriginalName();
            $img->move(public_path().'/postImage/',$uniImg);
            $data['image'] = $uniImg;

            Content::where('post_id',$request->postId)->update($data);

        }else{
            Content::where('post_id',$request->postId)->update($data);
        }
        return redirect()->route('detailPostPage',['id'=>$request->postId])->with(['successUpdate' => 'Successful update post!']);
    }

    //delete post
    public function deletePost($id){
        // dd($id,$img);
        $delContent = Content::where('post_id',$id)->first();
        if(file_exists(public_path('postImage/'.$delContent->image))){
            unlink(public_path('postImage/'.$delContent->image));
        }
         Content::where('post_id',$id)->delete();
         return to_route('postPage')->with(['successDelete' => 'Successful delete post!']);
    }

    public function trendPostPage(){
        return view('admin.post.trendPosts');
    }

    //check validate from create post
    private function checkPostValidate($request){
        $request->validate([
            'title'=> 'required|max:200',
            'image' => 'required|mimes:png,jpg,jpeg|file',
            'description' => 'required',
            'categoryID' => 'required',
        ]);
    }

    //check validate from update post
    private function updatePostValidate($request){
        $request->validate([
            'title'=> 'required|max:200',
            'description' => 'required',
            'categoryID' => 'required',
        ]);
    }
    //create data to db
    private function createDbData($request){
        return [
            'title' => $request->title,
            'category_id' => $request->categoryID,
            'description' => $request->description,
        ];
    }
}
