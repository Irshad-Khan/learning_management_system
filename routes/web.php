<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Instructor\InstructorController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Frontend\FrontendController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');

Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/instructor', [InstructorController::class, 'index'])->name('instructor.index');
Route::get('/student', [StudentController::class, 'index'])->name('student.index');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('show.login.form');
Route::post('/login', [LoginController::class, 'login'])->name('user.login');
Route::get('/logout', [LoginController::class, 'logout'])->name('user.logout');
Route::post('/register', [RegisterController::class, 'register'])->name('user.register');
Route::get('/reload-captcha', [LoginController::class, 'reloadCaptcha'])->name('reload.captcha');
