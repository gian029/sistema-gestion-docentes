@extends('layouts.app')

@section('content')
<div class="container-fluid">
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-users-cog me-2"></i>Panel de Administración</h4>
    <div>
        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalNuevoDocente">
            <i class="fas fa-user-plus me-1"></i>Nuevo Docente
        </button>
    </div>
</div>

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <!-- Filtros -->
    <form action="{{ route('admin.docentes') }}" method="GET" class="row g-2 align-items-center mb-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Buscar por nombre o correo...">
                @if ($search !== '')
                    <a href="{{ route('admin.docentes') }}" class="btn btn-outline-secondary" title="Limpiar búsqueda"><i class="fas fa-times"></i></a>
                @endif
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" name="estado">
                <option value="todos" {{ $estado === 'todos' ? 'selected' : '' }}>Todos los estados</option>
                <option value="activos" {{ $estado === 'activos' ? 'selected' : '' }}>Solo activos</option>
                <option value="desactivados" {{ $estado === 'desactivados' ? 'selected' : '' }}>Solo desactivados</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filtrar</button>
        </div>
    </form>

    <!-- Tarjetas resumen -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3">
                        <i class="fas fa-chalkboard-teacher fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">{{ ($totales['activos'] ?? collect())->count() + ($totales['desactivados'] ?? collect())->count() }}</h5>
                        <span class="text-muted small">Docentes registrados</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3">
                        <i class="fas fa-user-check fa-2x text-success"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">{{ ($totales['activos'] ?? collect())->count() }}</h5>
                        <span class="text-muted small">Cuentas activas</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 rounded-3 p-3 me-3">
                        <i class="fas fa-user-slash fa-2x text-danger"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0">{{ ($totales['desactivados'] ?? collect())->count() }}</h5>
                        <span class="text-muted small">Cuentas desactivadas</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de docentes -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Docentes</h5>
            <span class="badge bg-secondary">{{ $docentes->total() }} registros</span>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Estado</th>
                        <th>Registrado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($docentes as $docente)
                        <tr>
                            <td>{{ $docentes->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold"><span class="badge bg-dark">{{ $docente->codAcceso }}</span></td>
                            <td class="fw-semibold"><i class="fas fa-user me-1 text-muted"></i>{{ $docente->name }}</td>
                            <td>{{ $docente->email }}</td>
                            <td>
                                @if ($docente->activo)
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Activo</span>
                                @else
                                    <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i>Desactivado</span>
                                @endif
                            </td>
                            <td>{{ $docente->created_at?->format('d/m/Y') }}</td>
                            <td class="text-center">
                                <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalReset-{{ $docente->codAcceso }}" title="Restablecer contraseña">
                                    <i class="fas fa-key"></i>
                                </button>
                                <form action="{{ route('admin.docentes.toggle', $docente) }}" method="POST" class="d-inline form-toggle" data-nombre="{{ $docente->name }}" id="formToggle-{{ $docente->codAcceso }}">
                                    @csrf
                                    @method('PATCH')
                                    @if ($docente->activo)
                                        <button type="button" class="btn btn-danger btn-sm btn-toggle" data-form="formToggle-{{ $docente->codAcceso }}" data-nombre="{{ $docente->name }}" data-accion="desactivar" title="Desactivar cuenta">
                                            <i class="fas fa-user-slash"></i>
                                        </button>
                                    @else
                                        <button type="button" class="btn btn-primary btn-sm btn-toggle" data-form="formToggle-{{ $docente->codAcceso }}" data-nombre="{{ $docente->name }}" data-accion="activar" title="Activar cuenta">
                                            <i class="fas fa-user-check"></i>
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                No se encontraron docentes con los criterios seleccionados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @if ($docentes->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $docentes->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </div>

    <!-- Administradores -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white">
            <h5 class="mb-0"><i class="fas fa-user-shield me-2"></i>Administradores</h5>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admins as $j => $admin)
                        <tr>
                            <td>{{ $j + 1 }}</td>
                            <td class="fw-semibold"><i class="fas fa-user-shield me-1 text-primary"></i>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                @if ($admin->activo)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-danger">Desactivado</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Sin administradores.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Nuevo Docente -->
<div class="modal fade" id="modalNuevoDocente" tabindex="-1" aria-labelledby="modalNuevoDocenteLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.docentes.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="modalNuevoDocenteLabel"><i class="fas fa-user-plus me-2"></i>Crear cuenta de docente</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="codAcceso" class="form-label">Código de acceso (máx. 9)</label>
                        <input type="text" class="form-control" id="codAcceso" name="codAcceso" value="{{ old('codAcceso') }}" maxlength="9" required autofocus>
                        @error('codAcceso')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre completo</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Crear cuenta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modales: Reset de contraseña por docente -->
@foreach ($docentes as $docente)
    <div class="modal fade" id="modalReset-{{ $docente->codAcceso }}" tabindex="-1" aria-labelledby="modalResetLabel-{{ $docente->codAcceso }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.docentes.reset', $docente) }}" method="POST" class="form-reset" data-nombre="{{ $docente->name }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalResetLabel-{{ $docente->codAcceso }}"><i class="fas fa-key me-2"></i>Restablecer contraseña</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-muted">Nueva contraseña para <strong>{{ $docente->name }}</strong> ({{ $docente->email }})</p>
                        <div class="alert alert-info py-2 px-3 small mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Comunica esta contraseña al docente. Al ingresar, debe cambiarla en
                            <strong>Mi Cuenta → Actualizar Contraseña</strong>.
                        </div>
                        <div class="mb-3">
                            <label for="password-{{ $docente->codAcceso }}" class="form-label">Nueva contraseña</label>
                            <input type="password" class="form-control" id="password-{{ $docente->codAcceso }}" name="password" minlength="8" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation-{{ $docente->codAcceso }}" class="form-label">Confirmar contraseña</label>
                            <input type="password" class="form-control" id="password_confirmation-{{ $docente->codAcceso }}" name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-key me-1"></i>Restablecer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('click', function(e) {
            const btnToggle = e.target.closest('.btn-toggle');
            if (btnToggle) {
                e.preventDefault();
                confirmarAccion(
                    'Confirmar acción',
                    '¿Deseas ' + btnToggle.dataset.accion + ' la cuenta de <strong>' + btnToggle.dataset.nombre + '</strong>?',
                    function() {
                        document.getElementById(btnToggle.dataset.form).submit();
                    },
                    function() {
                        alertify.error('Acción cancelada');
                    }
                );
                return;
            }
        });

        document.addEventListener('submit', function(e) {
            const form = e.target.closest('.form-reset');
            if (!form) return;

            e.preventDefault();
            confirmarAccion(
                'Restablecer contraseña',
                '¿Deseas restablecer la contraseña de <strong>' + form.dataset.nombre + '</strong>?',
                function() {
                    form.submit();
                },
                function() {
                    alertify.error('Acción cancelada');
                }
            );
        });
    });
</script>
@endpush