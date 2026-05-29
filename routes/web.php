<?php

use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JopController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TageController;

Route::get('/', [IndexController::class, 'index']);
Route::get('/contact', [IndexController::class, 'contact']);
Route::get('/aboute', [IndexController::class, 'aboute']);
Route::get('/jop', [JopController::class, 'index']);
Route::get('/posts/create', [PostController::class, 'create']);
Route::get('/posts', [PostController::class, 'index']);
Route::get('/comments',[CommentController::class,'index']);
Route::get('/comments/create',[CommentController::class,'create']);
Route::get('/tages/create', [TageController::class, 'create']);
Route::get('/tages/meny', [TageController::class, 'testMemyToMeny']);
Route::get('/tages', [TageController::class, 'index']);
Route::get('/posts/{id}', [PostController::class, 'show']);
Route::get('/post/delete/{id}', [PostController::class, 'delete']);