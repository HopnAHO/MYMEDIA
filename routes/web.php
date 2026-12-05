<?php

use App\Http\Controllers\Admin\ActionLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ListController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard',[ProfileController::class,'dashboardPage'])->name('dashboard');
    Route::get('/profile',[ProfileController::class,'profilePage'])->name('profilePage');
    Route::get('/editProfile',[ProfileController::class,'editProfilePage'])->name('editProfilePage');
    Route::get('/changePassword',[ProfileController::class,'changePasswordPage'])->name('changePasswordPage');
    Route::post('/profileEdit',[ProfileController::class,'profileEdit'])->name('profileEdit');
    Route::post('/changePassword',[ProfileController::class,'changePassword'])->name('changePassword');

    Route::get('/adminList/{search?}',[ListController::class,'adminListPage'])->name('adminListPage');
    Route::post('/deleteAdmin',[ListController::class,'deleteAdmin'])->name('deleteAdmin');

    Route::get('/category/{search?}',[CategoryController::class,'categoryPage'])->name('categoryPage');
    Route::post('/createCategory',[CategoryController::class,'createCategory'])->name('createCategory');
    Route::get('/deleteCategory/{id}',[CategoryController::class,'deleteCategory'])->name('deleteCategory');
    Route::get('/editCategory/{id}',[CategoryController::class,'editCategory'])->name('editCategory');
    Route::post('/editCategoryProcess',[CategoryController::class,'editCategoryProcess'])->name('editCategoryProcess');

    Route::get('/posts',[PostController::class,'postPage'])->name('postPage');
    Route::post('/create',[PostController::class,'createPost'])->name('createPost');
    Route::get('/detailPosts/{id?}',[PostController::class,'detailPostPage'])->name('detailPostPage');
    Route::get('/editPost/{id}',[PostController::class,'editPostPage'])->name('editPostPage');
    Route::post('/editPostProcess',[PostController::class,'editPostProcess'])->name('editPostProcess');
    Route::get('/deletePost/{id}',[PostController::class,'deletePost'])->name('deletePost');

    Route::get('/trendPost',[ActionLogController::class,'trendPostPage'])->name('trendPostPage');


});

