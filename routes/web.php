<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegionalesController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/', [\App\Http\Controllers\WelconController::class, 'index']);
Route::resource('Programa', \App\Http\Controllers\ProgramadeformacionController::class);
Route::resource('regionales', RegionalesController::class);
Route::resource('Administrativos', \App\Http\Controllers\AdministrativosController::class);
Route::resource('Aprendices', \App\Http\Controllers\AprendicesController::class);
Route::resource('Enteconformador', \App\Http\Controllers\EnteconformadoController::class);

