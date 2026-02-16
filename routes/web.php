<?php

use App\Http\Controllers\AuthController; 
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\ArticleController;
 
Route::get('/', fn() => view('home'))->name('home'); 
 
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form'); 
Route::post('/login', [AuthController::class, 'login'])->name('login'); 
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); 
 
Route::get('/dashboard', fn() => view('dashboard')) 
    ->middleware('auth') 
    ->name('dashboard'); 
 
Route::get('/admin', fn() => view('admin')) 
    ->middleware(['auth', 'role:admin']) 
    ->name('admin');
    
Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class);
});