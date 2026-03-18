<?php

use Illuminate\Support\Facades\Route;
// 1. Debes importar tu controlador en la parte de arriba:
use App\Http\Controllers\SuperheroController;

Route::get('/', function () {
    return redirect('/superheroes');
});

// 2. Usar la nueva sintaxis para llamar al controlador:
Route::resource('superheroes', SuperheroController::class);