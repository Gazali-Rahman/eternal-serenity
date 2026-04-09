<?php

use App\Livewire\First;
use App\Livewire\Home;
use Illuminate\Support\Facades\Route;

Route::get('/', First::class);
Route::get('/home', Home::class)->name('home');
