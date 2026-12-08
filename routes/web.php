<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');

Route::livewire('/about', 'pages::about')->name('about');

Route::livewire('/gallery', 'pages::gallery')->name('gallery');

Route::livewire('/contact', 'pages::contact')->name('contact');
