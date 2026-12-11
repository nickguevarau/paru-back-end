<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlatoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\UsuarioController;

// RUTAS PARA LA CLASE PLATOS
Route::get('/listarplatos', [PlatoController::class, 'index']);
Route::post('/saveplatos', [PlatoController::class, 'store']);
Route::get('/platos/{id}', [PlatoController::class, 'show']);
Route::put('/platos/{id}', [PlatoController::class, 'update']);
Route::delete('/platos/{id}', [PlatoController::class, 'destroy']);

// RUTAS PARA LA CLASE MESAS
Route::get('/mesas', [MesaController::class, 'index']);
Route::post('/savemesas', [MesaController::class, 'store']);
Route::get('/mesas/{id}', [MesaController::class, 'show']);
Route::put('/mesas/{id}', [MesaController::class, 'update']);
Route::delete('/mesas/{id}', [MesaController::class, 'destroy']);

// RUTAS PARA LA CLASE CLIENTES
Route::get('/clientes', [ClienteController::class, 'index']);
Route::post('/saveclientes', [ClienteController::class, 'store']);
Route::get('/clientes/{id}', [ClienteController::class, 'show']);
Route::put('/clientes/{id}', [ClienteController::class, 'update']);
Route::delete('/clientes/{id}', [ClienteController::class, 'destroy']);

// RUTAS PARA LA CLASE RESERVAS
Route::get('/listareservas', [ReservaController::class, 'index']);
Route::post('/savereservas', [ReservaController::class, 'store']);
Route::get('/reservas/{id}', [ReservaController::class, 'show']);
Route::put('/reservas/{id}', [ReservaController::class, 'update']);
Route::delete('/reservas/{id}', [ReservaController::class, 'destroy']);

// RUTAS PARA HORARIOS / SEDES
Route::get('/horarios', [HorarioController::class, 'index']);
Route::put('/horarios/{id}', [HorarioController::class, 'update']);

// RUTAS PARA USUARIOS Y LOGIN
Route::get('/usuarios', [UsuarioController::class, 'index']);
Route::post('/saveusuarios', [UsuarioController::class, 'store']);
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
Route::post('/login', [UsuarioController::class, 'login']);

Route::get('/test', function () {
    return 'api funcionando';
});
