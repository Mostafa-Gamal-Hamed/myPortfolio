<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

///// User side
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('blogs', function () {
    return view('pages/blog');
});

Route::get('resume', function () {
    return view('pages/resume');
});

// register
Route::get('/register', function () {
    return abort(404);
})->name('register');


///// Admin side
Route::middleware(['auth'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // About
    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::patch('/about', [AboutController::class, 'update'])->name('about.update');
});

