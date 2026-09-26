@extends('layouts.app')

@section('title', 'Mi Cuenta')

@push('styles')
<style>
    .password-strength-bar {
        height: 6px;
        border-radius: 3px;
        transition: width 0.3s ease;
    }
</style>
@endpush

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-user-cog me-2"></i>Mi Cuenta</h4>
    <div class="dropdown">
        <button class="btn btn-outline-secondary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fas fa-ellipsis-v me-1"></i>Opciones
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2 text-primary"></i>Ir al panel</a></li>
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-id-badge me-2 text-info"></i>Editar perfil</a></li>
        </ul>
    </div>
</div>

@if (session('status') === 'profile-updated')
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>Perfil actualizado correctamente.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row g-4">
    @include('profile.partials.update-profile-information-form', ['user' => $user])

    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-lock me-2 text-warning"></i>Actualizar Contraseña</h5>
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('password.update') }}" class="row g-3">
                    @csrf
                    @method('put')

                    <div class="col-12">
                        <label for="current_password" class="form-label">Contraseña actual</label>
                        <input id="current_password" name="current_password" type="password"
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                               autocomplete="current-password">
                        @error('current_password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <input id="password" name="password" type="password"
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                               autocomplete="new-password">
                        @error('password', 'updatePassword')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                               class="form-control" autocomplete="new-password">
                    </div>

                    <div class="col-12 d-flex align-items-center gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-key me-1"></i>Guardar
                        </button>

                        @if (session('status') === 'password-updated')
                            <span class="text-success small">
                                <i class="fas fa-check-circle me-1"></i>Contraseña actualizada.
                            </span>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
