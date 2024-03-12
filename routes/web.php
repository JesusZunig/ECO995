<?php

use App\Http\Controllers\AspiranteController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\DocumentacionController;
use App\Http\Controllers\DomicilioController;
use App\Http\Controllers\EmpleoAnteriorController;
use App\Http\Controllers\EscolaridadController;
use App\Http\Controllers\FuerzasArmadasController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\ReferenciasPersonalesController;
use App\Http\Controllers\SaludController;
use App\Models\Salud;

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

Route::get('/', function () {
    return redirect('log_in');
});
Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified']);

Route::get('/dashboard',function (){
    return view('dashboard');  
});
Route::get('/salud',function (){
    return view('salud');  
});
Route::get('/familiares',function (){
    return view('familiares');  
});
Route::get('/contacto',function (){
    return view('contacto');  
});
Route::get('/escolaridad',function (){
    return view('escolaridad');  
});
Route::get('/documentacion',function (){
    return view('documentacion'); 
});
Route::get('/domicilio',function (){
    return view('domicilio');  
});
Route::get('/empleo_anterior',function (){
    return view('empleo_anterior');  
});
Route::get('/referencias',function (){
    return view('referencias');  
});
Route::get('/habilidades',function (){
    return view('habilidades');  
})->name('habilidades');
Route::get('/idiomas',function (){
    return view('idiomas');})->name('dashboard');
Route::post('/municipio', [AspiranteController::class,'municipio']);
Route::post('/localidad', [AspiranteController::class,'localidad']);
Route::post('/estado', [AspiranteController::class,'estado']);
Route::post('/colonia', [AspiranteController::class,'colonia']);

Route::post('/dashboard', [AspiranteController::class,'guardar'])->name('registro.guardar');
Route::post('/documentacionaa', [DocumentacionController::class,'save'])->name('documentaciona.guardar');
Route::post('/salud', [SaludController::class,'save'])->name('salud.guardar');
Route::post('/domicilio', [DomicilioController::class,'save'])->name('domicilio.guardar');
Route::post('/contacto', [ContactoController::class,'save'])->name('contacto.guardar');
Route::post('/escolaridad', [EscolaridadController::class,'save'])->name('escolaridad.guardar');
Route::post('/idiomas', [IdiomaController::class,'save'])->name('idioma.guardar');
Route::post('/empleo_anterior', [EmpleoAnteriorController::class,'save'])->name('empleo_anterior.guardar');
Route::post('/referencias', [ReferenciasPersonalesController::class,'save'])->name('referencias.guardar');
Route::post('/fuerzas_armadas', [FuerzasArmadasController::class,'save'])->name('fuerzasarmadas.guardar');
Route::post('/login', [ProfileController::class,'login'])->name('login'); 
/* Route::get('/dashboard', [AuthenticatedSessionController::class, 'dashboardInicio'])->middleware(['auth', 'verified'])->name('dashboard');  */

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
