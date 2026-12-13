<?php

use App\Http\Controllers\CareerHead\PracticeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:career_head'])
    ->prefix('jefe-carrera')
    ->name('career-head.')
    ->group(function () {
        Route::get('/', [PracticeController::class, 'index'])->name('dashboard');
        Route::post('/practicas/{practice}/resolver', [PracticeController::class, 'decide'])->name('practices.decide');
        Route::post('/practicas/{practice}/evaluar', [PracticeController::class, 'evaluate'])->name('practices.evaluate');
    });
