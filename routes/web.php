<?php

use Illuminate\Support\Facades\Route;

Route::view('/login', 'pages.auth.login')->name('login');
Route::view('/register', 'pages.auth.register')->name('register');
Route::view('/', 'pages.index')->name('index');
Route::view('/plan', 'pages.plan')->name('plan');
Route::view('/schedule', 'pages.schedule')->name('schedule');
Route::view('/booking', 'pages.booking')->name('booking');
Route::view('/admin', 'pages.admin')->name('admin');
Route::view('/manager', 'pages.manager')->name('manager');
Route::view('/profile', 'pages.profile')->name('profile');

Route::view('/internal', 'pages.errors.500')->name('internal');
Route::view('/shh', 'pages.errors.secret')->name('secret');
