<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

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
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('articles', ArticleController::class)->only([
        'create', 'store', 'edit', 'update', 'destroy'
    ]);
});
Route::resource('articles', ArticleController::class)->only(['index', 'show']); 
Route::post('/webhook/payment-notify', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'status' => 'success',
        'message' => 'Nhận Webhook thành công'
    ]);
});
require __DIR__.'/auth.php';
Route::prefix('admin')
    ->middleware(['auth', 'can:admin'])
    ->group(function () {
        Route::get('/articles', [ArticleController::class, 'index'])
            ->name('admin.articles.index');
    });