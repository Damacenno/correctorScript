<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RedactionController;


Route::get('/', function () {
    return view('home');
});

Route::view('/login', 'login.form')->name('login.form');
Route::view('/profile', 'profile')->name('profile');


Route::get('/write', [RedactionController::class, 'index'])->name('write');
Route::post('/write', [RedactionController::class, 'send'])->name('write.send');


Route::view('/buy', 'buy')->name('buy_redaction');

Route::post('/auth', [LoginController::class, 'auth'])->name('login.auth');
