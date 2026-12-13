<?php

use App\Http\Controllers\CompanyEvaluationController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PracticeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/cuenta/clave', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/cuenta/clave', [PasswordController::class, 'update'])->name('password.update');

    Route::get('/practicas/{practice}', [PracticeController::class, 'show'])->name('practices.show');
    Route::get('/practicas/{practice}/carta', [PracticeController::class, 'letter'])->name('practices.letter');
    Route::get('/practicas/{practice}/bitacoras', [PracticeController::class, 'logbooks'])->name('practices.logbooks');
    Route::post('/practicas/{practice}/recomendacion', [PracticeController::class, 'recommend'])->name('practices.recommend');
    Route::get('/informes/{report}/descargar', [PracticeController::class, 'download'])->name('reports.download');
});

Route::middleware('throttle:30,1')->group(function () {
    Route::get('/evaluacion-empresa/{token}', [CompanyEvaluationController::class, 'show'])->name('company-evaluation.show');
    Route::post('/evaluacion-empresa/{token}', [CompanyEvaluationController::class, 'store'])->name('company-evaluation.store');
});
