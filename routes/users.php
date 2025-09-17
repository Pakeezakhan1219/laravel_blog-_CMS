<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// Routes for all authenticated users
Route::middleware('auth')->group(function () {
    Route::get('admin/user/{user}/profile', [UserController::class, 'show'])->name('user.profile');
    Route::put('admin/user/{user}/update', [UserController::class, 'update'])->name('user.masla.update');
    Route::delete('/admin/user/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});

// Admin-only user management
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/user', [UserController::class, 'index'])->name('admin.users.index');
    Route::put('/admin/role/{user}/attach', [UserController::class, 'attach'])->name('user.role.attach');
    Route::put('admin/dettach/{user}/role', [UserController::class, 'dettach'])->name('user.role.dettach');
});
