<?php

use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::patch('patients/{patient}/toggle-active', [PatientController::class, 'toggleActive'])
    ->name('patients.toggle-active');
Route::resource('patients', PatientController::class);
