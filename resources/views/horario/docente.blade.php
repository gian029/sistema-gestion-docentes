@extends('layouts.app')

@section('content')
<div class="container-fluid">
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Horario Docente</h4>
    <a href="{{ route('export.horario.pdf') }}" class="btn btn-danger btn-sm" id="btnExportHorarioPdf">
        <i class="fas fa-file-pdf me-1"></i>Descargar PDF
    </a>
</div>

    <div class="row mb-4">
        <div class="col-md-4">
            <label for="semestre" class="form-label">Semestre</label>
            <select id="semestre" class="form-select">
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
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <span class="text-muted">Cantidad de alumnos: <strong id="cantidadAlumnos">0</strong></span>
    <div class="d-flex gap-2">
        <a href="{{ route('export.horario.pdf') }}" class="btn btn-danger btn-sm btn-export-horario">
            <i class="fas fa-file-pdf me-1"></i>PDF
        </a>
        <a href="{{ route('export.horario.excel') }}" class="btn btn-primary btn-sm btn-export-horario">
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
        background-color: rgba(18, 118, 168, 0.15) !important;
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

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('semestre').addEventListener('change', onCambioSemestre);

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
            alertify.error('Error al cargar horarios: ' + escaparHtml(error.message));
            horariosData = [];
            renderizarHorario();
            calcularCargaHoraria();
        }
    }

    function onCambioSemestre() {
        semestreSeleccionado = document.getElementById('semestre').value || '';
        renderizarHorario();
        calcularCargaHoraria();
        actualizarEnlacesExportacion();
    }

    function cargarSemestres() {
        const semestres = [...new Set(horariosData.map(h => String(h.semestre)))].sort().reverse();
        const select = document.getElementById('semestre');
        select.innerHTML = '<option value="">Seleccionar semestre</option>';
        semestres.forEach(sem => {
            const opcion = document.createElement('option');
            opcion.value = sem;
            opcion.textContent = sem;
            select.appendChild(opcion);
        });
        select.value = semestres[0] || '';
        onCambioSemestre();
    }

    function actualizarEnlacesExportacion() {
        const anexo = semestreSeleccionado ? '?semestre=' + encodeURIComponent(semestreSeleccionado) : '';
        document.getElementById('btnExportHorarioPdf').setAttribute('href', '{{ route('export.horario.pdf') }}' + anexo);
        document.querySelectorAll('.btn-export-horario').forEach(function(enlace) {
            const base = enlace.getAttribute('href').split('?')[0];
            enlace.setAttribute('href', base + anexo);
        });
    }

    function generarTablaHorario() {
        const tbody = document.getElementById('horarioBody');
        let html = '';
        for (let h = HORA_INICIO; h < HORA_FIN; h++) {
            const hi = String(h).padStart(2, '0') + ':00';
            const hf = String(h + 1).padStart(2, '0') + ':00';
            let row = `<tr><td class="text-center align-middle"><small>${hi} - ${hf}</small></td>`;
            Object.keys(DIAS_MAP).forEach(dia => {
                row += `<td class="celda-horario p-1" data-hora="${h}" data-dia="${dia}"></td>`;
            });
            row += '</tr>';
            html += row;
        }
        tbody.innerHTML = html;
    }

    function horariosFiltrados() {
        if (!semestreSeleccionado) return horariosData;
        return horariosData.filter(h => String(h.semestre) === semestreSeleccionado);
    }

    function renderizarHorario() {
        document.querySelectorAll('.celda-horario').forEach(function(celda) {
            celda.innerHTML = '';
            celda.classList.remove('table-info', 'table-warning', 'celda-curso');
            celda.style.cssText = '';
            celda.removeAttribute('data-codcurso');
            celda.removeAttribute('data-seccurso');
            celda.removeAttribute('data-semestre');
        });

        const data = horariosFiltrados();

        if (data.length === 0) {
            document.getElementById('horarioBody').innerHTML =
                '<tr><td colspan="8" class="text-center text-muted py-4">' +
                '<i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>' +
                'No existen horarios disponibles para el semestre seleccionado.' +
                '</td></tr>';
            return;
        }

        data.forEach(function(horario) {
            const partes = horario.hora.split('-');
            const horaInicio = parseInt(partes[0]);
            const horaFin = parseInt(partes[1]);
            const diaCodigo = horario.dia;

            for (let h = horaInicio; h < horaFin; h++) {
                const celda = document.querySelector(`.celda-horario[data-hora="${h}"][data-dia="${diaCodigo}"]`);
                if (!celda) continue;

                celda.classList.add('table-info');

                if (h === horaInicio) {
                    const esPractica = horario.teopra === 'P';
                    const badgeClass = esPractica ? 'bg-warning text-dark' : 'bg-primary';
                    const tipoLabel = esPractica ? 'Práctica' : 'Teoría';

                    celda.classList.add('celda-curso');
                    celda.style.cursor = 'pointer';
                    celda.dataset.codcurso = horario.codCurso;
                    celda.dataset.seccurso = horario.secCurso;
                    celda.dataset.semestre = horario.semestre;

                    celda.innerHTML =
                        '<div class="text-center small">' +
                            '<strong>' + escaparHtml(horario.codCurso) + '-' + escaparHtml(horario.secCurso) + '</strong><br>' +
                            '<small class="text-muted">' + escaparHtml(horario.codAula) + '</small><br>' +
                            '<span class="badge ' + badgeClass + '" style="font-size:0.6rem">' + tipoLabel + '</span>' +
                        '</div>';
                }
            }
        });
    }

    function calcularCargaHoraria() {
        let totalHoras = 0;
        horariosFiltrados().forEach(function(h) {
            const partes = h.hora.split('-');
            totalHoras += parseInt(partes[1]) - parseInt(partes[0]);
        });
        document.getElementById('cargaHoraria').textContent = totalHoras + ' HRS';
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
                alertify.warning('No se encontraron alumnos para ' + escaparHtml(codCurso) + '-' + escaparHtml(secCurso));
                return;
            }

            document.getElementById('modalAlumnosLabel').textContent = grupo.codCurso + '-' + grupo.secCurso + ' / ' + grupo.codAula + ' | ' + grupo.semestre;
            document.getElementById('cantidadAlumnos').textContent = grupo.alumnos.length;

            const tbody = document.getElementById('alumnosBody');
            let html = '';

            grupo.alumnos.forEach(function(alumno, i) {
                html +=
                    '<tr>' +
                        '<td class="text-center">' + (i + 1) + '</td>' +
                        '<td>' + escaparHtml(alumno.apellidos) + ', ' + escaparHtml(alumno.nombres) + '</td>' +
                        '<td class="text-center">' + escaparHtml(alumno.condicion) + '</td>' +
                        '<td class="text-center">' + escaparHtml(alumno.especialidad) + '</td>' +
                        '<td>' + escaparHtml(alumno.cod) + '</td>' +
                        '<td>' + (correoSeguro(alumno.email)
                            ? '<a href="mailto:' + escaparHtml(correoSeguro(alumno.email)) + '" class="btn btn-outline-primary btn-sm" title="Enviar correo"><i class="fas fa-envelope"></i></a>'
                            : '<span class="text-muted">-</span>') + '</td>' +
                    '</tr>';
            });
            tbody.innerHTML = html;

            const modal = new bootstrap.Modal(document.getElementById('modalAlumnos'));
            modal.show();
        } catch (error) {
            console.error('Error al cargar alumnos:', error);
            alertify.error('Error al cargar alumnos: ' + escaparHtml(error.message));
        }
    }

    document.addEventListener('click', function(e) {
        const celda = e.target.closest('.celda-horario.celda-curso');
        if (!celda) return;
        abrirModalAlumnos(celda.dataset.codcurso, celda.dataset.seccurso, celda.dataset.semestre);
    });
</script>
@endpush
