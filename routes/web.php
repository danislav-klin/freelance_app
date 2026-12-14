<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::view('/tutors', 'pages.tutors')->name('tutors');

Route::view('/subjects', 'pages.subjects')->name('subjects');
