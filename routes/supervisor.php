<?php

declare(strict_types=1);

use App\Http\Controllers\Supervisor\DashboardController;
use App\Http\Controllers\Supervisor\InquiryController;
use App\Http\Controllers\Supervisor\LogbookController;
use App\Http\Controllers\Supervisor\StudentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:supervisor'])
    ->prefix('tutor')
    ->name('supervisor.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/alumnos', [StudentController::class, 'index'])->name('students.index');
        Route::get('/alumnos/agregar', [StudentController::class, 'available'])->name('students.available');
        Route::post('/alumnos/vincular', [StudentController::class, 'attach'])->name('students.attach');
        Route::delete('/alumnos/{student}', [StudentController::class, 'detach'])->name('students.detach');

        Route::get('/alumnos/{student}/bitacoras', [LogbookController::class, 'index'])->name('students.logbooks.index');
        Route::get('/bitacoras/{logbook}', [LogbookController::class, 'show'])->name('logbooks.show');
        Route::post('/bitacoras/{logbook}/responder', [LogbookController::class, 'respond'])->name('logbooks.respond');
        Route::get('/bitacoras/{logbook}/descargar', [LogbookController::class, 'download'])->name('logbooks.download');

        Route::get('/consultas', [InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/consultas/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
        Route::post('/consultas/{inquiry}/responder', [InquiryController::class, 'reply'])->name('inquiries.reply');
    });
