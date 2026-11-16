<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::view('/', 'public.home')->name('home');
Route::view('/projects', 'public.projects')->name('projects');
Route::view('/experience', 'public.experience')->name('experience');
Route::view('/contact', 'public.contact')->name('contact');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
