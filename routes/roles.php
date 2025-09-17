<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/roles', [RoleController::class, 'index'])->name('admin.roles');
    Route::post('/admin/roles/store', [RoleController::class, 'store'])->name('admin.roles.store');
    Route::delete('/admin/roles/{role}/delete', [RoleController::class, 'destroy'])->name('admin.roles.delete');
    Route::get('/admin/roles/{role}/edit', [RoleController::class, 'edit'])->name('admin.roles.edit');
    Route::put('/admin/roles/{role}/update', [RoleController::class, 'update'])->name('admin.roles.update');
    Route::put('/admin/permissions/{role}/attach', [RoleController::class, 'attach'])->name('role.permission.attach');
    Route::put('/admin/permissions/{role}/detach', [RoleController::class, 'detach'])->name('role.permission.detach');
});
