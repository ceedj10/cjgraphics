<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('Home'))->name('home');
Route::get('/projekt', fn () => Inertia::render('Projects'))->name('projects');
Route::get('/tjanster', fn () => Inertia::render('Services'))->name('services');
Route::get('/kontakt', fn () => Inertia::render('Contact'))->name('contact');
