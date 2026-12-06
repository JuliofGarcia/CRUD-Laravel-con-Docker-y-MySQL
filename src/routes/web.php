<?php

use Illuminate\Support\Facades\Route;



Auth::routes();


Route::redirect('/', '/login');
Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');
Route::get('/usuarios', [App\Http\Controllers\UserController::class, 'index'])->name('usuarios.index')->middleware('auth');