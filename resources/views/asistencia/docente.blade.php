@extends('layouts.app')

@section('content')
<div class="container-fluid">
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-clipboard-check me-2"></i>Asistencia Docente</h4>
    <div>
        <a href="{{ route('export.asistencia.pdf') }}" class="btn btn-danger btn-sm me-1">
            <i class="fas fa-file-pdf me-1"></i>PDF
        </a>
        <a href="{{ route('export.asistencia.excel') }}" class="btn btn-success btn-sm">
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
                    <div class="tab-pane fade show active" id="alumnos" role="tabpanel">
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
                                        <th style="width: 80px;">ACT. VIR</th>
                                    </tr>
                                </thead>
                                <tbody id="asistenciaAlumnosBody">
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pestaña Solicitudes -->
                    <div class="tab-pane fade" id="solicitudes" role="tabpanel">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-file-alt fa-2x mb-2"></i>
                            <p>No hay solicitudes pendientes</p>
                        </div>
                    </div>

                    <!-- Pestaña Acta Física -->
                    <div class="tab-pane fade" id="acta" role="tabpanel">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-print fa-2x mb-2"></i>
                            <p>Vista previa del acta física</p>
                        </div>
                    </div>

                    <!-- Pestaña Control de Cambios -->
                    <div class="tab-pane fade" id="cambios" role="tabpanel">
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-history fa-2x mb-2"></i>
                            <p>No hay cambios registrados</p>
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
<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<style>
    .fc-event {
        cursor: pointer;
        padding: 2px 5px;
        border-radius: 3px;
    }
    .fc-event-asistencia {
        background-color: #28a745;
        border-color: #28a745;
    }
    .fc-event-feriado {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    .fc-toolbar-title {
        font-size: 1.2rem;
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
    }
</style>
@endpush

@push('scripts')
<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.11/locales/es.global.min.js"></script>

<script>
    let cursosHoyData = [];
    let alumnosData = [];

    fetch('{{ route('asistencia.api') }}')
        .then(response => {
            if (!response.ok) {
                throw new Error('Error HTTP ' + response.status + ': ' + response.statusText);
            }
            return response.json();
        })
        .then(data => {
            cursosHoyData = data.cursosHoy;
            alumnosData = data.alumnos;
            renderizarCursosHoy();
            inicializarCalendario(data.eventos);
        })
        .catch(error => {
            console.error('Error al cargar asistencia.json:', error);
            $('#cursosHoyBody').html(
                '<tr><td colspan="6" class="text-center text-danger py-4">' +
                '<i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>' +
                'Error al cargar los datos: ' + error.message +
                '</td></tr>'
            );
            $('#calendarioAsistencia').html(
                '<div class="text-center text-danger py-4">' +
                '<i class="fas fa-exclamation-triangle fa-2x mb-2"></i><br>' +
                'No se pudieron cargar los eventos del calendario.' +
                '</div>'
            );
        });

    $(document).ready(function() {
        // Sin eventos de filtro, solo badges informativos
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
            if (counts.hasOwnProperty(c.estado)) {
                counts[c.estado]++;
            }
        });
        $('#countProgramadas span').text(counts.PROGRAMADA);
        $('#countPuntuales span').text(counts.PUNTUAL);
        $('#countTardanzas span').text(counts.TARDANZA);
        $('#countInasistencias span').text(counts.INASISTENCIA);
        $('#countNoAplica span').text(counts['NO APLICA']);
        $('#countEnCambio span').text(counts['EN CAMBIO']);
    }

    function obtenerDiaActual() {
        const dias = ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
        return dias[new Date().getDay()];
    }

    function renderizarCursosHoy() {
        const tbody = $('#cursosHoyBody');
        tbody.empty();
        const diaActual = obtenerDiaActual();
        const cursosDelDia = cursosHoyData.filter(c => c.dia === diaActual);
        contarEstados(cursosDelDia);

        if (cursosDelDia.length === 0) {
            tbody.html(
                '<tr><td colspan="6" class="text-center text-muted py-4">' +
                '<i class="fas fa-calendar-times fa-2x mb-2"></i><br>' +
                'No hay cursos programados para ' + diaActual + '.' +
                '</td></tr>'
            );
            return;
        }

        cursosDelDia.forEach(curso => {
            let badgeClass = '';
            switch(curso.estado) {
                case 'PUNTUAL': badgeClass = 'bg-success'; break;
                case 'TARDANZA': badgeClass = 'bg-warning text-dark'; break;
                case 'INASISTENCIA': badgeClass = 'bg-danger'; break;
                default: badgeClass = 'bg-secondary';
            }

            tbody.append(
                '<tr data-estado="' + curso.estado + '">' +
                    '<td class="text-center">' + curso.id + '</td>' +
                    '<td>' + curso.curso + '</td>' +
                    '<td class="text-center">' + curso.hrClase + '</td>' +
                    '<td class="text-center">' + curso.hrMarcacion + '</td>' +
                    '<td class="text-center">' +
                        '<span class="badge ' + badgeClass + '">' + curso.estado + '</span>' +
                    '</td>' +
                    '<td class="text-center">' +
                        '<button class="btn btn-info btn-sm btn-detalle" ' +
                                'data-id="' + curso.id + '" ' +
                                'data-sesion="' + curso.sesion + '" ' +
                                'data-docente="' + curso.docente + '" ' +
                                'data-dia="' + curso.dia + '" ' +
                                'data-hora="' + curso.hrClase + '" ' +
                                'data-hrmarcacion="' + curso.hrMarcacion + '" ' +
                                'data-curso="' + curso.curso + '" ' +
                                'data-tema="' + curso.tema + '">' +
                            '<i class="fas fa-eye"></i>' +
                        '</button>' +
                    '</td>' +
                '</tr>'
            );
        });

        $(document).off('click', '.btn-detalle').on('click', '.btn-detalle', function() {
            const data = $(this).data();
            abrirDetalleAsistencia(data);
        });
    }

    
    function inicializarCalendario(eventos) {
        const calendarEl = document.getElementById('calendarioAsistencia');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: eventos,
            eventClick: function(info) {
                if (info.event.extendedProps.tipo === 'asistencia') {
                    const nombreCurso = info.event.title.split(' - ')[1];
                    const curso = cursosHoyData.find(c => c.curso.includes(nombreCurso));
                    if (curso) {
                        abrirDetalleAsistencia({
                            id: curso.id,
                            sesion: curso.sesion,
                            docente: curso.docente,
                            dia: info.event.start.toLocaleDateString('es-PE', { weekday: 'long' }),
                            hora: curso.hrClase,
                            hrmarcacion: curso.hrMarcacion,
                            curso: curso.curso,
                            tema: curso.tema
                        });
                    }
                } else {
                    alertify.warning('Feriado: ' + info.event.title);
                }
            },
            eventDidMount: function(info) {
                if (info.event.extendedProps.tipo === 'feriado') {
                    info.el.title = info.event.title;
                }
            }
        });
        calendar.render();
    }

    function abrirDetalleAsistencia(data) {
        $('#detalleSesion').text(data.sesion);
        $('#detalleDocente').text(data.docente);
        $('#detalleDia').text(data.dia);
        $('#detalleHora').text(data.hora);
        $('#detalleCurso').text(data.curso);
        const partesHora = (data.hora || '').split('-');
        const horSalida = partesHora.length > 1 ? partesHora[1].trim() : '-';
        $('#detalleHEntrada').text(data.hrmarcacion || horSalida);
        $('#detalleHSalida').text(horSalida);
        $('#detalleAsistencias').text(alumnosData.length);
        $('#detalleTema').text(data.tema);

        renderizarAsistenciaAlumnos();

        const modal = new bootstrap.Modal(document.getElementById('modalDetalleAsistencia'));
        modal.show();
    }

    function renderizarAsistenciaAlumnos() {
        const tbody = $('#asistenciaAlumnosBody');
        tbody.empty();

        if (alumnosData.length === 0) {
            tbody.html(
                '<tr><td colspan="7" class="text-center text-muted py-4">' +
                '<i class="fas fa-users-slash fa-2x mb-2"></i><br>' +
                'No hay alumnos registrados.' +
                '</td></tr>'
            );
            return;
        }

        alumnosData.forEach((alumno, index) => {
            tbody.append(
                '<tr>' +
                    '<td class="text-center">' + (index + 1) + '</td>' +
                    '<td>' + alumno.cod + '</td>' +
                    '<td>' + alumno.nombres + '</td>' +
                    '<td class="text-center">' + alumno.sec + '</td>' +
                    '<td>' + alumno.responsable + '</td>' +
                    '<td class="text-center">' +
                        (alumno.actFisica ? '<span class="text-success">&#10004;</span>' : '<span class="text-danger">&#10008;</span>') +
                    '</td>' +
                    '<td class="text-center">' +
                        '<input type="checkbox" class="form-check-input check-act-virtual" ' +
                               (alumno.actVirtual ? 'checked' : '') + ' ' +
                               'data-cod="' + alumno.cod + '">' +
                    '</td>' +
                '</tr>'
            );
        });
    }
</script>
@endpush
