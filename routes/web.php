<?php

use App\Http\Controllers\RelationsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\CustomAuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Models\User;

Route::group([
    'prefix' => LaravelLocalization::setLocale(),
    'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
], function () {
    Route::get('home', [HomeController::class, 'home']);

    Route::get('courses', [CourseController::class, 'getcourses'])->name('courses');
    Route::get('courses/{id}', [CourseController::class, 'show'])->name('course.show');

    Route::get('teachers', [TeacherController::class, 'getTeachers'])->name('teachers');
    Route::get('teachers/{id}', [TeacherController::class, 'getTeacher'])->name('teachers.show');
});
