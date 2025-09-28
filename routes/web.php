<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GenreController; // (5)
use App\Http\Controllers\Auth\LoginRegisterController; // (4)

Route::controller (LoginRegisterController::class)->group (function() {
Route::get('/', 'login')->name('login.register');
Route::get('/register', 'register')->name('register');
Route::post('/store', 'store')->name('store');
Route::get('/login', 'login')->name('login');
Route::post('/authenticate', 'authenticate')->name('authenticate');
Route::get('/home', 'home')->name('home');
Route::get('/logout', 'logout')->name('logout');
});

Route::resource('posts', PostController::class)->middleware('auth');
Route::resource('genre', GenreController::class)->middleware('auth');

// pak try menganjurkan utk menambahkan ini, dan disaat mengimplementasikan template acorn ganti view jadi welcome
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::resource('genres', GenreController::class);
// Route::get('/',  function(){
//     return view('welcome');
// });
