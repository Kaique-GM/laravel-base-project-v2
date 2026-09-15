<?php

use Illuminate\Support\Facades\Route;

Route::get('/', \App\Livewire\Home::class)->name('index');
Route::get('/politica-de-privacidade', \App\Livewire\Policy::class)->name('policy');
