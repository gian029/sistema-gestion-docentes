{{--
    Fragmento de la tarjeta de docentes.

    Se usa en la página completa (/admin) y en la ruta de filtrado en vivo
    (/admin/docentes/lista). No debe incluir el layout ni el formulario de
    filtros: el JavaScript reemplaza solo este bloque y conserva el foco.
--}}
<div class="card border-0 shadow-sm" id="cardDocentes">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Docentes</h5>
        <span class="badge bg-info">{{ $docentes->total() }} {{ $docentes->total() === 1 ? 'registro' : 'registros' }}</span>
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

{{-- Los modales viajan con el fragmento: Bootstrap los abre por delegación
     de eventos, así que siguen funcionando tras cada reemplazo. --}}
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
