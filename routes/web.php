<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\CursosController;
use App\Http\Controllers\MatriculasController;

Route::resource('estudiantes', EstudianteController::class);
Route::resource('cursos', CursosController::class);
Route::resource('matriculas', MatriculasController::class);

Route::get('/', function () {
    return view('home');
})->name('home');
