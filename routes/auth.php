<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Authentication;


Route::middleware('guest')->group(function () {
    Route::get('/register', Authentication::class)->name('register');

    Route::get('/login', Authentication::class)->name('login');
});

Route::get('/verify-otp', Authentication::class)->middleware('auth')->name('otp.verify');

Route::middleware('auth')->group(function () {
    Route::post('logout', App\Livewire\Actions\Logout::class)
        ->name('logout');
});
