<?php

use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CommentController;
use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use Clockwork\Support\Doctrine\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [BlogController::class,'index']);

Route::get('/blogs/{blog:slug}', [BlogController::class,'show'])->where('blog','[A-z\d\-_]+');

Route::get('/register',[AuthController::class,'create'])->Middleware('guest');
Route::post('/register',[AuthController::class,'store'])->Middleware('guest');
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');
Route::get('/login',[AuthController::class,'login'])->Middleware('guest');
Route::post('/login',[AuthController::class,'post_login'])->middleware('guest');
Route::post("/blogs/{blog:slug}/comments",[CommentController::class,'store']);
Route::post("/blogs/{blog:slug}/subscribtion",[BlogController::class,'subscribtionHandler']);



Route::middleware('can:admin')->group(function (){
Route::get('/admin/blogs',[AdminBlogController::class,'index' ]);
Route::get('/admin/blogs/create',[AdminBlogController::class, 
'create']);
Route::post('admin/blogs/store',[AdminBlogController::class,'store']);
Route::delete('/admin/blogs/{blog:slug}/delete',[AdminBlogController::class, 'destroy']);
Route::get('/admin/blogs/{blog:slug}/edit',[AdminBlogController::class, 'edit']);
Route::patch('/admin/blogs/{blog:slug}/update',[AdminBlogController::class, 'update']);

Route::get('/admin/categories',[AdminCategoryController::class,'index' ]);
Route::get('/admin/categories/create',[AdminCategoryController::class, 
'create']);
Route::post('admin/categories/store',[AdminCategoryController::class,'store']);
Route::delete('/admin/categories/{category:slug}/delete',[AdminCategoryController::class, 'destroy']);
Route::get('/admin/categories/{category:slug}/edit',[AdminCategoryController::class, 'edit']);
Route::patch('/admin/categories/{category:slug}/update',[AdminCategoryController::class, 'update']);
});