<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

use App\Http\Controllers\SocioController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\ClaseController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\PagoController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
    return view('dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PERFIL
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | RUTAS DEL SISTEMA
    |--------------------------------------------------------------------------
    */

    Route::resource('socios', SocioController::class);

    Route::resource('membresias', MembresiaController::class);

    // Personalizar el parámetro para evitar conflictos con el modelo Instructor
    Route::resource('instructores', InstructorController::class)
    ->parameters(['instructores' => 'instructor']);

    Route::resource('clases', ClaseController::class);

    Route::resource('inscripciones', InscripcionController::class)
    ->parameters(['inscripciones' => 'inscripcion']);

    Route::resource('asistencias', AsistenciaController::class);

    Route::resource('pagos', PagoController::class);

});

require __DIR__.'/auth.php';