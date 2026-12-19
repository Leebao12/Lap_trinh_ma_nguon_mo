<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Bài 3: Middleware Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['web', 'auth', 'admin'])
    ->group(function () {
        Route::resource('articles', ArticleController::class);
    });

// Bài 3: Throttle
Route::middleware(['throttle:60,1'])->group(function () {
    Route::get('/public-info', fn() => ['status' => 'ok']);
});

// Bài 4: Các thao tác yêu cầu đăng nhập
Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class)
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
});

Route::resource('articles', ArticleController::class)
    ->only(['index', 'show']);

require __DIR__.'/auth.php';