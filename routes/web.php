<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\CheckIpAndEmailVerified;

Route::middleware(['auth', CheckIpAndEmailVerified::class])->get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::middleware(CheckIpAndEmailVerified::class)->get('/', function () {
    return view('index');
})->name('home');

Route::get('/voter-list', App\Livewire\App\VoterList::class)
    ->name('voter.list');

Route::middleware(['auth', CheckIpAndEmailVerified::class])->get('/elections', App\Livewire\App\Election\Index::class)
    ->name('elections.index');

Route::middleware(['auth', CheckIpAndEmailVerified::class])->get('/vote', App\Livewire\App\Vote\Index::class)
    ->name('vote.index');

Route::middleware(['auth', CheckIpAndEmailVerified::class])->get('/vote/{id}', App\Livewire\App\Vote\VoteUser::class)
    ->name('vote.user');
    
Route::middleware(['auth', CheckIpAndEmailVerified::class])->get('/result', App\Livewire\App\Result\Index::class)
    ->name('result.index');

require __DIR__ . '/auth.php';
