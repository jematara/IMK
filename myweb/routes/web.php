<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('/about', function () {
    return view('about');
});
Route::get('/works', function () {
    return view('works');
});
Route::get('/contact', function () {
    return view('contact');
});
