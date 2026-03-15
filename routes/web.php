<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobSeekerProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Job Seeker Profile
    Route::get('/profile/create', [JobSeekerProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [JobSeekerProfileController::class, 'store'])->name('profile.store');
    Route::get('/profile/edit', [JobSeekerProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/update', [JobSeekerProfileController::class, 'update'])->name('profile.update');

    // Company Profile
    Route::get('/company/create', [CompanyController::class, 'create'])->name('company.create');
    Route::post('/company', [CompanyController::class, 'store'])->name('company.store');
    Route::get('/company/edit', [CompanyController::class, 'edit'])->name('company.edit');
    Route::patch('/company/update', [CompanyController::class, 'update'])->name('company.update');

    // Jobs
    Route::resource('jobs', JobController::class);
    Route::post('/jobs/{job}/save', [JobController::class, 'save'])->name('jobs.save');
    Route::delete('/jobs/{job}/unsave', [JobController::class, 'unsave'])->name('jobs.unsave');

    // Applications
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'apply'])->name('applications.apply');
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::patch('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('applications.updateStatus');

    // Admin
    Route::middleware('admin')->group(function () {
        Route::get('/admin/jobs', [AdminController::class, 'jobs'])->name('admin.jobs');
        Route::patch('/admin/jobs/{job}/approve', [AdminController::class, 'approveJob'])->name('admin.jobs.approve');
        Route::patch('/admin/jobs/{job}/reject', [AdminController::class, 'rejectJob'])->name('admin.jobs.reject');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::patch('/admin/users/{user}/suspend', [AdminController::class, 'suspendUser'])->name('admin.users.suspend');
    });

    // Profile (auth)
    Route::get('/user/profile', [ProfileController::class, 'edit'])->name('user.profile.edit');
    Route::patch('/user/profile', [ProfileController::class, 'update'])->name('user.profile.update');
    Route::delete('/user/profile', [ProfileController::class, 'destroy'])->name('user.profile.destroy');
});

require __DIR__.'/auth.php';
