<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\HorarioController;
use App\Http\Controllers\InformacionController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SolicitudController;
use App\Http\Middleware\EnsureAccountIsActive;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()->esAdmin()) {
        return redirect()->route('admin.docentes');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Mensajería interna: cualquier cuenta activa puede enviar y recibir.
Route::middleware(['auth', EnsureAccountIsActive::class])->group(function () {
    Route::get('/mensajes', [MensajeController::class, 'index'])->name('mensajes.index');
    Route::get('/mensajes/crear', [MensajeController::class, 'create'])->name('mensajes.create');
    Route::get('/mensajes/destinatarios/buscar', [MensajeController::class, 'buscarDestinatarios'])->name('mensajes.destinatarios.buscar');
    Route::post('/mensajes', [MensajeController::class, 'store'])->name('mensajes.store');
    Route::delete('/mensajes/{mensaje}', [MensajeController::class, 'eliminar'])->name('mensajes.destroy');
    Route::get('/mensajes/{mensaje}', [MensajeController::class, 'show'])->name('mensajes.show');
    Route::get('/mensajes/{mensaje}/adjuntos/{adjunto}', [MensajeController::class, 'descargarAdjunto'])->name('mensajes.adjuntos.descargar');
});

// Módulos de DOCENTE (horario, asistencia, información, exportaciones) - solo docentes
Route::middleware(['auth', 'docente'])->group(function () {
    // FASE 2 - Vistas principales
    Route::get('/horario/docente', [HorarioController::class, 'index'])->name('horario.docente');
    Route::get('/asistencia/docente', [AsistenciaController::class, 'index'])->name('asistencia.docente');
    Route::get('/informacion/docente', [InformacionController::class, 'index'])->name('informacion.docente');

    // FASE 4 - API de lectura (READ) para Horario Docente
    Route::get('/api/horarios', [HorarioController::class, 'horarios'])->name('horario.api');
    Route::get('/api/horarios/semestres', [HorarioController::class, 'semestres'])->name('horario.semestres.api');
    Route::get('/api/horarios/alumnos', [HorarioController::class, 'alumnos'])->name('horario.alumnos.api');

    // FASE 4 - API de lectura Asistencia
    Route::get('/api/asistencia', [AsistenciaController::class, 'datos'])->name('asistencia.api');
    Route::post('/api/asistencia/sesiones', [AsistenciaController::class, 'asegurarSesion'])->name('asistencia.sesion.asegurar');
    Route::get('/api/asistencia/{asistencia}/acta', [AsistenciaController::class, 'acta'])->name('asistencia.acta.api');
    Route::get('/api/asistencia/{asistencia}/alumnos', [AsistenciaController::class, 'alumnos'])->name('asistencia.alumnos.api');
    Route::put('/api/asistencia/{asistencia}/alumnos', [AsistenciaController::class, 'actualizarAlumnos'])->name('asistencia.alumnos.update');
    Route::get('/api/asistencia/{asistencia}/cambios', [AsistenciaController::class, 'cambios'])->name('asistencia.cambios.api');

    // Solicitudes de inasistencia/tardanza de los alumnos de la sesión
    Route::get('/api/asistencia/{asistencia}/solicitudes', [SolicitudController::class, 'index'])->name('asistencia.solicitudes.api');
    Route::post('/api/asistencia/{asistencia}/solicitudes', [SolicitudController::class, 'store'])->name('asistencia.solicitudes.store');
    Route::put('/api/asistencia/{asistencia}/solicitudes/{solicitud}', [SolicitudController::class, 'resolver'])->name('asistencia.solicitudes.resolver');
    Route::post('/api/asistencia/{asistencia}/solicitudes/importar', [SolicitudController::class, 'importar'])->name('asistencia.solicitudes.importar');
    Route::get('/asistencia/{asistencia}/solicitudes/plantilla', [SolicitudController::class, 'plantilla'])->name('asistencia.solicitudes.plantilla');

    // FASE 4 - API de lectura Información Docente
    Route::get('/api/informacion', [InformacionController::class, 'datos'])->name('informacion.api');

    // FASE 5 - Actualización de datos personales del docente
    Route::put('/api/informacion/datos', [InformacionController::class, 'updateDatos'])->name('informacion.datos.update');
    Route::put('/api/informacion/foto', [InformacionController::class, 'updateFoto'])->name('informacion.foto.update');

    // FASE 4/5 - CRUD persistente de Información Docente
    Route::post('/api/informacion/familiares', [InformacionController::class, 'storeFamiliar'])->name('informacion.familiar.store');
    Route::delete('/api/informacion/familiares/{familiar}', [InformacionController::class, 'destroyFamiliar'])->name('informacion.familiar.destroy');
    Route::post('/api/informacion/domicilios', [InformacionController::class, 'storeDomicilio'])->name('informacion.domicilio.store');
    Route::delete('/api/informacion/domicilios/{domicilio}', [InformacionController::class, 'destroyDomicilio'])->name('informacion.domicilio.destroy');
    Route::post('/api/informacion/formaciones', [InformacionController::class, 'storeFormacion'])->name('informacion.formacion.store');
    Route::delete('/api/informacion/formaciones/{formacion}', [InformacionController::class, 'destroyFormacion'])->name('informacion.formacion.destroy');

    // FASE 6 - Exportaciones reales (PDF con DOMPDF / EXCEL con Maatwebsite)
    Route::get('/export/horario/pdf', [ExportController::class, 'horarioPdf'])->name('export.horario.pdf');
    Route::get('/export/horario/excel', [ExportController::class, 'horarioExcel'])->name('export.horario.excel');
    Route::get('/export/asistencia/pdf', [ExportController::class, 'asistenciaPdf'])->name('export.asistencia.pdf');
    Route::get('/export/asistencia/excel', [ExportController::class, 'asistenciaExcel'])->name('export.asistencia.excel');
    Route::get('/export/asistencia/acta/{asistencia}', [ExportController::class, 'actaPdf'])->name('export.asistencia.acta.pdf');
    Route::get('/export/informacion/pdf', [ExportController::class, 'informacionPdf'])->name('export.informacion.pdf');
    Route::get('/export/informacion/excel', [ExportController::class, 'informacionExcel'])->name('export.informacion.excel');
});

// FASE 7 - Panel de administración: gestión de cuentas de docentes (solo ADMIN)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.docentes');
    Route::get('/admin/docentes/lista', [AdminController::class, 'lista'])->name('admin.docentes.lista');
    Route::post('/admin/docentes', [AdminController::class, 'store'])->name('admin.docentes.store');
    Route::patch('/admin/docentes/{docente}/toggle', [AdminController::class, 'toggle'])->name('admin.docentes.toggle');
    Route::post('/admin/docentes/{docente}/reset', [AdminController::class, 'reset'])->name('admin.docentes.reset');
});

require __DIR__.'/auth.php';
