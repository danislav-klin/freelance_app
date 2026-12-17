<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\TutorCandidateController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
 
Route::view('/tutors', 'pages.tutors')->name('tutors');
Route::view('/subjects', 'pages.subjects')->name('subjects');
Route::view('/guide', 'pages.guide')->name('guide');
Route::view('/catalog', 'pages.catalog')->name('catalog');
Route::get('/register/tutor', [TutorCandidateController::class, 'create'])
    ->name('tutor.register');

Route::post('/register/tutor', [TutorCandidateController::class, 'store'])
    ->name('tutor.candidates.store');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/student', [AuthController::class, 'studentDashboard'])
        ->name('student');

    Route::get('/tutor', [AuthController::class, 'tutorDashboard'])
        ->name('tutor');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::view('/profile', 'profile.edit')->name('profile.edit');
});