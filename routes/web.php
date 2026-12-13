<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\TreatmentController;


Route::get('/', function () {
    return view('welcome');
});

// Rutas para Consultorios 
Route::get('/offices', [OfficeController::class, 'index'])->name('offices.index');
Route::get('/offices/create', [OfficeController::class, 'create'])->name('offices.create');
Route::post('/offices', [OfficeController::class, 'store'])->name('offices.store');
Route::get('/offices/{office}/edit', [OfficeController::class, 'edit'])->name('offices.edit');
Route::put('/offices/{office}', [OfficeController::class, 'update'])->name('offices.update');
Route::delete('/offices/{office}', [OfficeController::class, 'destroy'])->name('offices.destroy');

// Rutas para Tratamientos 
Route::get('/treatments', [TreatmentController::class, 'index'])->name('treatments.index');
Route::get('/treatments/create', [TreatmentController::class, 'create'])->name('treatments.create');
Route::post('/treatments', [TreatmentController::class, 'store'])->name('treatments.store');
Route::get('/treatments/{treatment}/edit', [TreatmentController::class, 'edit'])->name('treatments.edit');
Route::put('/treatments/{treatment}', [TreatmentController::class, 'update'])->name('treatments.update');
Route::delete('/treatments/{treatment}', [TreatmentController::class, 'destroy'])->name('treatments.destroy');