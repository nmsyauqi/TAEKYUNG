<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');
Route::view('/company', 'company');
Route::view('/facTech', 'facTech');
Route::view('/products', 'products');
Route::view('/news', 'news');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
