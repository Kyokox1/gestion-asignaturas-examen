<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AsignaturaController;

// Ruta raíz redirige a /asignaturas
Route::get('/', function () {
    return redirect('/asignaturas');
});

// Ruta para mostrar la vista Blade
Route::get('/asignaturas', function () {
    return view('asignaturas.index');
});

// Ruta para listar asignaturas
Route::get('/asignaturas/listar', [AsignaturaController::class, 'listar']);

// Ruta para crear asignaturas
Route::post('/asignaturas/crear', [AsignaturaController::class, 'crear']);