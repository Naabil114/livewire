<?php

use App\Livewire\Users;
use App\Livewire\Counter;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/counter', Counter::class);
Route::get('/auth', Login::class);
