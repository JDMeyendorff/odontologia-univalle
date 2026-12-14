<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

// Consulta de pacientes: todos los roles autorizados.
Route::middleware(['auth', 'role:admin,reception,dentist'])
    ->group(function () {
        Route::get('/patients', [PatientController::class, 'index'])
            ->name('patients.index');

        Route::get('/patients/{patient}', [PatientController::class, 'show'])
            ->whereNumber('patient')
            ->name('patients.show');
    });

// Administración de pacientes: administrador y recepción.
Route::middleware(['auth', 'role:admin,reception'])
    ->group(function () {
        Route::get('/patients/create', [PatientController::class, 'create'])
            ->name('patients.create');

        Route::post('/patients', [PatientController::class, 'store'])
            ->name('patients.store');

        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])
            ->whereNumber('patient')
            ->name('patients.edit');

        Route::put('/patients/{patient}', [PatientController::class, 'update'])
            ->whereNumber('patient')
            ->name('patients.update');

        Route::patch(
            '/patients/{patient}/toggle-active',
            [PatientController::class, 'toggleActive']
        )
            ->whereNumber('patient')
            ->name('patients.toggle-active');
    });
