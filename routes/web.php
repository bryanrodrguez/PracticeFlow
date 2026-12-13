<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Un archivo de rutas por rol. Cada uno aplica auth + role:<rol>.
foreach (['admin', 'student', 'supervisor', 'career-head', 'practices'] as $module) {
    $file = __DIR__."/{$module}.php";
    if (file_exists($file)) {
        require $file;
    }
}
