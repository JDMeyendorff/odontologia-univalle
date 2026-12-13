<?php

use App\Http\Controllers\CitaController;
use Illuminate\Support\Facades\Route;

Route::prefix('citas')->name('citas.')->group(function () {
    Route::get('/', [CitaController::class, 'index'])->name('index');
    Route::get('/crear', [CitaController::class, 'create'])->name('create');
    Route::post('/', [CitaController::class, 'store'])->name('store');
    Route::get('/{codigoCita}/reprogramar', [CitaController::class, 'editReprogramar'])->name('edit-reprogramar');
    Route::patch('/{codigoCita}/reprogramar', [CitaController::class, 'reprogramar'])->name('reprogramar');
    Route::patch('/{codigoCita}/cancelar', [CitaController::class, 'cancelar'])->name('cancelar');
});