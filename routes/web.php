<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\AppointmentController;

Route::get('/appointments/create', [AppointmentController::class, 'create'])
    ->name('appointments.create');

Route::post('/appointments', [AppointmentController::class, 'store'])
    ->name('appointments.store');

