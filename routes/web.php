<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProyectosController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('projects',ProyectosController::class);#no tiene que ser el mismo nombre que el del modelo
Route::get('projects/{id}/delete', [ProyectosController::class, 'showDelete'])->name('projects.showDelete');
