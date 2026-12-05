@extends('layouts.app')

@section('title', 'Mensajes')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-envelope me-2 text-primary"></i>Mensajes</h4>
        <p class="text-muted mb-0 small">Bandeja de mensajes internos entre cuentas del sistema.</p>
    </div>
    <a href="{{ route('mensajes.create') }}" class="btn btn-primary">
        <i class="fas fa-pen me-1"></i>Nuevo mensaje
    </a>
</div>

@if (session('status'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
    </div>
@endif

<div class="mensajes-bandeja">
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Mensajes</h5>
        </div>
        <div class="card-body p-0">
            @forelse ($mensajes as $mensaje)
                @php
                    $esEnviado = $mensaje->codRemitente_fk === auth()->user()->codAcceso;
                    $destinatarioActual = $mensaje->destinatarios->firstWhere('codDestinatario_fk', auth()->user()->codAcceso);
                    $sinLeer = ! $esEnviado && $destinatarioActual !== null && ! $destinatarioActual->estaLeido();
                    $destinatariosMensaje = $mensaje->destinatarios
                        ->filter(fn ($destinatario) => $destinatario->borrado_en === null)
                        ->map(fn ($destinatario) => $destinatario->destinatario?->name ?? $destinatario->codDestinatario_fk)
                        ->implode(', ');
                    $cuentaAvatar = $esEnviado ? auth()->user() : $mensaje->remitente;
                    $nombreAvatar = $cuentaAvatar?->name ?? ($esEnviado ? 'Tú' : $mensaje->codRemitente_fk);
                @endphp
                <div class="mensaje-fila {{ $sinLeer ? 'mensaje-no-leido' : '' }}">
                    <a href="{{ route('mensajes.show', $mensaje) }}" class="mensaje-fila-enlace">
                        @if ($cuentaAvatar?->fotoPerfil())
                            <img src="{{ $cuentaAvatar->fotoPerfil() }}" alt="" class="mensaje-avatar mensaje-avatar-foto">
                        @else
                            <span class="mensaje-avatar">{{ mb_strtoupper(mb_substr($nombreAvatar, 0, 1)) }}</span>
                        @endif
                        <span class="mensaje-fila-contenido">
                            <strong>{{ $esEnviado ? ($nombreAvatar.' (Tú)') : $nombreAvatar }}</strong>
                            <small>{{ $esEnviado ? 'Para: '.($destinatariosMensaje ?: $mensaje->codDestinatario_fk) : 'Para: Ti' }}</small>
                            <span>{{ $mensaje->asunto ?: '(Sin asunto)' }} @if ($sinLeer)<em class="badge bg-primary">Nuevo</em>@endif</span>
                        </span>
                        <span class="mensaje-fila-fecha">{{ $mensaje->created_at?->format('d/m/Y, g:i A') }}</span>
                    </a>
                    <form method="POST" action="{{ route('mensajes.destroy', $mensaje) }}" onsubmit="return confirm('¿Eliminar este mensaje de tu bandeja?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-link text-secondary mensaje-eliminar" title="Eliminar" aria-label="Eliminar mensaje">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                    Todavía no tienes mensajes.
                </div>
            @endforelse

            @if ($mensajes->hasPages())
                <div class="d-flex justify-content-center p-3">
                    {{ $mensajes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
