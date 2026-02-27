<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DirectorioController;

Route::get('/', function () {
    return redirect('/directorio');
});

// Rutas individuales del directorio — en esta sesion las simplificaremos
Route::resource('directorio', DirectorioController::class);
