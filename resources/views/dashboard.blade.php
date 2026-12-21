@extends('layouts.app')

@section('title', 'Panel de Control')

@section('content')
<section class="dashboard-hero" aria-labelledby="tituloBienvenida">
    <div class="dashboard-hero-texto">
        <span class="dashboard-hero-etiqueta">Panel de Control</span>
        <h2 class="dashboard-hero-titulo" id="tituloBienvenida">Bienvenido al Sistema OERAAE</h2>
        <p class="dashboard-hero-subtitulo">
            UNI <span class="separador" aria-hidden="true">|</span> FIM
            <span class="separador" aria-hidden="true">·</span>
            {{ auth()->user()->esAdmin() ? 'Zona administrativa' : 'Zona docente' }}
        </p>
        <div class="dashboard-hero-meta">
            <span>
                <i class="fas fa-calendar-alt" aria-hidden="true"></i>
                {{ \Carbon\Carbon::now()->locale('es')->translatedFormat('l, d \d\e F Y') }}
            </span>
            <span>
                <i class="fas fa-user" aria-hidden="true"></i>
                {{ Auth::user()->name }}
            </span>
        </div>
    </div>
    <div class="dashboard-hero-arte" aria-hidden="true">
        <svg class="dashboard-hero-engranajes" viewBox="0 0 190 130" focusable="false" aria-hidden="true">
            <defs>
                <g id="engranaje">
                    <circle cx="0" cy="0" r="33" fill="currentColor"/>
                    <circle cx="0" cy="0" r="40" fill="none" stroke="currentColor" stroke-width="12" stroke-dasharray="10 9.4"/>
                    <circle cx="0" cy="0" r="15" fill="#ffffff"/>
                </g>
            </defs>
            <use href="#engranaje" transform="translate(62 76)"/>
            <use href="#engranaje" transform="translate(139 33) scale(0.55)"/>
            <use href="#engranaje" transform="translate(137 94) scale(0.68)"/>
        </svg>
    </div>
</section>

@if (auth()->user()->esDocente())
<h3 class="dashboard-accesos-titulo">Accesos</h3>
<div class="row g-3">
    <div class="col-md-6">
        <a href="{{ route('horario.docente') }}" class="text-decoration-none">
            <div class="card dashboard-acceso-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-calendar-alt dashboard-acceso-icono" aria-hidden="true"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="dashboard-acceso-titulo">Horario Docente</div>
                        <div class="dashboard-acceso-descripcion">Ver carga horaria por semestre</div>
                    </div>
                    <i class="fas fa-chevron-right dashboard-acceso-flecha" aria-hidden="true"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="{{ route('asistencia.docente') }}" class="text-decoration-none">
            <div class="card dashboard-acceso-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-clipboard-check dashboard-acceso-icono" aria-hidden="true"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="dashboard-acceso-titulo">Asistencia Docente</div>
                        <div class="dashboard-acceso-descripcion">Cursos de hoy y calendario</div>
                    </div>
                    <i class="fas fa-chevron-right dashboard-acceso-flecha" aria-hidden="true"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="{{ route('informacion.docente') }}" class="text-decoration-none">
            <div class="card dashboard-acceso-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-user-circle dashboard-acceso-icono" aria-hidden="true"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="dashboard-acceso-titulo">Información Docente</div>
                        <div class="dashboard-acceso-descripcion">Datos personales y familiares</div>
                    </div>
                    <i class="fas fa-chevron-right dashboard-acceso-flecha" aria-hidden="true"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="{{ route('profile.edit') }}" class="text-decoration-none">
            <div class="card dashboard-acceso-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="fas fa-user-cog dashboard-acceso-icono" aria-hidden="true"></i>
                    <div class="flex-grow-1 min-w-0">
                        <div class="dashboard-acceso-titulo">Mi Cuenta</div>
                        <div class="dashboard-acceso-descripcion">Perfil, clave y seguridad</div>
                    </div>
                    <i class="fas fa-chevron-right dashboard-acceso-flecha" aria-hidden="true"></i>
                </div>
            </div>
        </a>
    </div>
</div>
@endif
@endsection
