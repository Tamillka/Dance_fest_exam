<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ApplicationController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('events', EventController::class);

Route::get('/events/{event}/apply', [ApplicationController::class, 'create'])
    ->name('applications.create');

Route::post('/events/{event}/apply', [ApplicationController::class, 'store'])
    ->name('applications.store');

