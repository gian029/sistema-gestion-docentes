@extends('layouts.app')

@section('title', 'Docentes')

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

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-1"></i>
            No se pudo crear la cuenta de docente. Revisa los campos marcados en el formulario.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i>{{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif

    <!-- Resumen compacto -->
    <div class="row row-cols-1 row-cols-md-3 g-2 mb-3">
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center py-2 px-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-2 me-2">
                        <i class="fas fa-chalkboard-teacher fa-lg text-primary"></i>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="fw-bold lh-1">{{ ($totales['activos'] ?? collect())->count() + ($totales['desactivados'] ?? collect())->count() }}</span>
                        <span class="text-muted small">Docentes registrados</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center py-2 px-3">
                    <div class="bg-success bg-opacity-10 rounded-3 p-2 me-2">
                        <i class="fas fa-user-check fa-lg text-success"></i>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="fw-bold lh-1">{{ ($totales['activos'] ?? collect())->count() }}</span>
                        <span class="text-muted small">Cuentas activas</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center py-2 px-3">
                    <div class="bg-danger bg-opacity-10 rounded-3 p-2 me-2">
                        <i class="fas fa-user-slash fa-lg text-danger"></i>
                    </div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="fw-bold lh-1">{{ ($totales['desactivados'] ?? collect())->count() }}</span>
                        <span class="text-muted small">Cuentas desactivadas</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros de la lista de docentes -->
    <form action="{{ route('admin.docentes') }}" method="GET" id="formFiltrosDocentes" class="row g-2 align-items-center mb-3" role="search">
        <div class="col-12 col-md-5 col-lg-4">
            <div class="input-group">
                <button type="submit" class="input-group-text" title="Buscar" aria-label="Buscar"><i class="fas fa-search"></i></button>
                <input type="text" class="form-control" id="busquedaDocentes" name="search" value="{{ $search }}" placeholder="Buscar por nombre o correo..." autocomplete="off">
                <button type="button" @class(['btn', 'btn-outline-secondary', 'd-none' => $search === '']) id="btnLimpiarBusqueda" title="Borrar búsqueda" aria-label="Borrar búsqueda"><i class="fas fa-times"></i></button>
            </div>
        </div>
        <div class="col-12 col-md-4 col-lg-3">
            <select class="form-select" id="filtroEstado" name="estado" aria-label="Filtrar por estado">
                <option value="todos" {{ $estado === 'todos' ? 'selected' : '' }}>Todos los estados</option>
                <option value="activos" {{ $estado === 'activos' ? 'selected' : '' }}>Solo activos</option>
                <option value="desactivados" {{ $estado === 'desactivados' ? 'selected' : '' }}>Solo desactivados</option>
            </select>
        </div>
        <div class="col-12 col-md-auto">
            <a href="{{ route('admin.docentes') }}" id="btnEliminarFiltros" class="btn btn-clear-filters w-100" title="Eliminar filtros" aria-label="Eliminar filtros">Eliminar filtros</a>
        </div>
    </form>

    <!-- Tabla de docentes (se reemplaza en vivo al filtrar) -->
    <div id="listaDocentes" data-lista-url="{{ route('admin.docentes.lista') }}" aria-busy="false">
        @include('admin._lista-docentes')
    </div>
    <p class="visually-hidden mb-0" id="estadoListaDocentes" role="status" aria-live="polite"></p>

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
                        <label for="name" class="form-label">Apellidos y nombres (APELLIDO1 APELLIDO2, NOMBRES)</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        <div class="form-text">Ejemplo: QUISPE ROJAS, MARÍA ELENA. Se escribe automáticamente en mayúsculas.</div>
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
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // El nombre de los docentes se escribe siempre en mayúsculas, también
        // al pegar texto o al recuperar el valor tras un error de validación.
        const campoNombre = document.getElementById('name');
        if (campoNombre) {
            const pasarAMayusculas = function () {
                const inicio = campoNombre.selectionStart;
                const fin = campoNombre.selectionEnd;

                campoNombre.value = campoNombre.value.toUpperCase();

                // Devuelve el cursor a donde estaba para no interrumpir la escritura.
                if (inicio !== null && fin !== null) {
                    campoNombre.setSelectionRange(inicio, fin);
                }
            };

            campoNombre.value = campoNombre.value.toUpperCase();
            campoNombre.addEventListener('input', pasarAMayusculas);
        }

        // Si la validación del formulario de creación falló, se vuelve a abrir
        // el modal para que el error no pase desapercibido.
        @if ($errors->any())
            const modalCreacion = document.getElementById('modalNuevoDocente');
            if (modalCreacion && window.bootstrap) {
                bootstrap.Modal.getOrCreateInstance(modalCreacion).show();
            }
        @endif

        // Filtrado en vivo: se pide solo la tarjeta de docentes y se
        // reemplaza su contenido, sin recargar la página ni perder el foco.
        const formulario = document.getElementById('formFiltrosDocentes');
        const contenedor = document.getElementById('listaDocentes');
        const buscador = document.getElementById('busquedaDocentes');
        const btnLimpiarBusqueda = document.getElementById('btnLimpiarBusqueda');
        const filtroEstado = document.getElementById('filtroEstado');
        const btnEliminarFiltros = document.getElementById('btnEliminarFiltros');
        const anuncio = document.getElementById('estadoListaDocentes');

        if (formulario && contenedor && buscador && btnLimpiarBusqueda && filtroEstado && btnEliminarFiltros) {
            const RETARDO_BUSQUEDA = 400;
            let temporizadorBusqueda;
            let peticionEnCurso;

            function urlConFiltros() {
                const parametros = new URLSearchParams(new FormData(formulario));

                // La URL queda limpia: sin búsqueda vacía ni estado «todos».
                if (parametros.get('search') === '') {
                    parametros.delete('search');
                }
                if (parametros.get('estado') === 'todos') {
                    parametros.delete('estado');
                }

                const url = new URL(formulario.action);
                url.search = parametros.toString();

                return url.toString();
            }

            function anunciarResultados() {
                if (!anuncio) return;

                const contador = contenedor.querySelector('.card-header .badge');
                anuncio.textContent = contador
                    ? 'Lista actualizada: ' + contador.textContent.trim() + '.'
                    : 'Lista actualizada.';
            }

            function cancelarPeticion() {
                if (peticionEnCurso) {
                    peticionEnCurso.abort();
                    peticionEnCurso = null;
                }

                contenedor.classList.remove('is-loading');
                contenedor.setAttribute('aria-busy', 'false');
            }

            // Normaliza cualquier enlace (incluida la paginación del fragmento)
            // a la URL de la página completa: /admin?....
            function urlDePagina(url) {
                const pagina = new URL(formulario.action);
                pagina.search = new URL(url).search;

                return pagina.toString();
            }

            // El fetch siempre va al fragmento; la barra de direcciones
            // conserva la URL de la página completa (/admin?...).
            function urlDePeticion(urlPagina) {
                const url = new URL(urlPagina);
                url.pathname = new URL(contenedor.dataset.listaUrl).pathname;

                return url.toString();
            }

            function cargarLista(url) {
                cancelarPeticion();

                const urlPagina = urlDePagina(url);
                const controlador = new AbortController();
                peticionEnCurso = controlador;

                contenedor.classList.add('is-loading');
                contenedor.setAttribute('aria-busy', 'true');

                fetch(urlDePeticion(urlPagina), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controlador.signal
                })
                    .then(function(respuesta) {
                        if (!respuesta.ok || respuesta.redirected) {
                            throw new Error('Respuesta ' + respuesta.status);
                        }

                        return respuesta.text();
                    })
                    .then(function(html) {
                        // Si llegó una respuesta vieja, se descarta.
                        if (peticionEnCurso !== controlador) return;

                        contenedor.innerHTML = html;
                        peticionEnCurso = null;
                        contenedor.classList.remove('is-loading');
                        contenedor.setAttribute('aria-busy', 'false');

                        history.replaceState(null, '', urlPagina);
                        anunciarResultados();
                    })
                    .catch(function(error) {
                        if (error.name === 'AbortError') return;

                        // Si falla la red, se recurre a la navegación normal.
                        window.location.assign(urlPagina);
                    });
            }

            function programarFiltrado() {
                clearTimeout(temporizadorBusqueda);
                cancelarPeticion();
                temporizadorBusqueda = setTimeout(function() {
                    cargarLista(urlConFiltros());
                }, RETARDO_BUSQUEDA);
            }

            buscador.addEventListener('input', function() {
                btnLimpiarBusqueda.classList.toggle('d-none', buscador.value === '');
                programarFiltrado();
            });

            btnLimpiarBusqueda.addEventListener('click', function() {
                clearTimeout(temporizadorBusqueda);
                buscador.value = '';
                btnLimpiarBusqueda.classList.add('d-none');
                buscador.focus();
                cargarLista(urlConFiltros());
            });

            filtroEstado.addEventListener('change', function() {
                clearTimeout(temporizadorBusqueda);
                cargarLista(urlConFiltros());
            });

            btnEliminarFiltros.addEventListener('click', function(evento) {
                evento.preventDefault();
                clearTimeout(temporizadorBusqueda);
                buscador.value = '';
                filtroEstado.value = 'todos';
                btnLimpiarBusqueda.classList.add('d-none');
                buscador.focus();
                cargarLista(urlConFiltros());
            });

            formulario.addEventListener('submit', function(evento) {
                evento.preventDefault();
                clearTimeout(temporizadorBusqueda);
                cargarLista(urlConFiltros());
            });

            // La paginación también se carga en vivo, sin recargar la página.
            contenedor.addEventListener('click', function(evento) {
                const enlace = evento.target.closest('.pagination a.page-link');
                if (!enlace) return;

                evento.preventDefault();
                clearTimeout(temporizadorBusqueda);
                cargarLista(enlace.href);
            });
        }

        document.addEventListener('click', function(e) {
            const btnToggle = e.target.closest('.btn-toggle');
            if (btnToggle) {
                e.preventDefault();
                confirmarAccion(
                    'Confirmar acción',
                    '¿Deseas ' + escaparHtml(btnToggle.dataset.accion) + ' la cuenta de <strong>' + escaparHtml(btnToggle.dataset.nombre) + '</strong>?',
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
                '¿Deseas restablecer la contraseña de <strong>' + escaparHtml(form.dataset.nombre) + '</strong>?',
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