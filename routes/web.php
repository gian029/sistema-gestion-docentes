<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\InformacionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // FASE 2 - Vistas principales
    Route::get('/horario/docente', [HorarioController::class, 'index'])->name('horario.docente');
    Route::get('/asistencia/docente', [AsistenciaController::class, 'index'])->name('asistencia.docente');
    Route::get('/informacion/docente', [InformacionController::class, 'index'])->name('informacion.docente');
});

require __DIR__.'/auth.php';
