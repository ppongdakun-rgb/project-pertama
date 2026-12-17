<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'super_admin' => redirect()->route('cms.super.dashboard'),
        'operator'    => redirect()->route('cms.operator.dashboard'),
        default       => redirect('/'),
    };
})->name('dashboard');

Route::get('/cms/super/dashboard', function () {
    return view('cms.dashboard');
})->name('cms.super.dashboard');

Route::get('/cms/operator/dashboard', function () {
    return view('cms.dashboard');
})->name('cms.operator.dashboard');