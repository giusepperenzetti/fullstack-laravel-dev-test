<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ✅ serve solo per evitare "Route [login] not defined" se qualche middleware usa route('login')
Route::get('/login', function () {
    return redirect('/admin/login');
})->name('login');