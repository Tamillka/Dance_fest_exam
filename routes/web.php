<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriesController;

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

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['lv', 'en'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('lang.switch');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [EventController::class, 'index'])->name('home');
        
        Route::get('/applications', [ApplicationController::class, 'adminIndex'])
            ->name('applications.index');

        Route::get('/events', [EventController::class, 'adminIndex'])
            ->name('events.index');

        Route::resource('categories', CategoriesController::class);

        Route::get('/applications/{application}/edit', [ApplicationController::class, 'edit'])
            ->name('applications.edit');

        Route::put('/applications/{application}', [ApplicationController::class, 'update'])
            ->name('applications.update');

        Route::get('/events/deleted', [EventController::class, 'deleted'])
            ->name('events.deleted');

        Route::patch('/events/{id}/restore', [EventController::class, 'restore'])
            ->name('events.restore');
    });