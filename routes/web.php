<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Optional: /login → Filament Login
Route::redirect('/login', '/admin/login');