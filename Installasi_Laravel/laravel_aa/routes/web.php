<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['nama' => 'LARAVEL FAA']);
});
