<?php

use Illuminate\Support\Facades\Route;

// Halaman Beranda SMAS Addaraen Makassar
Route::get('/', function () {
    return view('home');
})->name('beranda');

// Halaman Login Sederhana
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', function () {
    return redirect()->route('cms.super.dashboard');
})->name('login.proses');

Route::post('/logout', function () {
    return redirect()->route('beranda');
})->name('logout');

// Halaman Dashboard
Route::get('/dashboard', function () {
    return redirect()->route('cms.super.dashboard');
})->name('dashboard');

Route::get('/cms/super/dashboard', function () {
    return view('cms.dashboard');
})->name('cms.super.dashboard');

Route::get('/cms/operator/dashboard', function () {
    return view('cms.dashboard');
})->name('cms.operator.dashboard');