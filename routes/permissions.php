<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PermissionController;

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/permissions', [PermissionController::class, 'index'])->name('admin.permissions');
    Route::post('/admin/permissions/store', [PermissionController::class, 'store'])->name('admin.permissions.store');
    Route::get('/admin/permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('admin.permissions.edit');
    Route::delete('/admin/permissions/{permission}/delete', [PermissionController::class, 'destroy'])->name('admin.permissions.delete');
    Route::put('/admin/permissions/{permission}/update', [PermissionController::class, 'update'])->name('admin.permissions.update');
});
