<?php

use App\Http\Controllers\Api\ActionLogController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::post('user/login',[AuthController::class,'userLogin']);
Route::post('user/register',[AuthController::class,'register']);

Route::get('category',[AuthController::class,'category'])->middleware('auth:sanctum');

Route::get('allPost',[PostController::class,'allPost']);

//search by post title
Route::post('post/search',[PostController::class,'search']);

//post detail
Route::post('post/detail',[PostController::class,'detailPost']);

Route::get('allCategory',[CategoryController::class,'category']);
Route::post('category/search',[CategoryController::class,'categorySearch']);

//acton log
Route::post('actionLog/process',[ActionLogController::class,'actionLogProcess']);
