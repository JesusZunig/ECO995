<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

// controladores  requeridos 

use App\Http\Controllers\InicioController;
use App\Http\Controllers\PruebasContoller;

use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Alumno;
use App\Http\Controllers\Pagos;



Route::middleware('guest')->group(function () {

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');


    Route::get('/dashboard', [InicioController::class, 'index'])->name('escritorio');


    Route::get('/Alumno/vista/{id?}', [Alumno::class, 'vista'])->name('alumno.vista');
    Route::post('/Alumno/guardar/{id?}', [Alumno::class, 'guardar'])->name('alumno.guardar');
    Route::delete('/Alumno/delete/{id}', [Alumno::class, 'delete'])->name('alumno.delete');

    Route::get('/Pago/vista/{id}/{idpago?}', [Pagos::class, 'vista'])->name('pago.vista');
    Route::post('/Pago/guardar/{id}/{idpago?}', [Pagos::class, 'guardar'])->name('pago.guardar');
    Route::delete('/Pago/delete/{id}/{idpago}', [Pagos::class, 'delete'])->name('pago.delete');

    Route::get('/Reporte/vista', [ReporteController::class, 'vista'])->name('reporte.vista');
    Route::post('/Reporte/generar/pagos', [ReporteController::class, 'pagos'])->name('reporte.pagos');
    Route::post('/Reporte/generar/adeudos', [ReporteController::class, 'adeudos'])->name('reporte.adeudos');

    Route::get('/Usuario/mostrar', [UsuarioController::class, 'mostrar'])->name('usuario.mostrar');
    Route::post('/Usuario/guardar', [UsuarioController::class, 'guardar'])->name('usuario.guardar');
});
