<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpinController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaderboardController;

Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/spin', [SpinController::class, 'play'])->name('spin.play');
});
Route::get('/', [SpinController::class, 'index'])->name('spin.index');
Route::post('/spin', [SpinController::class, 'store'])->name('spin.store');
Route::view('/how-it-works', 'how-it-works')->name('how-it-works');

