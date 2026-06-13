<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;

Route::get('/', [EventController::class, 'index'])->name('home');

Route::resource('events', EventController::class);

Route::middleware('auth')->group(function () {
    Route::get('/events/{event}/apply', [ApplicationController::class, 'create'])
        ->name('applications.create');

    Route::post('/events/{event}/apply', [ApplicationController::class, 'store'])
        ->name('applications.store');

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('applications.index');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/applications', [ApplicationController::class, 'adminIndex'])
        ->name('admin.applications.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');