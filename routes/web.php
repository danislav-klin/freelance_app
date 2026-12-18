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

    # профил
    Route::view('/profile', 'profile.edit')->name('profile.edit');

    Route::put('/profile', [AuthController::class, 'updateProfile'])
        ->name('profile.update');

    Route::put('/profile/notifications', [AuthController::class, 'updateNotifications'])
        ->name('profile.notifications');

    Route::put('/profile/password', [AuthController::class, 'updatePassword'])
        ->name('profile.password');

    Route::post('/profile/avatar', [AuthController::class, 'updateAvatar'])
        ->name('profile.avatar');

    Route::delete('/profile/avatar', [AuthController::class, 'deleteAvatar'])
        ->name('profile.avatar.delete');
    # секция

    Route::view('/student/lessons', 'students.sections.lessons')
        ->name('student.lessons');

    Route::view('/student/schedule', 'students.sections.schedule')
        ->name('student.schedule');

    Route::view('/student/messages', 'students.sections.messages')
        ->name('student.messages');

    Route::view('/student/homework', 'students.sections.homework')
        ->name('student.homework');

    Route::view('/student/learning-plan', 'students.sections.learning-plan')
        ->name('student.learning-plan');

    Route::view('/student/tutors', 'students.sections.tutors')
        ->name('student.tutors');
});
