<?php

use App\Http\Controllers\AbouteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JopController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TageController;

Route::get('/', IndexController::class);
Route::get('/contact', ContactController::class);
Route::get('/aboute', AbouteCOntroller::class);
Route::get('/jop', [JopController::class, 'index']);



Route::resource('tage',TageController::class);
Route::get('/signup',[AuthController::class,'showSignForm']);
Route::get('/login',[AuthController::class,'showLoginForm']);
Route::post('/signup',[AuthController::class,'signUp'])->name('signup');
Route::post('/login',[AuthController::class,'login'])->name('login');
Route::delete('/logout',[AuthController::class,'logout'])->name('logout');
Route::middleware('auth')->group(function(){

   // viewer editor admin 
   Route::middleware('role:viewer,editor,admin')->group(function(){
        Route::get('/blog/{id}',[PostController::class,'show']);
        Route::get('/blog',[PostController::class,'index']);
        Route::resource('comment',CommentController::class);
   });

      //  editor admin 
    Route::middleware('role:editor,admin')->group(function(){
            Route::get('/blog/{id}/edit',[PostController::class,'edit']);
            Route::put('/blog/{id}',[PostController::class,'update']);
    });

      // admin 
    Route::middleware('role:admin')->group(function(){
        Route::get('/blog/create',[PostController::class,'create']);
        Route::post('/blog',[PostController::class,'store']);
        Route::delete('/blog/{id}',[PostController::class,'destroy']);
    });


  
    Route::resource('comment',CommentController::class);
});
