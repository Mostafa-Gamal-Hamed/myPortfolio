<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blogs', [HomeController::class, 'blogs'])->name('blogs');
Route::get('/resume', [HomeController::class, 'resume'])->name('resume');
Route::get('/cv', [HomeController::class, 'cv'])->name('cv');
Route::post('/contact', [HomeController::class, 'contact'])->middleware('throttle:4,1')->name('contact');
Route::get('/{section}/{id}', [HomeController::class, 'show'])
    ->whereIn('section', ['projects', 'blogs'])->whereNumber('id')->name('detail');

Route::middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::patch('/about', [AboutController::class, 'update'])->name('about.update');
    Route::get('/dashboard/resume', [DashboardController::class, 'resume'])->name('resume.edit');
    Route::patch('/dashboard/resume', [DashboardController::class, 'replaceResume'])->name('resume.update');
    Route::get('/dashboard/social-links', [DashboardController::class, 'social'])->name('social.edit');
    Route::patch('/dashboard/social-links', [DashboardController::class, 'updateSocial'])->name('social.update');
    Route::patch('/dashboard/profile', [DashboardController::class, 'profile'])->name('profile');
    Route::delete('/dashboard/messages/{id}', [DashboardController::class, 'removeMessage'])->name('messages.delete');
    Route::controller(DashboardController::class)->prefix('dashboard/content/{section}')->group(function () {
        Route::get('/', 'index')->name('list');
        Route::get('/create', 'form')->name('create');
        Route::post('/', 'save')->name('store');
        Route::get('/{id}/edit', 'form')->whereNumber('id')->name('edit');
        Route::patch('/{id}', 'save')->whereNumber('id')->name('update');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('delete');
    });
});
