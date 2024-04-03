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
use App\Http\Controllers\AspiranteController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DocumentacionController;
use App\Http\Controllers\DomicilioController;
use App\Http\Controllers\EmpleoAnteriorController;
use App\Http\Controllers\EscolaridadController;
use App\Http\Controllers\FuerzasArmadasController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\ReferenciasPersonalesController;
use App\Http\Controllers\SaludController;
use App\Http\Controllers\FamiliaresController;
use App\Http\Controllers\HabilidadesController;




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

    // ruta para cambiar permisos de inicio
    Route::get('/dashboard', [InicioController::class, 'index']);
    Route::get('/dashboard/index2', [InicioController::class, 'index2'])->name('dashboard.index2');
    Route::get('/dashboard/{id}', [InicioController::class, 'cambiarPermiso'])->name('dashboard.cambiarPermiso'); //->can('Inf. General');

    // rutas para el almacenamiento de los datos personales    
    Route::get('/datosPersonales/create', [AspiranteController::class, 'create'])->name('datosPersonales.create')->can('Datos Personales'); // vista
    Route::POST('/datosPersonales/store', [AspiranteController::class, 'store'])->name('datosPersonales.store')->can('Datos Personales');  // almacenamiento
    Route::get('/datosPersonales/{id}/edit', [AspiranteController::class, 'edit'])->name('datosPersonales.edit')->can('Datos Personales');
    Route::PUT('/datosPersonales/{id}', [AspiranteController::class, 'update'])->name('datosPersonales.update')->can('Datos Personales');

    // rutas para el almacenamiento de los Documentacion
    Route::get('/documentacion/create', [DocumentacionController::class, 'create'])->name('documentacion.create')->can('Documentacion');
    Route::post('/documentacion/store', [DocumentacionController::class, 'store'])->name('documentacion.store')->can('Documentacion');

    // rutas para el almacenamiento Estado de salud y Habitos Personales
    Route::get('/salud/create', [SaludController::class, 'create'])->name('salud.create')->can('Salud y Habitos');
    Route::post('/salud/store', [SaludController::class, 'store'])->name('salud.store')->can('Salud y Habitos');

    // rutas para el almacenamiento domicilio personal
    Route::get('/domicilio/create', [DomicilioController::class, 'create'])->name('Domicilio.create')->can('Domicilio');
    Route::post('/domicilio/store', [DomicilioController::class, 'store'])->name('Domicilio.store')->can('Domicilio');

    // rutas para el almacenamiento domicilio fiscal
    Route::get('/domicilio/fiscal/create', [DomicilioController::class, 'create2'])->name('DomicilioFiscal.create')->can('Domicilio Fiscal');
    Route::post('/domicilio/fiscal/store', [DomicilioController::class, 'store2'])->name('DomicilioFiscal.store')->can('Domicilio Fiscal');
    Route::post('/Domicilio/consultar/Fiscal', [DomicilioController::class, 'consultar']);

    // rutas para el almacenamiento contactos personales
    Route::get('/contacto/create', [ContactoController::class, 'create'])->name('contacto.create')->can('Contacto');
    Route::post('/contacto/store', [ContactoController::class, 'store'])->name('contacto.store')->can('Contacto');

    // rutas para el almacenamiento familiares junto con domicilio de los familiares y contactos de los familiares
    Route::get('/familiares/create', [FamiliaresController::class, 'create'])->name('Familiares.create')->can('Familiares');
    Route::post('/familiares/store', [FamiliaresController::class, 'store'])->name('Familiares.store')->can('Familiares');

    // rutas para el almacenamiento la escolaridad
    Route::get('/Escolaridad/create', [EscolaridadController::class, 'create'])->name('Escolaridad.create')->can('Escolaridad');
    Route::post('/escolaridad/store', [EscolaridadController::class, 'store'])->name('escolaridad.store')->can('Escolaridad');

    // rutas para el almacenamiento  los idiomas
    Route::get('/Idiomas/create', [IdiomaController::class, 'create'])->name('Idiomas.create')->can('Idiomas');
    Route::post('/idiomas/store', [IdiomaController::class, 'store'])->name('idiomas.store')->can('Idiomas');


    // rutas para el almacenamiento las habilidades del aspirante
    Route::get('/Habilidades/create', [HabilidadesController::class, 'create'])->name('Habilidades.create')->can('Habilidades');
    Route::post('/habilidades/store', [HabilidadesController::class, 'store'])->name('Habilidades.store')->can('Habilidades');
    // rutas para el almacenamiento los empleos anteriores
    Route::get('/empleos/create', [EmpleoAnteriorController::class, 'create'])->name('empleos.create')->can('Empleos Anteriores');
    Route::post('/empleos/store', [EmpleoAnteriorController::class, 'store'])->name('empleo.store')->can('Empleos Anteriores');
    // rutas para el almacenamiento de las referencias del aspirante
    Route::get('/Referencias/create', [ReferenciasPersonalesController::class, 'create'])->name('Referencias.create')->can('Referencias Personales');
    Route::post('/Referencias/store', [ReferenciasPersonalesController::class, 'store'])->name('Referencias.store')->can('Referencias Personales');
    // rutas para el almacenamiento  del historial de experiencia
    Route::get('/Fuerzas/create', [FuerzasArmadasController::class, 'create'])->name('Fuerzas.create')->can('Fuerzas Armadas');
    Route::post('/Fuerzas/store', [FuerzasArmadasController::class, 'store'])->name('Fuerzas.store')->can('Fuerzas Armadas');
    Route::get('/Fuerzas/index2', [FuerzasArmadasController::class, 'index2'])->name('Fuerzas.index2')->can('Fuerzas Armadas');

    Route::post('/municipio', [AspiranteController::class, 'municipio']);
    Route::POST('/localidad', [AspiranteController::class, 'localidad']);
    Route::post('/estado', [AspiranteController::class, 'estado']);
    Route::post('/colonia', [AspiranteController::class, 'colonia']);
    Route::get('/Fuerzas/select/{opcion}', [FuerzasArmadasController::class, 'ver']);
});
