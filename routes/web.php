<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');
Route::get('about', function () {
    return view('about');
})->name('about');
Route::get('privacy', function () {
    return view('privacy');
})->name('privacy');
Route::get('terms', function () {
    return view('terms');
})->name('terms');
Route::get('contact', function () {
    return view('contact');
})->name('contact');
