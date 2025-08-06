<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MembresiasController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('login',[LoginController::class,'login']);
//Membresias
Route::post('membresias/nuevo',[MembresiasController::class,'store']);
Route::post('membresias/eliminar',[MembresiasController::class,'delete']);
Route::put('membresias/{id}', [MembresiasController::class, 'update']);
Route::get('membresias',[MembresiasController::class,'list']);
//Usuarios
Route::get('clientes', [ClienteController::class, 'index']);           
//Profesor
Route::get('profesores', [ClienteController::class, 'index1']);
//Administrador
Route::get('administradores', [ClienteController::class, 'index2']);

Route::post('clientes/nuevo', [ClienteController::class, 'store']);    
Route::get('clientes/{id}', [ClienteController::class, 'show']);       
Route::put('clientes/{id}', [ClienteController::class, 'update']);     
Route::delete('clientes/{id}', [ClienteController::class, 'destroy']); 
