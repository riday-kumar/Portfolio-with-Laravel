<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', function () {
    return '<h1 class="font-bold text-4xl">Hi, I am Riday</h1> <br> <p>I build things for the web</p>';
});

Route::get('/about', function () {
    return ("About Me");
});

