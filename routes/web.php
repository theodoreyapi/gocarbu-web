<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('about', function () {
    return view('about');
});
Route::get('privacy', function () {
    return view('privacy');
});
Route::get('terms', function () {
    return view('terms');
});
