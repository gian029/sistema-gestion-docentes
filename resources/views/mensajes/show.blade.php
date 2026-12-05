@extends('layouts.app')

@section('title', 'Mensaje')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1"><i class="fas fa-envelope-open-text me-2 text-primary"></i>{{ $mensaje->asunto ?: '(Sin asunto)' }}</h4>
        <div class="text-muted small">
            {{ $mensaje->created_at?->format('d/m/Y H:i') }}
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('mensajes.create') }}" class="btn btn-outline-primary">
            <i class="fas fa-pen me-1"></i>Nuevo mensaje
        </a>
        <a href="{{ route('mensajes.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Volver
        </a>
    </div>
</div>

@if (session('status'))
    <div class="alert alert-success d-flex align-items-center" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
    </div>
@endif

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="text-muted small">De</div>
                <div class="fw-semibold">{{ $mensaje->remitente?->name ?? $mensaje->codRemitente_fk }}</div>
                <div class="text-muted small">{{ $mensaje->codRemitente_fk }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Para</div>
                <div class="fw-semibold">
                    @forelse ($mensaje->destinatarios as $destinatario)
                        {{ $destinatario->destinatario?->name ?? $destinatario->codDestinatario_fk }}@if (! $loop->last), @endif
                    @empty
                        {{ $mensaje->destinatario?->name ?? $mensaje->codDestinatario_fk }}
                    @endforelse
                </div>
                <div class="text-muted small">
                    @forelse ($mensaje->destinatarios as $destinatario)
                        {{ $destinatario->codDestinatario_fk }}@if (! $loop->last), @endif
                    @empty
                        {{ $mensaje->codDestinatario_fk }}
                    @endforelse
                </div>
            </div>
        </div>

        <hr>

        <div class="mensaje-cuerpo">{{ $mensaje->cuerpo }}</div>
    </div>
</div>

@if ($mensaje->adjuntos->isNotEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">
                <i class="fas fa-paperclip me-2"></i>Adjuntos ({{ $mensaje->adjuntos->count() }})
            </h5>
        </div>
        <div class="list-group list-group-flush">
            @foreach ($mensaje->adjuntos as $adjunto)
                <div class="list-group-item d-flex flex-wrap gap-2 justify-content-between align-items-center">
                    <div>
                        <i class="fas fa-file-image text-primary me-2"></i>
                        <span class="fw-semibold">{{ $adjunto->nombre_original }}</span>
                        <span class="text-muted small ms-2">{{ $adjunto->pesoLegible() }}</span>
                    </div>
                    <a href="{{ route('mensajes.adjuntos.descargar', [$mensaje, $adjunto]) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-download me-1"></i>Descargar
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
