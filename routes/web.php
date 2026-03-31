<?php

use App\Http\Controllers\UserCacheController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [UserController::class, 'authenticatepage'])->name('authenticate');
// Route::post('/', [UserController::class, 'authenticate'])->name('login');
Route::get('logout', [UserController::class, 'logout'])->name('logout');

Route::get('/api/users/index', [UserController::class, 'index'])->name('api.users.index');

Route::livewire('/login', 'pages::login.create')->name('login');

//route pour extraction directememnt dant de la base de données
Route::livewire('/users/read_bd', 'pages::user.read_db')->name('users.read_bd');

//route pour mise en cache des users
Route::livewire('/users/cache', 'pages::user.cache')->name('users.cache');

//route pour extraction a partir de la cachen
Route::livewire('/users/read_cache', 'pages::user.read_cache')->name('users.read_cache');


Route::get('/api/users/cache', [UserCacheController::class, 'index'])->name('api.users.cache');


Route::livewire('/users/create', 'pages::user.create')->name('users.create');