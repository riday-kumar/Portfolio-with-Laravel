<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    $projects = [
        ['title' => 'Todo App', 'description' => 'A simple todo app built with React'],
        ['title' => 'Weather App', 'description' => 'A weather app built with Laravel'],
    ];

    return view('home', ['name' => 'Riday', 'projects' => $projects]);
});


// Route::get('/', function () {
//     return '<h1 class="font-bold text-4xl">Hi, I am Riday</h1> <br> <p>I build things for the web</p>';
// });

// Route::get('/about', function () {
//     return ("About Me");
// });

Route::get('/about', function () {
    return view('about');
});

