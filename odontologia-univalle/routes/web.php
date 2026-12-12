<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::prefix('citas')->group(function () {
    Route::post('/', [CitaController::class, 'store']);
    Route::patch('/{codigoCita}/reprogramar', [CitaController::class, 'reprogramar']);
    Route::patch('/{codigoCita}/cancelar', [CitaController::class, 'cancelar']);
});