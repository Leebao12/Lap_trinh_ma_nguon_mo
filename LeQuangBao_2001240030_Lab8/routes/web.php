<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueryController;
Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class)
    ->except(['show']);

Route::get('/students', [StudentController::class, 'index']);

Route::get('/profiles', [ProfileController::class, 'index']);

Route::get('/queries', [QueryController::class, 'index']);