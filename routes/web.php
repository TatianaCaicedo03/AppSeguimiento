<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegionalesController;

Route::get('/', function () {
    return view('welcome');
});
//Route::resource('Login', 'App\Http\Controllers\LoginController');
Route::resource('Programa', \App\Http\Controllers\ProgramadeformacionController::class);
Route::resource('regionales', RegionalesController::class);

