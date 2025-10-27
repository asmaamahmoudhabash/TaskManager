<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainTaskController;
use App\Http\Controllers\SubTaskController;
use App\Http\Middleware\AuthCacheMiddleware;
use Illuminate\Support\Facades\Route;

// ----------------------------
// Login Routes
// ----------------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// ----------------------------
// Dashboard Route (محمي)
// ----------------------------
Route::get('/dashboard', [AuthController::class, 'dashboard'])
    ->middleware([AuthCacheMiddleware::class])
    ->name('dashboard');

// ----------------------------
// Main Tasks CRUD (محمي)
// ----------------------------
Route::middleware([AuthCacheMiddleware::class])->prefix('main_tasks')->group(function () {
    Route::get('/', [MainTaskController::class, 'index'])->name('main_tasks.index');
    Route::get('/create', [MainTaskController::class, 'create'])->name('main_tasks.create');
    Route::post('/store', [MainTaskController::class, 'store'])->name('main_tasks.store');
    Route::get('/{mainTask}/edit', [MainTaskController::class, 'edit'])->name('main_tasks.edit');
    Route::put('/{mainTask}/update', [MainTaskController::class, 'update'])->name('main_tasks.update');
    Route::delete('/{mainTask}/delete', [MainTaskController::class, 'destroy'])->name('main_tasks.destroy');
});

Route::prefix('main_tasks/{main_task}')->group(function () {
    Route::resource('sub_tasks', SubTaskController::class);
});

// ----------------------------
// Logout Route
// ----------------------------
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
