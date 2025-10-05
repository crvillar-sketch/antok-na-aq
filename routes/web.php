<?php

use Illuminate\Support\Facades\Route;

Route::get('/StudentHomepage', function () {
    return view('StudentHomepage');
})->name('student.home');

Route::get('/StallsInfo', function () {
    return view('StallsInfo');
})->name('stall-info');

Route::get('/StallsList', function () {
    return view('StallsList');
})->name('stall-list');

Route::get('/MenuList', function () {
    return view('MenuList');
})->name('menu-list');

Route::get('/', function () {
    return view('StudentHomepage');
})->name('StudentHomepage');

Route::get('/stalls', function () {
    return view('stalls'); // create stalls.blade.php too
})->name('stalls.index');

Route::get('/about-us', function () {
    return view('AboutUs'); // create about.blade.php too
})->name('about-us');

Route::get('/stalls-list', function () {
    return view('StallsList'); // stall-list.blade.php too
})->name('stall-list');

Route::get('/menu-list', function () {
    return view('MenuList'); // stall-list.blade.php too
})->name('menu-list');
