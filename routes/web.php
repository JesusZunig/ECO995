<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\InicioController;
use App\Http\Controllers\Alumno;
use App\Http\Controllers\Pagos;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* Route::get('/', function () {
    return redirect('/dashboard');
})->middleware(['auth']); */

Route::get('/', [InicioController::class, 'index'])->name('escritorio');

Route::get('/Alumno/vista/{id?}', [Alumno::class, 'vista'])->name('alumno.vista');
Route::post('/Alumno/guardar/{id?}', [Alumno::class, 'guardar'])->name('alumno.guardar');
Route::delete('/Alumno/delete/{id}', [Alumno::class, 'delete'])->name('alumno.delete');

Route::get('/Pago/vista/{id}/{idpago?}', [Pagos::class, 'vista'])->name('pago.vista');
Route::post('/Pago/guardar/{id}/{idpago?}', [Pagos::class, 'guardar'])->name('pago.guardar');
Route::delete('/Pago/delete/{id}/{idpago}', [Pagos::class, 'delete'])->name('pago.delete');







/* Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
}); */

/* require __DIR__ . '/auth.php'; */
