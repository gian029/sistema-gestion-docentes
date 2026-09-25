@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Horario Docente</h4>
        <a href="{{ route('export.horario.pdf') }}" class="btn btn-danger btn-sm" id="btnExportHorarioPdf">
            <i class="fas fa-file-pdf me-1"></i>Descargar PDF
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <label for="semestre" class="form-label">Semestre</label>
            <select id="semestre" class="form-select select2">
                <option value="">Seleccionar semestre</option>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end">
            <span class="badge bg-success fs-6" id="badgeDefinitivo">DEFINITIVO</span>
        </div>
        <div class="col-md-5 text-end">
            <span class="text-muted">CARGA HORARIA: </span>
            <span class="fw-bold text-primary" id="cargaHoraria">0 HRS</span>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0" id="tablaHorario">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 80px;">Hora</th>
                            <th>Lunes</th>
                            <th>Martes</th>
                            <th>Miércoles</th>
                            <th>Jueves</th>
                            <th>Viernes</th>
                            <th>Sábado</th>
                            <th>Domingo</th>
                        </tr>
                    </thead>
                    <tbody id="horarioBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Alumnos -->
<div class="modal fade" id="modalAlumnos" tabindex="-1" aria-labelledby="modalAlumnosLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAlumnosLabel">Curso - Sección | Semestre</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted">Cantidad de alumnos: <strong id="cantidadAlumnos">0</strong></span>
                    <div>
                        <a href="{{ route('export.horario.pdf') }}" class="btn btn-danger btn-sm me-2 btn-export-horario">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </a>
                        <a href="{{ route('export.horario.excel') }}" class="btn btn-success btn-sm btn-export-horario">
                            <i class="fas fa-file-excel me-1"></i>EXCEL
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover" id="tablaAlumnos">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Alumno (Apellidos y Nombres)</th>
                                <th style="width: 80px;">Cond.</th>
                                <th style="width: 80px;">Esp.</th>
                                <th style="width: 100px;">Código</th>
                                <th style="width: 120px;">Email</th>
                            </tr>
                        </thead>
                        <tbody id="alumnosBody">
                        </tbody>
                    </table>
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
    .celda-horario.celda-curso {
        cursor: pointer;
        transition: background-color 0.15s;
        border-radius: 4px;
    }
    .celda-horario.celda-curso:hover {
        background-color: rgba(78, 115, 223, 0.15) !important;
        box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    }
</style>
@endpush

@push('scripts')
<script>
    const HORA_INICIO = 7;
    const HORA_FIN = 23;
    const DIAS_MAP = { 'LU': 'lunes', 'MA': 'martes', 'MI': 'miercoles', 'JU': 'jueves', 'VI': 'viernes', 'SA': 'sabado', 'DO': 'domingo' };
    const DIAS_LABELS = { 'LU': 'Lunes', 'MA': 'Martes', 'MI': 'Miércoles', 'JU': 'Jueves', 'VI': 'Viernes', 'SA': 'Sábado', 'DO': 'Domingo' };

    let horariosData = [];
    let semestreSeleccionado = '';

    $(document).ready(function() {
        $('.select2').select2({ width: '100%' });

        generarTablaHorario();
        cargarHorarios();
    });

    async function cargarHorarios() {
        try {
            const response = await fetch('{{ route('horario.api') }}');
            if (!response.ok) throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            horariosData = await response.json();
            cargarSemestres();
        } catch (error) {
            console.error('Error al cargar horarios:', error);
            alertify.error('Error al cargar horarios: ' + error.message);
            horariosData = [];
            renderizarHorario();
            calcularCargaHoraria();
        }
    }

    function cargarSemestres() {
        const semestres = [...new Set(horariosData.map(h => String(h.semestre)))].sort().reverse();
        const select = $('#semestre');
        select.empty().append('<option value="">Seleccionar semestre</option>');
        semestres.forEach(sem => {
            select.append(`<option value="${sem}">${sem}</option>`);
        });
        select.val(semestres[0] || '');
        $('#semestre').on('change', function() {
            semestreSeleccionado = $(this).val() || '';
            renderizarHorario();
            calcularCargaHoraria();
            actualizarEnlacesExportacion();
        }).trigger('change');
    }

    function actualizarEnlacesExportacion() {
        const sem = semestreSeleccionado;
        const anexo = sem ? '?semestre=' + encodeURIComponent(sem) : '';
        $('#btnExportHorarioPdf').attr('href', '{{ route('export.horario.pdf') }}' + anexo);
        $('.btn-export-horario').each(function() {
            const base = $(this).attr('href').split('?')[0];
            $(this).attr('href', base + anexo);
        });
    }

    function generarTablaHorario() {
        const tbody = $('#horarioBody');
        tbody.empty();
        for (let h = HORA_INICIO; h < HORA_FIN; h++) {
            const hi = String(h).padStart(2, '0') + ':00';
            const hf = String(h + 1).padStart(2, '0') + ':00';
            let row = `<tr><td class="text-center align-middle"><small>${hi} - ${hf}</small></td>`;
            Object.keys(DIAS_MAP).forEach(dia => {
                row += `<td class="celda-horario p-1" data-hora="${h}" data-dia="${dia}"></td>`;
            });
            row += '</tr>';
            tbody.append(row);
        }
    }

    function horariosFiltrados() {
        if (!semestreSeleccionado) return horariosData;
        return horariosData.filter(h => String(h.semestre) === semestreSeleccionado);
    }

    function renderizarHorario() {
        $('.celda-horario')
            .empty()
            .removeClass('table-info table-warning celda-curso')
            .removeAttr('style')
            .removeData('codcurso seccurso semestre');

        const data = horariosFiltrados();

        if (data.length === 0) {
            $('#horarioBody').html(
                '<tr><td colspan="8" class="text-center text-muted py-4">' +
                '<i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>' +
                'No existen horarios disponibles para el semestre seleccionado.' +
                '</td></tr>'
            );
            return;
        }

        data.forEach(function(horario) {
            const partes = horario.hora.split('-');
            const horaInicio = parseInt(partes[0]);
            const horaFin = parseInt(partes[1]);
            const diaCodigo = horario.dia;

            for (let h = horaInicio; h < horaFin; h++) {
                const celda = $(`.celda-horario[data-hora="${h}"][data-dia="${diaCodigo}"]`);
                if (!celda.length) continue;

                celda.addClass('table-info');

                if (h === horaInicio) {
                    const esPractica = horario.teopra === 'P';
                    const badgeClass = esPractica ? 'bg-warning text-dark' : 'bg-primary';
                    const tipoLabel = esPractica ? 'Práctica' : 'Teoría';

                    celda
                        .addClass('celda-curso')
                        .css('cursor', 'pointer')
                        .data('codcurso', horario.codCurso)
                        .data('seccurso', horario.secCurso)
                        .data('semestre', horario.semestre);

                    celda.html(
                        '<div class="text-center small">' +
                            '<strong>' + horario.codCurso + '-' + horario.secCurso + '</strong><br>' +
                            '<small class="text-muted">' + horario.codAula + '</small><br>' +
                            '<span class="badge ' + badgeClass + '" style="font-size:0.6rem">' + tipoLabel + '</span>' +
                        '</div>'
                    );
                }
            }
        });

        $('.celda-horario.celda-curso').off('click').on('click', function() {
            const codCurso = $(this).data('codcurso');
            const secCurso = $(this).data('seccurso');
            const semestre = $(this).data('semestre');
            abrirModalAlumnos(codCurso, secCurso, semestre);
        });
    }

    function calcularCargaHoraria() {
        let totalHoras = 0;
        horariosFiltrados().forEach(function(h) {
            const partes = h.hora.split('-');
            totalHoras += parseInt(partes[1]) - parseInt(partes[0]);
        });
        $('#cargaHoraria').text(totalHoras + ' HRS');
    }

    async function abrirModalAlumnos(codCurso, secCurso, semestre) {
        try {
            const params = new URLSearchParams({ semestre, codCurso, secCurso });
            const response = await fetch('{{ route('horario.alumnos.api') }}?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            if (!response.ok) throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            const grupo = await response.json();

            if (!grupo || !grupo.alumnos || grupo.alumnos.length === 0) {
                alertify.warning('No se encontraron alumnos para ' + codCurso + '-' + secCurso);
                return;
            }

            $('#modalAlumnosLabel').text(grupo.codCurso + '-' + grupo.secCurso + ' / ' + grupo.codAula + ' | ' + grupo.semestre);
            $('#cantidadAlumnos').text(grupo.alumnos.length);

            const tbody = $('#alumnosBody');
            tbody.empty();

            grupo.alumnos.forEach(function(alumno, i) {
                tbody.append(
                    '<tr>' +
                        '<td class="text-center">' + (i + 1) + '</td>' +
                        '<td>' + alumno.apellidos + ', ' + alumno.nombres + '</td>' +
                        '<td class="text-center">' + alumno.condicion + '</td>' +
                        '<td class="text-center">' + alumno.especialidad + '</td>' +
                        '<td>' + alumno.cod + '</td>' +
                        '<td><a href="mailto:' + alumno.email + '" class="btn btn-outline-primary btn-sm" title="Enviar correo"><i class="fas fa-envelope"></i></a></td>' +
                    '</tr>'
                );
            });

            const modal = new bootstrap.Modal(document.getElementById('modalAlumnos'));
            modal.show();
        } catch (error) {
            console.error('Error al cargar alumnos:', error);
            alertify.error('Error al cargar alumnos: ' + error.message);
        }
    }
</script>
@endpush
