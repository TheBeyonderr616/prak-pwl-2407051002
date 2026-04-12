<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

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
    Route::get('/user', [UserManagementController::class, 'index'])->name('user');

    Route::middleware('role:dosen')->group(function () {
        Route::get('/user/create', [UserManagementController::class, 'create'])->name('user.create');
        Route::post('/user/store', [UserManagementController::class, 'store'])->name('user.store');
        Route::get('/user/edit/{id}', [UserManagementController::class, 'edit'])->name('user.edit');
        Route::patch('/user/update/{id}', [UserManagementController::class, 'update'])->name('user.update');
        Route::delete('/user/delete/{id}', [UserManagementController::class, 'delete'])->name('user.delete');
    });
});

require __DIR__.'/auth.php';