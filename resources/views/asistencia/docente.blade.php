@extends('layouts.app')

@section('title', 'Asistencia Docente')

@section('content')
<div class="container-fluid">
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Asistencia Docente</h4>
    <div>
        <a href="{{ route('export.asistencia.pdf') }}" class="btn btn-danger btn-sm me-1">
            <i class="fas fa-file-pdf me-1"></i>PDF
        </a>
        <a href="{{ route('export.asistencia.excel') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-file-excel me-1"></i>EXCEL
        </a>
    </div>
</div>

    <!-- Contadores de Estado -->
    <div class="d-flex flex-wrap gap-2 mb-4" id="contadoresEstado">
        <span class="badge bg-primary fs-6" id="countProgramadas">
            <i class="fas fa-calendar me-1"></i>PROGRAMADAS: <span>-</span>
        </span>
        <span class="badge bg-success fs-6" id="countPuntuales">
            <i class="fas fa-check-circle me-1"></i>PUNTUALES: <span>-</span>
        </span>
        <span class="badge bg-warning text-dark fs-6" id="countTardanzas">
            <i class="fas fa-clock me-1"></i>TARDANZAS: <span>-</span>
        </span>
        <span class="badge bg-danger fs-6" id="countInasistencias">
            <i class="fas fa-times-circle me-1"></i>INASISTENCIAS: <span>-</span>
        </span>
        <span class="badge bg-secondary fs-6" id="countNoAplica">
            <i class="fas fa-ban me-1"></i>NO APLICA: <span>-</span>
        </span>
        <span class="badge bg-info fs-6" id="countEnCambio">
            <i class="fas fa-sync me-1"></i>EN CAMBIO: <span>-</span>
        </span>
    </div>

    <div class="row">
        <!-- Tabla Cursos de Hoy -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-dark text-white">
                    <h6 class="mb-0"><i class="fas fa-list me-2"></i>Cursos de hoy</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0" id="tablaCursosHoy">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">Nº</th>
                                    <th>CURSO</th>
                                    <th>HR_CLASE</th>
                                    <th>HR_MARCACION</th>
                                    <th>ESTADO</th>
                                    <th style="width: 80px;">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody id="cursosHoyBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Calendario -->
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Calendario</h6>
                </div>
                <div class="card-body">
                    <div id="calendarioAsistencia"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle Asistencia -->
<div class="modal fade" id="modalDetalleAsistencia" tabindex="-1" aria-labelledby="modalDetalleAsistenciaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalDetalleAsistenciaLabel">Detalle de Asistencia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Información de la sesión -->
                <div class="row mb-4 p-3 bg-light rounded">
                    <div class="col-md-3">
                        <small class="text-muted">N° Sesión:</small><br>
                        <strong id="detalleSesion">1</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Docente:</small><br>
                        <strong id="detalleDocente">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Día:</small><br>
                        <strong id="detalleDia">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Fecha:</small><br>
                        <strong id="detalleFecha">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Hora:</small><br>
                        <strong id="detalleHora">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Curso:</small><br>
                        <strong id="detalleCurso">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">H. Entrada:</small><br>
                        <strong id="detalleHEntrada">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">H. Salida:</small><br>
                        <strong id="detalleHSalida">-</strong>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Asistencias tomadas:</small><br>
                        <strong id="detalleAsistencias">-</strong>
                    </div>
                    <div class="col-md-12 mt-2">
                        <small class="text-muted">Tema:</small><br>
                        <strong id="detalleTema">-</strong>
                    </div>
                </div>
                <div class="alert alert-info py-2 d-none" id="avisoSesionFutura" role="status">
                    Esta clase todavía no ocurre. Puedes consultar el detalle, pero no registrar asistencia antes de la fecha.
                </div>

                <!-- Pestañas del detalle -->
                <ul class="nav nav-tabs" id="detalleTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="alumnos-tab" data-bs-toggle="tab" 
                                data-bs-target="#alumnos" type="button" role="tab">Asistencia alumnos</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="solicitudes-tab" data-bs-toggle="tab" 
                                data-bs-target="#solicitudes" type="button" role="tab">Solicitudes</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="acta-tab" data-bs-toggle="tab" 
                                data-bs-target="#acta" type="button" role="tab">Acta física</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="cambios-tab" data-bs-toggle="tab" 
                                data-bs-target="#cambios" type="button" role="tab">Control de cambios</button>
                    </li>
                </ul>

                <div class="tab-content border border-top-0 rounded-bottom p-3" id="detalleTabsContent">
<!-- Pestaña Asistencia Alumnos -->
                    <div class="tab-pane fade show active" id="alumnos" role="tabpanel"
                         data-url-api="{{ route('asistencia.alumnos.api', ['asistencia' => 0]) }}"
                         data-url-save="{{ route('asistencia.alumnos.update', ['asistencia' => 0]) }}">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <div id="alumnosResumen" class="small text-muted"></div>
                            <button id="btnGuardarAlumnos" type="button" class="btn btn-primary btn-sm" disabled>
                                <i class="fas fa-save me-1"></i>Guardar asistencia
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover" id="tablaAsistenciaAlumnos">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px;">Nº</th>
                                        <th style="width: 80px;">COD</th>
                                        <th>APELLIDOS Y NOMBRES</th>
                                        <th style="width: 60px;">SEC</th>
                                        <th style="width: 120px;">ULT. RESPONSABLE</th>
                                        <th style="width: 80px;">ACT. FIS.</th>
                                        <th style="width: 80px;">ACT. VIR.</th>
                                    </tr>
                                </thead>
                                <tbody id="asistenciaAlumnosBody">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pestaña Solicitudes -->
                    <div class="tab-pane fade" id="solicitudes" role="tabpanel"
                         data-url-api="{{ route('asistencia.solicitudes.api', ['asistencia' => 0]) }}"
                         data-url-save="{{ route('asistencia.solicitudes.store', ['asistencia' => 0]) }}"
                         data-url-resolver="{{ route('asistencia.solicitudes.resolver', ['asistencia' => 0, 'solicitud' => 0]) }}"
                         data-url-importar="{{ route('asistencia.solicitudes.importar', ['asistencia' => 0]) }}"
                         data-url-plantilla="{{ route('asistencia.solicitudes.plantilla', ['asistencia' => 0]) }}">
                        <div class="small text-muted mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Los alumnos remiten su justificación de inasistencia o tardanza. Cargue el archivo
                            recibido con el botón <strong>Importar Excel</strong>, revise las filas omitidas y
                            apruebe o rechace cada solicitud. Aprobar una solicitud deja al alumno con
                            asistencia en esta sesión.
                        </div>

                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <div id="solicitudesResumen" class="small text-muted"></div>
                            <div class="btn-group btn-group-sm" role="group">
                                <button id="btnNuevoSolicitud" type="button" class="btn btn-outline-primary">
                                    <i class="fas fa-plus me-1"></i>Registrar manual
                                </button>
                                <button id="btnImportarSolicitudes" type="button" class="btn btn-outline-secondary">
                                    <i class="fas fa-file-import me-1"></i>Importar Excel
                                </button>
                                <a id="btnSolicitudesPlantilla" href="#" class="btn btn-outline-secondary">
                                    <i class="fas fa-download me-1"></i>Plantilla
                                </a>
                            </div>
                        </div>

                        <!-- Formulario de alta manual -->
                        <div id="formSolicitud" class="border rounded p-3 mb-3 d-none">
                            <div class="row g-2 align-items-end">
                                <div class="col-md-2">
                                    <label class="form-label small mb-1" for="solAlumno">Alumno</label>
                                    <select id="solAlumno" class="form-select form-select-sm"></select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small mb-1" for="solTipo">Tipo</label>
                                    <select id="solTipo" class="form-select form-select-sm">
                                        <option value="0">INASISTENCIA</option>
                                        <option value="1">TARDANZA</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small mb-1" for="solFecha">Fecha</label>
                                    <input type="date" id="solFecha" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small mb-1" for="solMotivo">Motivo</label>
                                    <input type="text" id="solMotivo" maxlength="150" class="form-control form-control-sm"
                                           placeholder="Ej.: Descanso médico">
                                </div>
                                <div class="col-12">
                                    <label class="form-label small mb-1" for="solDescripcion">Descripción</label>
                                    <textarea id="solDescripcion" rows="2" maxlength="1000"
                                              class="form-control form-control-sm"
                                              placeholder="Detalle de la justificación (opcional)"></textarea>
                                </div>
                                <div class="col-12 d-flex gap-2">
                                    <button id="btnGuardarSolicitud" type="button" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save me-1"></i>Registrar solicitud
                                    </button>
                                    <button id="btnCancelarSolicitud" type="button" class="btn btn-outline-secondary btn-sm">
                                        Cancelar
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Importación -->
                        <div id="zonaImportar" class="border rounded p-3 mb-3 d-none">
                            <label class="form-label small mb-1" for="solArchivo">
                                Archivo con las solicitudes (.xlsx, .xls o .csv). Columnas: CODIGO, TIPO, MOTIVO,
                                DESCRIPCION, FECHA, ESTADO (dejar PENDIENTE).
                            </label>
                            <input type="file" id="solArchivo" accept=".xlsx,.xls,.csv" class="form-control form-control-sm mb-2">
                            <div class="d-flex gap-2">
                                <button id="btnEnviarImportacion" type="button" class="btn btn-primary btn-sm">
                                    <i class="fas fa-upload me-1"></i>Procesar archivo
                                </button>
                                <button id="btnCancelarImportacion" type="button" class="btn btn-outline-secondary btn-sm">
                                    Cancelar
                                </button>
                            </div>
                            <div id="importSolicitudesErrores" class="small text-danger mt-2"></div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0" id="tablaSolicitudes">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">FECHA</th>
                                        <th style="width: 80px;">COD</th>
                                        <th>ALUMNO</th>
                                        <th style="width: 110px;">TIPO</th>
                                        <th style="width: 150px;">MOTIVO</th>
                                        <th style="width: 110px;">ESTADO</th>
                                        <th style="width: 190px;">ACCIONES</th>
                                    </tr>
                                </thead>
                                <tbody id="solicitudesBody">
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            Seleccione una sesión para ver las solicitudes.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pestaña Acta Física -->
                    <div class="tab-pane fade" id="acta" role="tabpanel"
                     data-url-api="{{ route('asistencia.acta.api', ['asistencia' => 0]) }}"
                     data-url-pdf="{{ route('export.asistencia.acta.pdf', ['asistencia' => 0]) }}">
                        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
                            <div id="actaEstadoBadge"></div>
                            <div>
                                <a id="actaPdfBtn" href="#" target="_blank" rel="noopener"
                                    class="btn btn-danger btn-sm">
                                    <i class="fas fa-file-pdf me-1"></i>Descargar PDF
                                </a>
                            </div>
                        </div>
                        <div id="actaResumen" class="mb-3"></div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm mb-0" id="tablaActa">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 40px;">N°</th>
                                        <th style="width: 80px;">COD</th>
                                        <th>APELLIDOS Y NOMBRES</th>
                                        <th style="width: 50px;">P/F</th>
                                        <th style="width: 130px;">DNI</th>
                                    </tr>
                                </thead>
                                <tbody id="actaBody">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            Seleccione una sesión para ver el acta.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pestaña Control de Cambios -->
                    <div class="tab-pane fade" id="cambios" role="tabpanel"
                         data-url-api="{{ route('asistencia.cambios.api', ['asistencia' => 0]) }}">
                        <div class="small text-muted mb-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Bitácora de la sesión: cada modificación de la asistencia de un alumno queda
                            registrada con su valor anterior y el nuevo.
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mb-0" id="tablaCambios">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 130px;">FECHA</th>
                                        <th style="width: 80px;">CÓDIGO</th>
                                        <th>ALUMNO</th>
                                        <th style="width: 110px;">CAMPO</th>
                                        <th style="width: 160px;">CAMBIO</th>
                                        <th style="width: 160px;">RESPONSABLE</th>
                                    </tr>
                                </thead>
                                <tbody id="cambiosBody">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Seleccione una sesión para ver el historial.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CERRAR</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .fc-event {
        cursor: pointer;
        padding: 2px 5px;
        border-radius: 3px;
    }
    .fc-event-asistencia {
        background-color: var(--teal-700);
        border-color: var(--teal-700);
    }
    .fc-event-programada {
        background-color: #4ab5df;
        border-color: var(--teal-700);
        color: #08344d;
    }
    .fc-event-feriado {
        background-color: #9c2b30;
        border-color: #9c2b30;
    }
    .fc-toolbar-title {
        font-size: 1.05rem;
    }
    .fc .fc-button {
        padding: 0.3rem 0.55rem;
        font-size: 0.85rem;
    }

    @media (max-width: 575.98px) {
        .fc-toolbar.fc-header-toolbar {
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .fc-toolbar .fc-toolbar-chunk {
            display: flex;
            justify-content: center;
            width: 100%;
        }

        .fc-toolbar-title {
            font-size: 1rem;
        }

        /* En pantallas angostas la cabecera usa una inicial y el día
           para mantenerse legible sin superponerse entre columnas. */
        .fc .fc-col-header-cell-cushion {
            display: block;
            max-width: 100%;
            padding: 0.25rem 0.05rem !important;
            font-size: 0.85rem;
            line-height: 1.2;
            white-space: nowrap;
        }
    }
</style>
@endpush

@push('scripts')
<!-- FullCalendar JS (servido localmente: no depende de CDN) -->
<script src="{{ asset('vendor/fullcalendar/index.global.min.js') }}"></script>
<script src="{{ asset('vendor/fullcalendar/locales/es.global.min.js') }}"></script>

<script>
    let cursosHoyData = [];
    let alumnosData = [];
    let fechaHoyData = '';
    let diaHoyData = '';
    let asistenciaSesionActual = null;
    let sesionSoloLectura = false;
    let solicitudesData = [];

    fetch('{{ route('asistencia.api') }}')
        .then(response => {
            if (!response.ok) {
                throw new Error('Error HTTP ' + response.status + ': ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            cursosHoyData = data.cursosHoy || [];
            alumnosData = data.alumnos || [];
            fechaHoyData = data.fechaHoy || '';
            diaHoyData = data.diaHoy || '';
            renderizarCursosHoy();
            inicializarCalendario(data.eventos);
        })
        .catch(error => {
            console.error('Error al cargar asistencia.json:', error);
            document.getElementById('cursosHoyBody').innerHTML =
                '<tr><td colspan="6" class="text-center text-danger py-4">' +
                '<i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>' +
                'Error al cargar los datos: ' + escaparHtml(error.message) +
                '</td></tr>';
            document.getElementById('calendarioAsistencia').innerHTML =
                '<div class="text-center text-danger py-4">' +
                '<i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>' +
                'No se pudieron cargar los eventos del calendario.' +
                '</div>';
        });

    function contarEstados(cursos) {
        const counts = {
            PROGRAMADA: 0,
            PUNTUAL: 0,
            TARDANZA: 0,
            INASISTENCIA: 0,
            'NO APLICA': 0,
            'EN CAMBIO': 0,
        };
        cursos.forEach(c => {
            if (Object.prototype.hasOwnProperty.call(counts, c.estado)) {
                counts[c.estado]++;
            }
        });
        document.querySelector('#countProgramadas span').textContent = counts.PROGRAMADA;
        document.querySelector('#countPuntuales span').textContent = counts.PUNTUAL;
        document.querySelector('#countTardanzas span').textContent = counts.TARDANZA;
        document.querySelector('#countInasistencias span').textContent = counts.INASISTENCIA;
        document.querySelector('#countNoAplica span').textContent = counts['NO APLICA'];
        document.querySelector('#countEnCambio span').textContent = counts['EN CAMBIO'];
    }

    function renderizarCursosHoy() {
        const tbody = document.getElementById('cursosHoyBody');
        const diaActual = diaHoyData || 'hoy';
        const cursosDelDia = cursosHoyData.filter(curso => curso.fecha === fechaHoyData);
        contarEstados(cursosDelDia);

        if (cursosDelDia.length === 0) {
            tbody.innerHTML =
                '<tr><td colspan="6" class="text-center text-muted py-4">' +
                '<i class="fas fa-calendar-times fa-2x mb-2"></i><br>' +
                'No hay cursos programados para ' + diaActual + '.' +
                '</td></tr>';
            return;
        }

        let html = '';
        cursosDelDia.forEach(curso => {
            let badgeClass = '';
            switch(curso.estado) {
                case 'PUNTUAL': badgeClass = 'bg-success'; break;
                case 'TARDANZA': badgeClass = 'bg-warning text-dark'; break;
                case 'INASISTENCIA': badgeClass = 'bg-danger'; break;
                default: badgeClass = 'bg-secondary';
            }

            html +=
                '<tr data-estado="' + escaparHtml(curso.estado) + '">' +
                    '<td class="text-center">' + escaparHtml(curso.id ?? '—') + '</td>' +
                    '<td>' + escaparHtml(curso.curso) + '</td>' +
                    '<td class="text-center">' + escaparHtml(curso.hrClase) + '</td>' +
                    '<td class="text-center">' + escaparHtml(curso.hrMarcacion) + '</td>' +
                    '<td class="text-center">' +
                        '<span class="badge ' + badgeClass + '">' + escaparHtml(curso.estado) + '</span>' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<button class="btn btn-info btn-sm btn-detalle" ' +
                                'data-id="' + escaparHtml(curso.id ?? '') + '" ' +
                                'data-id-horario="' + escaparHtml(curso.idHorario) + '" ' +
                                'data-fecha="' + escaparHtml(curso.fecha) + '" ' +
                                'data-sesion="' + escaparHtml(curso.sesion) + '" ' +
                                'data-docente="' + escaparHtml(curso.docente) + '" ' +
                                'data-dia="' + escaparHtml(curso.dia) + '" ' +
                                'data-hora="' + escaparHtml(curso.hrClase) + '" ' +
                                'data-hrmarcacion="' + escaparHtml(curso.hrMarcacion) + '" ' +
                                'data-hr-salida="' + escaparHtml(curso.hrSalida) + '" ' +
                                'data-curso="' + escaparHtml(curso.curso) + '" ' +
                                'data-tema="' + escaparHtml(curso.tema) + '">' +
                            '<i class="fas fa-eye"></i>' +
                        '</button>' +
                    '</td>' +
                '</tr>';
        });
        tbody.innerHTML = html;
    }


    async function abrirOcurrenciaAsistencia(ocurrencia, eventoCalendario = null) {
        if (ocurrencia.id) {
            abrirDetalleAsistencia(ocurrencia);
            return;
        }

        try {
            const respuesta = await fetch('{{ route('asistencia.sesion.asegurar') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    idHorario: ocurrencia.idHorario,
                    fecha: ocurrencia.fecha
                })
            });
            const datos = await respuesta.json();

            if (!respuesta.ok) {
                throw new Error(datos.message || 'No se pudo abrir la sesión.');
            }

            Object.assign(ocurrencia, datos);
            eventoCalendario?.setExtendedProp('asistenciaId', datos.id);
            abrirDetalleAsistencia(ocurrencia);
        } catch (error) {
            console.error('Error al abrir la sesión:', error);
            alertify.error(escaparHtml(error.message));
        }
    }

    function inicializarCalendario(eventos) {
        const calendarEl = document.getElementById('calendarioAsistencia');
        const esPantallaAngosta = () => window.innerWidth <= 575.98;
        let eraPantallaAngosta = esPantallaAngosta();
        const formatoCabecera = () => esPantallaAngosta()
            ? { weekday: 'narrow', day: 'numeric' }
            : { weekday: 'short', day: 'numeric', month: 'numeric' };
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            locale: 'es',
            timeZone: 'local',
            dayHeaderFormat: formatoCabecera(),
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: eventos,
            eventClick: function(info) {
                const evento = info.event;
                const propiedades = evento.extendedProps;

                if (propiedades.tipo === 'feriado') {
                    alertify.warning('Feriado: ' + escaparHtml(evento.title));

                    return;
                }

                abrirOcurrenciaAsistencia({
                    id: propiedades.asistenciaId,
                    idHorario: propiedades.idHorario,
                    fecha: propiedades.fecha,
                    sesion: propiedades.sesion,
                    docente: propiedades.docente,
                    dia: propiedades.dia,
                    hora: propiedades.hora,
                    hrmarcacion: propiedades.hrmarcacion,
                    hrSalida: propiedades.hrSalida,
                    curso: propiedades.curso,
                    tema: propiedades.tema
                }, evento);
            },
            eventDidMount: function(info) {
                if (info.event.extendedProps.tipo === 'feriado') {
                    info.el.setAttribute('title', String(info.event.title ?? '').replace(/<[^>]*>/g, ''));
                }
            }
        });
        calendar.render();

        window.addEventListener('resize', function() {
            const esAngostaAhora = esPantallaAngosta();
            if (esAngostaAhora === eraPantallaAngosta) {
                return;
            }
            eraPantallaAngosta = esAngostaAhora;
            calendar.setOption('dayHeaderFormat', formatoCabecera());
        });
    }

    function abrirDetalleAsistencia(data) {
        asistenciaSesionActual = data.id;

        document.getElementById('detalleSesion').textContent = data.sesion;
        document.getElementById('detalleDocente').textContent = data.docente;
        document.getElementById('detalleDia').textContent = data.dia;
        document.getElementById('detalleFecha').textContent = data.fecha
            ? data.fecha.split('-').reverse().join('/')
            : '-';
        document.getElementById('detalleHora').textContent = data.hora;
        document.getElementById('detalleCurso').textContent = data.curso;
        document.getElementById('detalleHEntrada').textContent = data.hrmarcacion && data.hrmarcacion !== '-'
            ? data.hrmarcacion
            : 'Pendiente';
        document.getElementById('detalleHSalida').textContent = data.hrSalida && data.hrSalida !== '-'
            ? data.hrSalida
            : 'Pendiente';
        document.getElementById('detalleAsistencias').textContent = '-';
        document.getElementById('detalleTema').textContent = data.tema;
        sesionSoloLectura = Boolean(data.fecha && fechaHoyData && data.fecha > fechaHoyData);
        document.getElementById('avisoSesionFutura').classList.toggle('d-none', !sesionSoloLectura);
        document.getElementById('btnGuardarAlumnos').disabled = true;
        document.getElementById('btnNuevoSolicitud').disabled = sesionSoloLectura;
        document.getElementById('btnImportarSolicitudes').disabled = sesionSoloLectura;
        document.getElementById('formSolicitud').classList.add('d-none');
        document.getElementById('zonaImportar').classList.add('d-none');

        cargarAlumnos(data.id);
        cargarActa(data.id);
        cargarCambios(data.id);
        cargarSolicitudes(data.id);

        const modal = new bootstrap.Modal(document.getElementById('modalDetalleAsistencia'));
        modal.show();
    }

    function renderizarActa(payload) {
        const tbody = document.getElementById('actaBody');
        const badge = document.getElementById('actaEstadoBadge');
        const resumen = document.getElementById('actaResumen');
        const s = payload.sesion;
        const alumnos = payload.alumnos;

        badge.innerHTML =
            '<span class="text-muted small me-1">Estado del acta:</span>' +
            '<span class="badge ' + escaparHtml(s.estadoActaBadge) + '">' + escaparHtml(s.estadoActaTexto) + '</span>';

        resumen.innerHTML =
            '<div class="row text-center g-2">' +
                '<div class="col-4"><div class="border rounded p-2">' +
                    '<div class="text-muted small">MATRICULADOS</div>' +
                    '<div class="fs-5 fw-bold">' + payload.resumen.total + '</div>' +
                '</div></div>' +
                '<div class="col-4"><div class="border rounded p-2">' +
                    '<div class="text-muted small">PRESENTES</div>' +
                    '<div class="fs-5 fw-bold text-success">' + payload.resumen.presentes + '</div>' +
                '</div></div>' +
                '<div class="col-4"><div class="border rounded p-2">' +
                    '<div class="text-muted small">FALTAS</div>' +
                    '<div class="fs-5 fw-bold text-danger">' + payload.resumen.faltas + '</div>' +
                '</div></div>' +
            '</div>';

        if (!alumnos.length) {
            tbody.innerHTML =
                '<tr><td colspan="5" class="text-center text-muted py-4">' +
                'No hay alumnos matriculados en esta sección.' +
                '</td></tr>';
            return;
        }

        let html = '';
        alumnos.forEach((alumno, index) => {
            const clase = alumno.estado === 'P' ? 'text-success' : (alumno.estado === 'F' ? 'text-danger' : 'text-muted');
            html +=
                '<tr>' +
                    '<td class="text-center">' + (index + 1) + '</td>' +
                    '<td class="text-center">' + escaparHtml(alumno.cod) + '</td>' +
                    '<td>' + escaparHtml(alumno.nombres) + '</td>' +
                    '<td class="text-center fw-bold ' + clase + '">' + escaparHtml(alumno.estado) + '</td>' +
                    '<td class="text-center">' + escaparHtml(alumno.dni) + '</td>' +
                '</tr>';
        });
        tbody.innerHTML = html;
    }

    function cargarActa(asistenciaId) {
        const panel = document.getElementById('acta');
        const tbody = document.getElementById('actaBody');
        const resumen = document.getElementById('actaResumen');
        document.getElementById('actaEstadoBadge').innerHTML = '';
        document.getElementById('actaPdfBtn').href = '#';
        resumen.innerHTML = '';
        tbody.innerHTML =
            '<tr><td colspan="5" class="text-center py-4">' +
            '<span class="spinner-border spinner-border-sm me-2"></span>Cargando acta...' +
            '</td></tr>';

        fetch(panel.dataset.urlApi.replace('/0/acta', '/' + encodeURIComponent(asistenciaId) + '/acta'))
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(payload => {
                renderizarActa(payload);
                document.getElementById('actaPdfBtn').href =
                    panel.dataset.urlPdf.replace('/0', '/' + encodeURIComponent(asistenciaId));
            })
            .catch(error => {
                console.error('Error al cargar el acta:', error);
                tbody.innerHTML =
                    '<tr><td colspan="5" class="text-center text-danger py-4">' +
                    'No se pudo cargar el acta de esta sesión.' +
                    '</td></tr>';
            });
    }

    function renderizarAsistenciaAlumnos() {
        const tbody = document.getElementById('asistenciaAlumnosBody');

        if (!alumnosData.length) {
            tbody.innerHTML =
                '<tr><td colspan="7" class="text-center text-muted py-4">' +
                '<i class="fas fa-users-slash fa-2x mb-2"></i><br>' +
                'No hay alumnos registrados.' +
                '</td></tr>';
            return;
        }

        let html = '';
        alumnosData.forEach((alumno, index) => {
            html +=
                '<tr>' +
                    '<td class="text-center">' + (index + 1) + '</td>' +
                    '<td>' + escaparHtml(alumno.cod) + '</td>' +
                    '<td>' + escaparHtml(alumno.nombres) + '</td>' +
                    '<td class="text-center">' + escaparHtml(alumno.sec) + '</td>' +
                    '<td>' + escaparHtml(alumno.responsable) + '</td>' +
                    '<td class="text-center">' +
                        '<input type="checkbox" class="form-check-input check-act-fisica" ' +
                               (alumno.actFisica ? 'checked' : '') + ' ' +
                                (sesionSoloLectura ? 'disabled ' : '') +
                               'data-cod="' + escaparHtml(alumno.cod) + '">' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<input type="checkbox" class="form-check-input check-act-virtual" ' +
                               (alumno.actVirtual ? 'checked' : '') + ' ' +
                                (sesionSoloLectura ? 'disabled ' : '') +
                               'data-cod="' + escaparHtml(alumno.cod) + '">' +
                    '</td>' +
                '</tr>';
        });
        tbody.innerHTML = html;
    }

    function cargarAlumnos(asistenciaId) {
        const panel = document.getElementById('alumnos');
        const tbody = document.getElementById('asistenciaAlumnosBody');
        const btn = document.getElementById('btnGuardarAlumnos');

        btn.disabled = true;
        document.getElementById('alumnosResumen').textContent = '';
        tbody.innerHTML =
            '<tr><td colspan="7" class="text-center py-4">' +
            '<span class="spinner-border spinner-border-sm me-2"></span>Cargando alumnos...' +
            '</td></tr>';

        fetch(panel.dataset.urlApi.replace('/0/alumnos', '/' + encodeURIComponent(asistenciaId) + '/alumnos'))
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(payload => {
                alumnosData = payload.alumnos.map(a => ({ ...a, responsable: payload.responsable }));
                renderizarAsistenciaAlumnos();
                actualizarResumenAlumnos();
                document.getElementById('detalleAsistencias').textContent = alumnosData.length;
            })
            .catch(error => {
                console.error('Error al cargar los alumnos:', error);
                alumnosData = [];
                tbody.innerHTML =
                    '<tr><td colspan="7" class="text-center text-danger py-4">' +
                    'No se pudo cargar la lista de alumnos de esta sesión.' +
                    '</td></tr>';
            });
    }

    function actualizarResumenAlumnos() {
        const filas = document.querySelectorAll('#asistenciaAlumnosBody tr');
        let conAsistencia = 0;

        filas.forEach(fila => {
            const fis = fila.querySelector('.check-act-fisica');
            const vir = fila.querySelector('.check-act-virtual');
            if ((fis && fis.checked) || (vir && vir.checked)) {
                conAsistencia++;
            }
        });

        const total = filas.length;
        document.getElementById('alumnosResumen').innerHTML =
            '<strong>' + total + '</strong> matriculados &middot; ' +
            '<strong class="text-success">' + conAsistencia + '</strong> con asistencia &middot; ' +
            '<strong class="text-danger">' + (total - conAsistencia) + '</strong> sin asistencia';
    }

    function guardarAlumnos() {
        const panel = document.getElementById('alumnos');
        const btn = document.getElementById('btnGuardarAlumnos');
        const payload = alumnosData.map(a => ({
            cod: a.cod,
            actFisica: !!document.querySelector('.check-act-fisica[data-cod="' + a.cod + '"]')?.checked,
            actVirtual: !!document.querySelector('.check-act-virtual[data-cod="' + a.cod + '"]')?.checked,
        }));

        btn.disabled = true;
        const textoOriginal = btn.innerHTML;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando...';

        fetch(panel.dataset.urlSave.replace('/0/alumnos', '/' + encodeURIComponent(asistenciaSesionActual) + '/alumnos'), {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
            },
            body: JSON.stringify({ alumnos: payload }),
        })
            .then(async r => {
                const data = await r.json().catch(() => ({}));
                if (!r.ok) throw new Error(data.message || 'HTTP ' + r.status);
                return data;
            })
            .then(data => {
                alertify.success(escaparHtml(data.message));
alumnosData = data.alumnos.map(a => ({ ...a, responsable: data.responsable }));
                renderizarAsistenciaAlumnos();
                actualizarResumenAlumnos();
                cargarCambios(asistenciaSesionActual);
                cargarActa(asistenciaSesionActual);
                cargarSolicitudes(asistenciaSesionActual);
            })
            .catch(error => {
                console.error('Error al guardar la asistencia:', error);
                alertify.error('No se pudo guardar: ' + escaparHtml(error.message));
            })
            .finally(() => {
                btn.innerHTML = textoOriginal;
                btn.disabled = true;
            });
    }

    function cargarCambios(asistenciaId) {
        const panel = document.getElementById('cambios');
        const tbody = document.getElementById('cambiosBody');

        tbody.innerHTML =
            '<tr><td colspan="6" class="text-center py-4">' +
            '<span class="spinner-border spinner-border-sm me-2"></span>Cargando historial...' +
            '</td></tr>';

        fetch(panel.dataset.urlApi.replace('/0/cambios', '/' + encodeURIComponent(asistenciaId) + '/cambios'))
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(payload => {
                if (!payload.cambios.length) {
                    tbody.innerHTML =
                        '<tr><td colspan="6" class="text-center text-muted py-4">' +
                        '<i class="fas fa-history fa-2x mb-2"></i><br>' +
                        'No hay cambios registrados en esta sesión.' +
                        '</td></tr>';
                    return;
                }

                let html = '';
                payload.cambios.forEach(c => {
                    const antes = c.anterior === null ? 'sin registro' : (c.anterior ? 'Asistió' : 'No asistió');
                    const despues = c.nuevo ? 'Asistió' : 'No asistió';
                    html +=
                        '<tr>' +
                            '<td class="small">' + escaparHtml(c.fecha) + '</td>' +
                            '<td>' + escaparHtml(c.alumno) + '</td>' +
                            '<td>' + escaparHtml(c.nombreAlumno) + '</td>' +
                            '<td>' + escaparHtml(c.campoTexto) + '</td>' +
                            '<td class="small">' +
                                '<span class="text-decoration-line-through text-muted">' + antes + '</span> ' +
                                '<i class="fas fa-arrow-right mx-1"></i>' +
                                '<strong class="' + (c.nuevo ? 'text-success' : 'text-danger') + '">' + despues + '</strong>' +
                            '</td>' +
                            '<td class="small">' + escaparHtml(c.responsable) + '</td>' +
                        '</tr>';
                });
                tbody.innerHTML = html;
            })
            .catch(error => {
                console.error('Error al cargar los cambios:', error);
                tbody.innerHTML =
                    '<tr><td colspan="6" class="text-center text-danger py-4">' +
                    'No se pudo cargar el historial de cambios.' +
                    '</td></tr>';
            });
    }

    /* ---------------- Solicitudes ---------------- */

    function urlSolicitudes(asistenciaId, sufijo) {
        return document.getElementById('solicitudes').dataset.urlApi
            .replace('/0/solicitudes', '/' + encodeURIComponent(asistenciaId) + '/solicitudes' + sufijo);
    }

    function cargarSolicitudes(asistenciaId) {
        const tbody = document.getElementById('solicitudesBody');
        const panel = document.getElementById('solicitudes');

        document.getElementById('btnSolicitudesPlantilla').href =
            panel.dataset.urlPlantilla.replace('/0/solicitudes/plantilla', '/' + encodeURIComponent(asistenciaId) + '/solicitudes/plantilla');

        tbody.innerHTML =
            '<tr><td colspan="7" class="text-center py-4">' +
            '<span class="spinner-border spinner-border-sm me-2"></span>Cargando solicitudes...' +
            '</td></tr>';

        fetch(urlSolicitudes(asistenciaId, ''))
            .then(r => {
                if (!r.ok) throw new Error('HTTP ' + r.status);
                return r.json();
            })
            .then(payload => {
                solicitudesData = payload.solicitudes;
                renderizarSolicitudes();
            })
            .catch(error => {
                console.error('Error al cargar las solicitudes:', error);
                solicitudesData = [];
                tbody.innerHTML =
                    '<tr><td colspan="7" class="text-center text-danger py-4">' +
                    'No se pudieron cargar las solicitudes.' +
                    '</td></tr>';
            });
    }

    function renderizarSolicitudes() {
        const tbody = document.getElementById('solicitudesBody');
        const resumen = solicitudesData.length
            ? '<span class="badge bg-secondary">' + solicitudesData.length + '</span> en total &middot; ' +
              '<span class="badge bg-warning text-dark">' + solicitudesData.filter(s => s.estado === 0).length + '</span> pendientes &middot; ' +
              '<span class="badge bg-success">' + solicitudesData.filter(s => s.estado === 1).length + '</span> aprobadas &middot; ' +
              '<span class="badge bg-danger">' + solicitudesData.filter(s => s.estado === 2).length + '</span> rechazadas'
            : '';

        document.getElementById('solicitudesResumen').innerHTML = resumen;

        if (!solicitudesData.length) {
            tbody.innerHTML =
                '<tr><td colspan="7" class="text-center text-muted py-4">' +
                '<i class="fas fa-inbox fa-2x mb-2"></i><br>' +
                'Esta sesión no tiene solicitudes registradas.' +
                '</td></tr>';
            return;
        }

        let html = '';
        solicitudesData.forEach(s => {
            const pendientes = s.estado === 0;
            html +=
                '<tr>' +
                    '<td class="small">' + escaparHtml(s.fecha || '-') + '</td>' +
                    '<td>' + escaparHtml(s.cod) + '</td>' +
                    '<td>' + escaparHtml(s.alumno) + '</td>' +
                    '<td><span class="badge bg-light text-dark">' + escaparHtml(s.tipoTexto) + '</span></td>' +
                    '<td class="small" title="' + escaparHtml(s.motivo) + '">' + escaparHtml(s.motivo) + '</td>' +
                    '<td><span class="badge ' + escaparHtml(s.estadoBadge) + '">' + escaparHtml(s.estadoTexto) + '</span></td>' +
                    '<td>' +
                        (pendientes
                            ? '<button type="button" class="btn btn-sm btn-primary me-1 btn-resolver-solicitud" data-id="' + escaparHtml(s.id) + '" data-estado="1" title="Aprobar">' +
                              '<i class="fas fa-check"></i></button>' +
                              '<button type="button" class="btn btn-sm btn-danger btn-resolver-solicitud" data-id="' + escaparHtml(s.id) + '" data-estado="2" title="Rechazar">' +
                              '<i class="fas fa-times"></i></button>'
                            : '<span class="text-muted small">' + escaparHtml(s.comentario || (s.estadoTexto === 'APROBADA' ? 'Justificada' : 'No justificada')) + '</span>') +
                    '</td>' +
                '</tr>';
        });

        tbody.innerHTML = html;
    }

    function resolverSolicitud(idSolicitud, estado) {
        const comentario = estado === 2
            ? (prompt('Motivo del rechazo (opcional):') || '')
            : (prompt('Comentario de la aprobación (opcional):') || '');
        const panel = document.getElementById('solicitudes');

        fetch(panel.dataset.urlResolver
                .replace('/0/solicitudes/0', '/' + encodeURIComponent(asistenciaSesionActual) + '/solicitudes/' + encodeURIComponent(idSolicitud)),
            {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken,
                },
                body: JSON.stringify({ estado: estado, comentario: comentario }),
            })
            .then(async r => {
                const data = await r.json().catch(() => ({}));
                if (!r.ok) throw new Error(data.message || 'HTTP ' + r.status);
                return data;
            })
            .then(data => {
                alertify.success(escaparHtml(data.message));
                cargarSolicitudes(asistenciaSesionActual);
                cargarAlumnos(asistenciaSesionActual);
                cargarActa(asistenciaSesionActual);
                cargarCambios(asistenciaSesionActual);
            })
            .catch(error => {
                console.error('Error al resolver la solicitud:', error);
                alertify.error('No se pudo resolver: ' + escaparHtml(error.message));
            });
    }

    function guardarSolicitudManual() {
        const cod = document.getElementById('solAlumno').value;

        if (!cod) {
            alertify.warning('Seleccione un alumno.');

            return;
        }

        const btn = document.getElementById('btnGuardarSolicitud');
        const textoOriginal = btn.innerHTML;

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Guardando...';

        fetch(urlSolicitudes(asistenciaSesionActual, ''), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
            },
            body: JSON.stringify({
                cod: cod,
                tipo: parseInt(document.getElementById('solTipo').value, 10),
                motivo: document.getElementById('solMotivo').value,
                descripcion: document.getElementById('solDescripcion').value || null,
                fecha: document.getElementById('solFecha').value || null,
            }),
        })
            .then(async r => {
                const data = await r.json().catch(() => ({}));
                if (!r.ok) throw new Error(data.message || 'HTTP ' + r.status);
                return data;
            })
            .then(data => {
                alertify.success(escaparHtml(data.message));
                document.getElementById('solMotivo').value = '';
                document.getElementById('solDescripcion').value = '';
                cargarSolicitudes(asistenciaSesionActual);
            })
            .catch(error => {
                console.error('Error al registrar la solicitud:', error);
                alertify.error('No se pudo registrar: ' + escaparHtml(error.message));
            })
            .finally(() => {
                btn.innerHTML = textoOriginal;
                btn.disabled = false;
            });
    }

    function poblarSelectSolicitud() {
        const select = document.getElementById('solAlumno');
        const yaSolicitados = new Set(
            solicitudesData.map(s => s.cod + ':' + s.tipo)
        );

        select.innerHTML = '<option value="">Seleccione...</option>';

        alumnosData.forEach(a => {
            const yaTiene = yaSolicitados.has(a.cod + ':0') || yaSolicitados.has(a.cod + ':1');
            const texto = escaparHtml(a.nombres) + (yaTiene ? ' (ya tiene solicitud)' : '');

            select.innerHTML +=
                '<option value="' + escaparHtml(a.cod) + '">' + texto + '</option>';
        });
    }

    function importarSolicitudes() {
        const input = document.getElementById('solArchivo');

        if (!input.files.length) {
            alertify.warning('Seleccione un archivo.');

            return;
        }

        const btn = document.getElementById('btnEnviarImportacion');
        const textoOriginal = btn.innerHTML;
        const cuerpo = new FormData();

        cuerpo.append('archivo', input.files[0]);

        document.getElementById('importSolicitudesErrores').innerHTML = '';
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Procesando...';

        fetch(urlSolicitudes(asistenciaSesionActual, '/importar'), {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.csrfToken,
            },
            body: cuerpo,
        })
            .then(async r => {
                const data = await r.json().catch(() => ({}));
                if (!r.ok) throw new Error(data.message || 'HTTP ' + r.status);
                return data;
            })
            .then(data => {
                alertify.success(escaparHtml(data.message));
                if (data.errores && data.errores.length) {
                    document.getElementById('importSolicitudesErrores').innerHTML =
                        '<strong>Filas omitidas:</strong><ul class="mb-0">' +
                        data.errores.map(e => '<li>' + escaparHtml(e) + '</li>').join('') +
                        '</ul>';
                }
                input.value = '';
                cargarSolicitudes(asistenciaSesionActual);
            })
            .catch(error => {
                console.error('Error al importar las solicitudes:', error);
                alertify.error('No se pudo importar: ' + escaparHtml(error.message));
            })
            .finally(() => {
                btn.innerHTML = textoOriginal;
                btn.disabled = false;
            });
    }

    document.addEventListener('click', function(e) {
        const btnDetalle = e.target.closest('.btn-detalle');
        if (btnDetalle) {
            abrirOcurrenciaAsistencia({
                id: btnDetalle.dataset.id ? Number(btnDetalle.dataset.id) : null,
                idHorario: Number(btnDetalle.dataset.idHorario),
                fecha: btnDetalle.dataset.fecha,
                sesion: btnDetalle.dataset.sesion,
                docente: btnDetalle.dataset.docente,
                dia: btnDetalle.dataset.dia,
                hora: btnDetalle.dataset.hora,
                hrmarcacion: btnDetalle.dataset.hrmarcacion,
                hrSalida: btnDetalle.dataset.hrSalida,
                curso: btnDetalle.dataset.curso,
                tema: btnDetalle.dataset.tema
            });
            return;
        }

        const btnGuardar = e.target.closest('#btnGuardarAlumnos');
        if (btnGuardar && !btnGuardar.disabled) {
            guardarAlumnos();

            return;
        }

        const btnResolver = e.target.closest('.btn-resolver-solicitud');
        if (btnResolver) {
            resolverSolicitud(btnResolver.dataset.id, parseInt(btnResolver.dataset.estado, 10));

            return;
        }

        if (e.target.closest('#btnNuevoSolicitud')) {
            if (!alumnosData.length) {
                alertify.warning('No hay alumnos cargados para esta sesión.');

                return;
            }
            poblarSelectSolicitud();
            document.getElementById('formSolicitud').classList.toggle('d-none');

            return;
        }

        if (e.target.closest('#btnCancelarSolicitud')) {
            document.getElementById('formSolicitud').classList.add('d-none');

            return;
        }

        if (e.target.closest('#btnGuardarSolicitud')) {
            guardarSolicitudManual();

            return;
        }

        if (e.target.closest('#btnImportarSolicitudes')) {
            document.getElementById('zonaImportar').classList.toggle('d-none');

            return;
        }

        if (e.target.closest('#btnCancelarImportacion')) {
            document.getElementById('zonaImportar').classList.add('d-none');
            document.getElementById('solArchivo').value = '';
        }
    });

    document.addEventListener('change', function(e) {
        if (!e.target.matches('.check-act-fisica, .check-act-virtual') || sesionSoloLectura) {
            return;
        }

        document.getElementById('btnGuardarAlumnos').disabled = false;
        actualizarResumenAlumnos();
    });
</script>
@endpush
