<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/home', [HomeController::class, 'index']);
Route::get('/blog', [HomeController::class, 'blog']);
Route::get('/about', [HomeController::class, 'about']);
Route::get('/kontak', [HomeController::class, 'kontak']);