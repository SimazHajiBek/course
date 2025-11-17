<?php

use App\Http\Controllers\TeacherController;
use App\Http\Controllers\Auth\TeacherAuthController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\Teacher;


Route::get('teacher/register', [TeacherAuthController::class, 'showRegisterForm'])
    ->name('teacher.register');

Route::post('teacher/register', [TeacherAuthController::class, 'register'])
    ->name('teacher.register.submit');


Route::get('teacher/login', [TeacherAuthController::class, 'showLoginForm'])
    ->name('teacher.login');

Route::post('teacher/login', [TeacherAuthController::class, 'login'])
    ->name('teacher.login.submit');

Route::post('teacher/logout', [TeacherAuthController::class, 'logout'])
    ->name('teacher.logout');


Route::group(['middleware' => 'auth:teacher', 'prefix' => 'teacher'], function () {
    Route::get('dashboard', [TeacherController::class, 'profile'])->name('teacher.dashboard');

    Route::get('courses', [TeacherController::class, 'showCourses'])->name('teacher.courses');
    Route::get('courses/create', [TeacherController::class, 'showCreateForm'])
        ->name('teacher.course.create');

    Route::post('courses', [TeacherController::class, 'createCourse'])
        ->name('teacher.course.store');

    Route::get('courses/{course_id}/students', [TeacherController::class, 'students'])
        ->name('teacher.courses.students');
});
