<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ResumeController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\SocialLinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/blogs', [BlogController::class, 'archive'])->name('blogs');
Route::get('/blogs/{blog}', [BlogController::class, 'show'])->whereNumber('blog')->name('blogs.show');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->whereNumber('project')->name('projects.show');
Route::get('/resume', [ResumeController::class, 'show'])->name('resume');
Route::get('/cv', [ResumeController::class, 'cv'])->name('cv');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:4,1')->name('contact');

Route::middleware('auth')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/about', [AboutController::class, 'edit'])->name('about.edit');
    Route::patch('/about', [AboutController::class, 'update'])->name('about.update');
    Route::get('/dashboard/resume', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::patch('/dashboard/resume', [ResumeController::class, 'update'])->name('resume.update');
    Route::get('/dashboard/social-links', [SocialLinkController::class, 'edit'])->name('social.edit');
    Route::patch('/dashboard/social-links', [SocialLinkController::class, 'update'])->name('social.update');
    Route::patch('/dashboard/profile', [ProfileController::class, 'update'])->name('profile');
    Route::delete('/dashboard/messages/{message}', [ContactController::class, 'destroy'])->name('messages.delete');

    Route::prefix('dashboard/content')->group(function () {
        Route::resource('skills', SkillController::class)->except('show')->parameters(['skills' => 'skill']);
        Route::resource('projects', ProjectController::class)->except('show')->parameters(['projects' => 'project']);
        Route::resource('blogs', BlogController::class)->except('show')->parameters(['blogs' => 'blog']);
        Route::resource('experience', ExperienceController::class)->except('show')->parameters(['experience' => 'experience']);
        Route::resource('certifications', CertificationController::class)->except('show')->parameters(['certifications' => 'certification']);
        Route::resource('education', EducationController::class)->except('show')->parameters(['education' => 'education']);
    });
});
