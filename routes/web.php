<?php

use Illuminate\Support\Facades\Route;

    Route::get('/', function () {
        return view('welcome');
    });
    Route::get('/login', function () {
        return view('autentivikasi.login');
    });
    Route::get('/Register', function () {
        return view('autentivikasi.Register');
    });