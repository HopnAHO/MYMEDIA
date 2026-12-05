<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ActionLogController extends Controller
{
    public function trendPostPage(){
        $data = ActionLog::select('action_logs.*','contents.title','contents.image','contents.post_id as postId','contents.created_at as CreatedDate',
                                DB::raw('COUNT(action_logs.post_id) as post_count'))
                ->leftJoin('contents','contents.post_id','action_logs.post_id')
                ->groupBy('action_logs.post_id')
                ->orderBy('post_count','desc')
                ->paginate(5);
        return view('admin.post.trendPosts',compact('data'));
    }
}
