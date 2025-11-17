<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentAuthController;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Student;

// STUDENT REGISTER
Route::get('student/register', [StudentAuthController::class, 'showRegisterForm'])
    ->name('student.register');

Route::post('student/register', [StudentAuthController::class, 'register'])
    ->name('student.register.submit');


// Student login
Route::get('student/login', [StudentAuthController::class, 'showLoginForm'])
    ->name('student.login');

Route::post('student/login', [StudentAuthController::class, 'login'])
    ->name('student.login.submit');

Route::post('student/logout', [StudentAuthController::class, 'logout'])
    ->name('student.logout');


Route::group(['middleware' => 'auth:student', 'prefix' => 'student'], function () {
    Route::get('dashboard', [StudentController::class, 'profile'])->name('student.dashboard');

    Route::get('courses/{id}', [StudentController::class, 'showCourses'])->name('student.courses');

    Route::post('courses/{course_id}/enroll', [StudentController::class, 'enrollCourses'])->name('student.courses.enroll');
});
