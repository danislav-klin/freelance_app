<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/tutors', 'pages.tutors')->name('tutors');

Route::view('/subjects', 'pages.subjects')->name('subjects');

Route::view('/guide', 'pages.guide')->name('guide');

Route::view('/login', 'auth.login')->name('login');

Route::view('/register', 'auth.register')->name('register');

Route::view('/catalog', 'pages.catalog')->name('catalog');

Route::view('/student', 'students.dashboard')->name('student');

Route::view('/tutor', 'tutors.dashboard')->name('tutor');
