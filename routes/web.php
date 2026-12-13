<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DentistController;
use App\Http\Controllers\SpecialtyController;

Route::get('/', function () {
    return view('welcome');
});

// Rutas para Odontólogos (PBI-04)
Route::get('/dentists', [DentistController::class, 'index'])->name('dentists.index');
Route::get('/dentists/create', [DentistController::class, 'create'])->name('dentists.create');
Route::post('/dentists', [DentistController::class, 'store'])->name('dentists.store');
Route::get('/dentists/{dentist}/edit', [DentistController::class, 'edit'])->name('dentists.edit');
Route::put('/dentists/{dentist}', [DentistController::class, 'update'])->name('dentists.update');
Route::delete('/dentists/{dentist}', [DentistController::class, 'destroy'])->name('dentists.destroy');

// Rutas para Especialidades (PBI-04)
Route::get('/specialties', [SpecialtyController::class, 'index'])->name('specialties.index');
Route::get('/specialties/create', [SpecialtyController::class, 'create'])->name('specialties.create');
Route::post('/specialties', [SpecialtyController::class, 'store'])->name('specialties.store');
Route::get('/specialties/{specialty}/edit', [SpecialtyController::class, 'edit'])->name('specialties.edit');
Route::put('/specialties/{specialty}', [SpecialtyController::class, 'update'])->name('specialties.update');
Route::delete('/specialties/{specialty}', [SpecialtyController::class, 'destroy'])->name('specialties.destroy');
