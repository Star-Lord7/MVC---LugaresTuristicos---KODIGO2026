<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LugarTuristicoController;
use App\Http\Controllers\ContactoController;

Route::get('/', function () {
    return redirect()->route('lugares.index');
});

Route::get('/lugares', [LugarTuristicoController::class, 'index'])
    ->name('lugares.index');

Route::get('/lugares/{id}', [LugarTuristicoController::class, 'show'])
    ->name('lugares.show');

Route::get('/contacto', [ContactoController::class, 'formulario'])
    ->name('contacto');

Route::post('/contacto', [ContactoController::class, 'enviar'])
    ->name('contacto.enviar');