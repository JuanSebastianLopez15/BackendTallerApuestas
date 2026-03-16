<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EventoDeportivoBaseController;
use App\Http\Controllers\CuotaController;
use App\Http\Controllers\ApuestaController;
use App\Http\Controllers\ResultadoController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// login 2 pasos
Route::post('login',[AuthController::class, 'login']);
Route::post('verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('usuarios', [UsuarioController::class, 'store']);

//Rutas Autenticadas
Route::middleware('auth:api')->group(function(){
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    //eventos
    Route::get('eventos', [EventoDeportivoBaseController::class, 'index'])->middleware('role:usuario,admin');
    Route::post('eventos', [EventoDeportivoBaseController::class, 'store'])->middleware('role:admin');
    Route::get('eventos/{id}',[EventoDeportivoBaseController::class, 'show'])->middleware('role:admin,usuario');
    Route::put('eventos/{id}', [EventoDeportivoBaseController::class, 'update'])-> middleware('role:admin');
    Route::delete('eventos/{id}', [ProductoBaseController::class, 'destroy'])-> middleware('role:admin');
    //Cuotas
    Route::get('cuotas', [CuotaController::class, 'index'])->middleware('role:usuario,admin');
    Route::post('cuotas', [CuotaController::class, 'store'])->middleware('role:admin');
    Route::get('cuotas/{id}',[CuotaController::class, 'show'])->middleware('role:admin,usuario');
    Route::put('cuotas/{id}', [CuotaController::class, 'update'])-> middleware('role:admin');
    Route::delete('cuotas/{id}', [CuotaController::class, 'destroy'])-> middleware('role:admin');
    //Apuestas
    Route::get('apuestas', [ApuestaController::class, 'index'])->middleware('role:usuario,admin');
    Route::post('apuestas', [ApuestaController::class, 'store'])->middleware('role:usuario');
    Route::get('apuestas/{id}',[ApuestaController::class, 'show'])->middleware('role:admin,usuario');
    Route::put('apuestas/{id}', [ApuestaController::class, 'update'])-> middleware('role:admin');
    Route::delete('apuestas/{id}', [ApuestaController::class, 'destroy'])-> middleware('role:admin');
    //Resultados
    Route::get('resultados', [ResultadoController::class, 'index'])->middleware('role:usuario,admin');
    Route::post('resultados', [ResultadoController::class, 'store'])->middleware('role:admin');
    Route::get('resultados/{id}',[ResultadoController::class, 'show'])->middleware('role:admin');
    Route::put('resultados/{id}', [ResultadoController::class, 'update'])-> middleware('role:admin');
    Route::delete('resultados/{id}', [ResultadoController::class, 'destroy'])-> middleware('role:admin');
    //Usuario -> ajustar saldo
    Route::get('usuarios', [UsuarioController::class, 'index'])->middleware('role:admin');
    Route::post('usuarios', [UsuarioController::class, 'store'])->middleware('role:admin');
    Route::get('usuarios/{id}',[UsuarioController::class, 'show'])->middleware('role:admin');
    Route::put('usuarios/{id}', [UsuarioController::class, 'update'])-> middleware('role:admin');
    Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy'])-> middleware('role:admin');
});
