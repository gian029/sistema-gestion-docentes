@extends('layouts.app')

@section('title', 'Panel de Control')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-chart-pie me-2 text-primary"></i>Panel de Control</h4>
    <div class="text-muted small">
        <i class="fas fa-calendar-alt me-1"></i>
        {{ \Carbon\Carbon::now()->locale('es')->translatedFormat('l, d \d\e F Y') }}
    </div>
</div>

<!-- Tarjetas de estadísticas -->
<div class="row g-4 mb-4">
    @if (auth()->user()->esDocente())
    <div class="col-md-6 col-xl-3">
        <a href="{{ route('horario.docente') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-calendar-alt fa-2x text-primary"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted text-uppercase small fw-semibold">Horario Docente</div>
                        <div class="h5 mb-0">Ver carga horaria por semestre</div>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('asistencia.docente') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-clipboard-check fa-2x text-success"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted text-uppercase small fw-semibold">Asistencia Docente</div>
                        <div class="h5 mb-0">Cursos de hoy y calendario</div>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('informacion.docente') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-user-circle fa-2x text-info"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted text-uppercase small fw-semibold">Información Docente</div>
                        <div class="h5 mb-0">Datos personales y familiares</div>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6 col-xl-3">
        <a href="{{ route('profile.edit') }}" class="text-decoration-none">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                            <i class="fas fa-user-cog fa-2x text-warning"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="text-muted text-uppercase small fw-semibold">Mi Cuenta</div>
                        <div class="h5 mb-0">Perfil, clave y seguridad</div>
                    </div>
                    <i class="fas fa-chevron-right text-muted"></i>
                </div>
            </div>
        </a>
    </div>
    @endif
</div>

<!-- Acceso rápido -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Acceso Rápido</h6>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @if (auth()->user()->esDocente())
            <a href="{{ route('horario.docente') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                <i class="fas fa-calendar-alt fa-lg text-primary me-3" style="width: 24px;"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Horario Docente</div>
                    <small class="text-muted">Consulta tu carga horaria y semestres.</small>
                </div>
                <i class="fas fa-chevron-right text-muted"></i>
            </a>
            <a href="{{ route('asistencia.docente') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                <i class="fas fa-clipboard-check fa-lg text-success me-3" style="width: 24px;"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Asistencia Docente</div>
                    <small class="text-muted">Cursos de hoy, marcaciones y calendario.</small>
                </div>
                <i class="fas fa-chevron-right text-muted"></i>
            </a>
            <a href="{{ route('informacion.docente') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                <i class="fas fa-user-circle fa-lg text-info me-3" style="width: 24px;"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Información Docente</div>
                    <small class="text-muted">Datos personales, domicilio y familiares.</small>
                </div>
                <i class="fas fa-chevron-right text-muted"></i>
            </a>
            @endif
            <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action d-flex align-items-center">
                <i class="fas fa-user-cog fa-lg text-warning me-3" style="width: 24px;"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Mi Cuenta</div>
                    <small class="text-muted">Actualiza tu perfil, contraseña y elimina cuenta.</small>
                </div>
                <i class="fas fa-chevron-right text-muted"></i>
            </a>
        </div>
    </div>
</div>
@endsection
