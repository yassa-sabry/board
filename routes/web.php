<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JopController;
use App\Http\Controllers\IndexController;

Route::get('/', [IndexController::class, 'index']);
Route::get('/contact', [IndexController::class, 'contact']);
Route::get('/aboute', [IndexController::class, 'aboute']);
Route::get('/jop', [JopController::class, 'index']);