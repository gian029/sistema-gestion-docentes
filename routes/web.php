<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\InformacionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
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

    // FASE 4 - API de lectura (READ) para Horario Docente
    Route::get('/api/horarios', [HorarioController::class, 'horarios'])->name('horario.api');

    // FASE 5 - Validaciones: Agregar Familiar (sin persistencia aún)
    Route::post('/api/informacion/familiares', [InformacionController::class, 'storeFamiliar'])->name('informacion.familiar.store');
});

require __DIR__.'/auth.php';
