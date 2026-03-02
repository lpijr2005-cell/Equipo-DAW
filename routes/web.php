<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TermsController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PlayersController;
use App\Http\Controllers\PoliticsController;
use App\Http\Controllers\WhereAreWeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

//Rutas a distintos apartados de la app
Route::get('/', IndexController::class)->name('index');
Route::resource('players', PlayersController::class);
Route::get('WhereAreWe', WhereAreWeController::class)->name('Ubication');
Route::resource('events', EventController::class);
Route::get('contact', [ContactController::class, 'showForm'])->name('contact.show');
Route::post('contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('contact/messages', [ContactController::class, 'messages'])->name('contact.messages');

//Inicio de sesion y creacion de usuarios 
Route::get('signup', [LoginController::class, 'signupForm'])->name('signupForm');
Route::post('signup', [LoginController::class, 'signup'])->name('signup');
Route::get('login', [LoginController::class, 'loginForm'])->name('loginForm');
Route::post('login', [LoginController::class, 'login'])->name('login');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('account', [UserController::class, 'account'])->name('users.account');



//Legal
Route::get('politics', [PoliticsController::class, 'politics'])->name('politics');
Route::get('terms', [TermsController::class, 'terms'])->name('terms');

