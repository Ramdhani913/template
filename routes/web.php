<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.frontend.home.index');
});

Route::get('/about', function () {
    return view('pages.frontend.about.index');
});
