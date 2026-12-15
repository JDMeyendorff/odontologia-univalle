<?php

use App\Http\Controllers\AppointmentClinicalCareController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DentistController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\TreatmentController;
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

// Consulta de agenda: administrador, recepción y odontólogo.
Route::middleware(['auth', 'role:admin,reception,dentist'])
    ->group(function () {
        Route::get('/appointments', [AppointmentController::class, 'index'])
            ->name('appointments.index');
    });

// Registro de atención: exclusivo para odontólogos.
Route::middleware(['auth', 'role:dentist'])
    ->prefix('appointments/{appointment}/clinical-care')
    ->whereNumber('appointment')
    ->name('appointments.clinical-care.')
    ->group(function () {
        Route::get('/', [AppointmentClinicalCareController::class, 'show'])
            ->name('show');

        Route::put('/record', [AppointmentClinicalCareController::class, 'saveRecord'])
            ->name('record.save');

        Route::post('/treatments', [AppointmentClinicalCareController::class, 'addTreatment'])
            ->name('treatments.store');
    });

// Administración de citas: administrador y recepción.
Route::middleware(['auth', 'role:admin,reception'])
    ->group(function () {
        Route::get('/appointments/create', [AppointmentController::class, 'create'])
            ->name('appointments.create');

        Route::post('/appointments', [AppointmentController::class, 'store'])
            ->name('appointments.store');

        Route::get('/appointments/{appointment}/edit', [AppointmentController::class, 'edit'])
            ->whereNumber('appointment')
            ->name('appointments.edit');

        Route::put('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])
            ->whereNumber('appointment')
            ->name('appointments.reschedule');

        Route::patch('/appointments/{appointment}/cancel', [AppointmentController::class, 'cancel'])
            ->whereNumber('appointment')
            ->name('appointments.cancel');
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

// Consulta de catálogos: todos los roles autorizados.
Route::middleware(['auth', 'role:admin,reception,dentist'])
    ->group(function () {
        Route::get('/dentists', [DentistController::class, 'index'])
            ->name('dentists.index');

        Route::get('/specialties', [SpecialtyController::class, 'index'])
            ->name('specialties.index');

        Route::get('/offices', [OfficeController::class, 'index'])
            ->name('offices.index');

        Route::get('/treatments', [TreatmentController::class, 'index'])
            ->name('treatments.index');
    });

// Administración de catálogos: administrador y recepción.
Route::middleware(['auth', 'role:admin,reception'])
    ->group(function () {
        // Odontólogos.
        Route::get('/dentists/create', [DentistController::class, 'create'])
            ->name('dentists.create');

        Route::post('/dentists', [DentistController::class, 'store'])
            ->name('dentists.store');

        Route::get('/dentists/{dentist}/edit', [DentistController::class, 'edit'])
            ->whereNumber('dentist')
            ->name('dentists.edit');

        Route::put('/dentists/{dentist}', [DentistController::class, 'update'])
            ->whereNumber('dentist')
            ->name('dentists.update');

        Route::delete('/dentists/{dentist}', [DentistController::class, 'destroy'])
            ->whereNumber('dentist')
            ->name('dentists.destroy');

        // Especialidades.
        Route::get('/specialties/create', [SpecialtyController::class, 'create'])
            ->name('specialties.create');

        Route::post('/specialties', [SpecialtyController::class, 'store'])
            ->name('specialties.store');

        Route::get('/specialties/{specialty}/edit', [SpecialtyController::class, 'edit'])
            ->whereNumber('specialty')
            ->name('specialties.edit');

        Route::put('/specialties/{specialty}', [SpecialtyController::class, 'update'])
            ->whereNumber('specialty')
            ->name('specialties.update');

        Route::delete('/specialties/{specialty}', [SpecialtyController::class, 'destroy'])
            ->whereNumber('specialty')
            ->name('specialties.destroy');

        // Consultorios.
        Route::get('/offices/create', [OfficeController::class, 'create'])
            ->name('offices.create');

        Route::post('/offices', [OfficeController::class, 'store'])
            ->name('offices.store');

        Route::get('/offices/{office}/edit', [OfficeController::class, 'edit'])
            ->whereNumber('office')
            ->name('offices.edit');

        Route::put('/offices/{office}', [OfficeController::class, 'update'])
            ->whereNumber('office')
            ->name('offices.update');

        Route::delete('/offices/{office}', [OfficeController::class, 'destroy'])
            ->whereNumber('office')
            ->name('offices.destroy');

        // Tratamientos.
        Route::get('/treatments/create', [TreatmentController::class, 'create'])
            ->name('treatments.create');

        Route::post('/treatments', [TreatmentController::class, 'store'])
            ->name('treatments.store');

        Route::get('/treatments/{treatment}/edit', [TreatmentController::class, 'edit'])
            ->whereNumber('treatment')
            ->name('treatments.edit');

        Route::put('/treatments/{treatment}', [TreatmentController::class, 'update'])
            ->whereNumber('treatment')
            ->name('treatments.update');

        Route::delete('/treatments/{treatment}', [TreatmentController::class, 'destroy'])
            ->whereNumber('treatment')
            ->name('treatments.destroy');
    });
