<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FilmController::class, 'index'])->name('home');

Route::get('/films', [FilmController::class, 'index'])->name('films.index');
Route::get('/films/create', [FilmController::class, 'create'])->name('films.create');
Route::post('/films', [FilmController::class, 'store'])->name('films.store');
Route::get('/films/{film}', [FilmController::class, 'show'])->name('films.show');
Route::get('/films/{film}/edit', [FilmController::class, 'edit'])->name('films.edit');
Route::put('/films/{film}', [FilmController::class, 'update'])->name('films.update');
Route::delete('/films/{film}', [FilmController::class, 'destroy'])->name('films.destroy');

Route::get('/films/{film}/reviews', [ReviewController::class, 'index'])->name('reviews.index');
Route::get('/films/{film}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
Route::post('/films/{film}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
Route::get('/films/{film}/reviews/{review}', [ReviewController::class, 'show'])->name('reviews.show');
Route::get('/films/{film}/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
Route::put('/films/{film}/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
Route::delete('/films/{film}/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/profile', [AuthController::class, 'profile'])->middleware('auth')->name('profile');
