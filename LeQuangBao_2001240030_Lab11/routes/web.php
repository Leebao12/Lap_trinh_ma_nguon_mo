<?php
use App\Http\Controllers\TinTucController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TinTucAdminController;
use App\Http\Controllers\Admin\DanhMucController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/tin', [TinTucController::class, 'index'])
    ->name('tin.index');

Route::get('/tin/{slug}', [TinTucController::class, 'show'])
    ->name('tin.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', fn() => redirect()->route('admin.dashboard'))
        ->name('home');

    Route::get('/dashboard', [
        \App\Http\Controllers\Admin\DashboardController::class, 'index'
    ])->name('dashboard');

    Route::resource('tin', TinTucAdminController::class);

    Route::resource('danhmuc', DanhMucController::class);

    Route::post('tin/{id}/restore', [
        TinTucAdminController::class, 'restore'
    ])->name('tin.restore');

    Route::delete('tin/{id}/force', [
        TinTucAdminController::class, 'forceDelete'
    ])->name('tin.force-delete');

    Route::delete('tin/gallery/{id}', [
        TinTucAdminController::class, 'deleteGalleryImage'
    ])->name('tin.gallery.delete');
});

require __DIR__.'/auth.php';
