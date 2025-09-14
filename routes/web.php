<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is where you can register web routes for your application.
| All of these routes are loaded by the RouteServiceProvider.
|
*/

// Main Home Page
Route::get('/', function () {
    return view('home');
});

// Resource routes for students and teachers
Route::resource('students', StudentController::class);
Route::resource('teachers', TeacherController::class);
