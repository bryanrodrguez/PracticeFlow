<?php

declare(strict_types=1);

use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\DocumentController;
use App\Http\Controllers\Student\InquiryController;
use App\Http\Controllers\Student\LogbookController;
use App\Http\Controllers\Student\PracticeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:student'])
    ->prefix('alumno')
    ->name('student.')
    ->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/bitacoras', [LogbookController::class, 'index'])->name('logbooks.index');
        Route::post('/bitacoras', [LogbookController::class, 'store'])->name('logbooks.store');
        Route::get('/bitacoras/{logbook}/descargar', [LogbookController::class, 'download'])->name('logbooks.download');

        Route::get('/consultas', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::post('/consultas', [InquiryController::class, 'store'])->name('inquiries.store');

        Route::get('/practica', [PracticeController::class, 'index'])->name('practice.index');
        Route::post('/practica', [PracticeController::class, 'store'])->name('practice.store');
        Route::post('/practica/{practice}/informe', [PracticeController::class, 'report'])->name('practice.report');

        Route::get('/documentos/{document}', [DocumentController::class, 'download'])->name('docs.download');
    });
