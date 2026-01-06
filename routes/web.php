<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/courses', [AdminController::class, 'courses'])->name('admin.courses');
Route::get('/admin/instructors', [AdminController::class, 'instructors'])->name('admin.instructors');
Route::get('/admin/students', [AdminController::class, 'students'])->name('admin.students');
Route::get('/admin/enrollments', [AdminController::class, 'enrollments'])->name('admin.enrollments');
Route::get('/admin/certificates', [AdminController::class, 'certificates'])->name('admin.certificates');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');