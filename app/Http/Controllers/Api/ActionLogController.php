<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActionLog;
use Illuminate\Http\Request;

class ActionLogController extends Controller
{
    //action log process
    public function actionLogProcess(Request $request){
        $data = [
            'user_id' => $request->userId,
            'post_id' => $request->postId
        ];
        //$countAll = ActionLog::get();

        //logger($data);
        ActionLog::create($data);

        $countView = ActionLog::where('post_id',$request->postId)->count('actionLog_id');
        return response()->json([
            "result" => $countView,
        ]);
    }
}
