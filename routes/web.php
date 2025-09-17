<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PostController;



// Route::get('/', function () {
//     return view('welcome');
// });


// Home page (public)
Route::get('/', [DashboardController::class, 'index'])->name('home');

// Dashboard (public now)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//login
Route::post('/login', [AuthenticatedSessionController::class, 'store'])
    ->name('login');

//profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/contact', 'contact')->name('contact');

//single post
route::get('/post/{post}',[PostController::class ,'show'])->name('post');

     

       


// Load other route files
require __DIR__.'/admin.php';
require __DIR__.'/posts.php';
require __DIR__.'/users.php';
require __DIR__.'/roles.php';
require __DIR__.'/permissions.php';
require __DIR__.'/auth.php';
