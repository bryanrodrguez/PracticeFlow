<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\CareerController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentImportController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('/configuracion', [CareerController::class, 'index'])->name('settings.index');
        Route::put('/configuracion/plazos', [CareerController::class, 'updateSettings'])->name('settings.update');
        Route::post('/carreras', [CareerController::class, 'store'])->name('careers.store');
        Route::post('/carreras/{career}/tipos', [CareerController::class, 'storeType'])->name('types.store');
        Route::put('/tipos/{type}', [CareerController::class, 'updateType'])->name('types.update');

        Route::get('/importar', [StudentImportController::class, 'create'])->name('import.create');
        Route::post('/importar', [StudentImportController::class, 'store'])->name('import.store');

        Route::get('/usuarios', [UserController::class, 'index'])->name('users.index');
        Route::get('/usuarios/crear', [UserController::class, 'create'])->name('users.create');
        Route::post('/usuarios', [UserController::class, 'store'])->name('users.store');
        Route::get('/usuarios/{user}/editar', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/centros', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('/centros/crear', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('/centros', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('/centros/{company}/editar', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('/centros/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::delete('/centros/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');
    });
