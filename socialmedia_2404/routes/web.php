<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use GuzzleHttp\Middleware;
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

Route::get('/',[PostController::class, 'index'])->name('home');
Route::view('/login', 'auth.login');
Route::view('/register','auth.register');
Route::view('/verification', 'auth.checkemail')->name('checkmail');
Route::get('/verification/{token}', [AuthController::class,'verification']);

Route::get('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::post('/register',[AuthController::class, 'register'])->name('register');

Route::resource('/posts',PostController::class);
Route::resource('/users',UserController::class)->except(['index'])->middleware('auth');
Route::get('/users',[UserController::class, 'index'])->can('isAdmin')->name('users.index');
Route::post('/like/{post}', [LikeController::class,'like'])->middleware('auth')->name('like');
Route::post('/follow/{user}', [FollowController::class,'follow'])->middleware('auth')->name('follow');

Route::post('/getuser', [UserController::class, 'getUser'])->middleware('auth')->name('getuser');
Route::get('/followed',[FollowController::class,'index'])->middleware('auth')->name('followed');

Route::resource('/comments',CommentController::class)->middleware('auth');

Route::get('/user/pdf',[PdfController::class,'download'])->middleware('auth')->name('pdf');
