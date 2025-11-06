<?php

use Illuminate\Support\Facades\Route;

// Halaman utama (Home)
Route::get('/', function () {
    return view('welcome'); // ini akan load resources/views/welcome.blade.php
});

// Halaman P3
Route::get('/p3', function () {
    return view('p3'); // ini akan load resources/views/p3.blade.php
});


Route::get('/', function () {
    return view('welcome');
});

Route::get('/p3', function () {
    return view('p3');
});
