@extends('layouts.app')

@section('title', 'Horario Docente')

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

    <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-3" aria-label="Navegación por semana">
        <button type="button" class="btn btn-outline-primary btn-sm" id="semanaActual" aria-label="Ir a la semana actual" disabled>
            <i class="fas fa-calendar-day me-1" aria-hidden="true"></i>Semana actual
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm" id="semanaAnterior" aria-label="Semana anterior" disabled>
            <i class="fas fa-chevron-left" aria-hidden="true"></i>
        </button>
        <span class="fw-semibold text-center" id="rangoSemana" aria-live="polite">Selecciona un semestre</span>
        <button type="button" class="btn btn-outline-primary btn-sm" id="semanaSiguiente" aria-label="Semana siguiente" disabled>
            <i class="fas fa-chevron-right" aria-hidden="true"></i>
        </button>
    </div>

    <div class="card shadow-sm d-none d-lg-block">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-sm mb-0" id="tablaHorario">
                    <thead class="table-dark text-center">
                        <tr>
                            <th style="width: 80px;">Hora</th>
                            <th data-dia="LU">Lunes</th>
                            <th data-dia="MA">Martes</th>
                            <th data-dia="MI">Miércoles</th>
                            <th data-dia="JU">Jueves</th>
                            <th data-dia="VI">Viernes</th>
                            <th data-dia="SA">Sábado</th>
                            <th data-dia="DO">Domingo</th>
                        </tr>
                    </thead>
                    <tbody id="horarioBody">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- En pantallas angostas el horario se muestra como lista de una sola columna -->
    <div id="listaHorario" class="d-lg-none" aria-live="polite"></div>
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

    #listaHorario .item-horario-curso {
        width: 100%;
        padding: 0.75rem 1rem;
        text-align: left;
    }
    #listaHorario .item-horario-curso:hover {
        border-color: var(--bs-primary) !important;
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
    let semestresData = [];
    let semestreSeleccionado = '';
    let inicioSemanaSeleccionada = null;

    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('semestre').addEventListener('change', onCambioSemestre);
        document.getElementById('semanaActual').addEventListener('click', irASemanaActual);
        document.getElementById('semanaAnterior').addEventListener('click', function() { moverSemana(-1); });
        document.getElementById('semanaSiguiente').addEventListener('click', function() { moverSemana(1); });

        generarTablaHorario();
        cargarHorarios();
    });

    async function cargarHorarios() {
        try {
            const respuestaHorarios = await fetch('{{ route('horario.api') }}');
            if (!respuestaHorarios.ok) throw new Error(`HTTP ${respuestaHorarios.status}: ${respuestaHorarios.statusText}`);
            horariosData = await respuestaHorarios.json();

            try {
                const respuestaSemestres = await fetch('{{ route('horario.semestres.api') }}');
                if (respuestaSemestres.ok) semestresData = await respuestaSemestres.json();
            } catch (errorFechas) {
                console.warn('No se pudieron cargar las fechas de los semestres.', errorFechas);
            }

            cargarSemestres();
        } catch (error) {
            console.error('Error al cargar horarios:', error);
            alertify.error('Error al cargar horarios: ' + escaparHtml(error.message));
            horariosData = [];
            semestresData = [];
            renderizarHorario();
            actualizarNavegacionSemana();
            calcularCargaHoraria();
        }
    }

    function onCambioSemestre() {
        semestreSeleccionado = document.getElementById('semestre').value || '';
        inicioSemanaSeleccionada = semanaInicialSemestre();
        renderizarHorario();
        actualizarNavegacionSemana();
        calcularCargaHoraria();
        actualizarEnlacesExportacion();
    }

    function cargarSemestres() {
        const disponibles = new Map(semestresData.map(semestre => [String(semestre.codPeriodo), semestre]));
        horariosData.forEach(horario => {
            const codigo = String(horario.semestre);
            if (!disponibles.has(codigo)) disponibles.set(codigo, { codPeriodo: codigo, fecInicio: null, fecFinal: null });
        });
        semestresData = [...disponibles.values()].sort((a, b) => String(b.codPeriodo).localeCompare(String(a.codPeriodo)));
        const semestres = semestresData.map(semestre => String(semestre.codPeriodo));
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

    function fechaLocal(iso) {
        const partes = String(iso || '').slice(0, 10).split('-').map(Number);
        return partes.length === 3 && partes.every(Number.isFinite)
            ? new Date(partes[0], partes[1] - 1, partes[2])
            : null;
    }

    function sumarDias(fecha, dias) {
        const resultado = new Date(fecha.getFullYear(), fecha.getMonth(), fecha.getDate());
        resultado.setDate(resultado.getDate() + dias);
        return resultado;
    }

    function lunesDe(fecha) {
        const dia = (fecha.getDay() + 6) % 7;
        return sumarDias(fecha, -dia);
    }

    function semestreSeleccionadoData() {
        return semestresData.find(semestre => String(semestre.codPeriodo) === semestreSeleccionado);
    }

    function semanaInicialSemestre() {
        const semestre = semestreSeleccionadoData();
        const inicio = fechaLocal(semestre?.fecInicio);
        const fin = fechaLocal(semestre?.fecFinal);

        if (!inicio || !fin) return null;

        const hoy = new Date();
        const lunesHoy = lunesDe(hoy);
        const domingoHoy = sumarDias(lunesHoy, 6);

        if (domingoHoy >= inicio && lunesHoy <= fin) return lunesHoy;

        return lunesDe(inicio);
    }

    function actualizarNavegacionSemana() {
        const semestre = semestreSeleccionadoData();
        const inicio = fechaLocal(semestre?.fecInicio);
        const fin = fechaLocal(semestre?.fecFinal);
        const etiqueta = document.getElementById('rangoSemana');
        const actual = document.getElementById('semanaActual');
        const anterior = document.getElementById('semanaAnterior');
        const siguiente = document.getElementById('semanaSiguiente');
        const dias = ['LU', 'MA', 'MI', 'JU', 'VI', 'SA', 'DO'];
        const nombres = DIAS_LABELS;

        if (!inicioSemanaSeleccionada || !inicio || !fin) {
            etiqueta.textContent = semestreSeleccionado ? 'Fechas del semestre no disponibles' : 'Selecciona un semestre';
            actual.disabled = true;
            anterior.disabled = true;
            siguiente.disabled = true;
            return;
        }

        const domingo = sumarDias(inicioSemanaSeleccionada, 6);
        const desde = inicioSemanaSeleccionada < inicio ? inicio : inicioSemanaSeleccionada;
        const hasta = domingo > fin ? fin : domingo;
        const formato = fecha => fecha.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit', year: 'numeric' });
        etiqueta.textContent = `Semana del ${formato(desde)} al ${formato(hasta)}`;
        actual.disabled = !semestreParaFechaActual();
        anterior.disabled = sumarDias(inicioSemanaSeleccionada, -1) < inicio;
        siguiente.disabled = sumarDias(inicioSemanaSeleccionada, 7) > fin;

        document.querySelectorAll('#tablaHorario thead th[data-dia]').forEach(function(cabecera) {
            const codigo = cabecera.dataset.dia;
            const indice = dias.indexOf(codigo);
            const fecha = sumarDias(inicioSemanaSeleccionada, indice);
            cabecera.textContent = fecha < inicio || fecha > fin
                ? nombres[codigo]
                : `${nombres[codigo]} ${fecha.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit' })}`;
            cabecera.classList.toggle('text-muted', fecha < inicio || fecha > fin);
        });
    }

    function semestreParaFechaActual() {
        const hoy = new Date();
        hoy.setHours(0, 0, 0, 0);
        const disponibles = semestresData.filter(semestre => dentroDelRango(semestre, hoy));

        return disponibles.find(semestre => semestre.periodoActual) || disponibles[0] || null;
    }

    function dentroDelRango(semestre, fecha) {
        const inicio = fechaLocal(semestre?.fecInicio);
        const fin = fechaLocal(semestre?.fecFinal);

        return inicio !== null && fin !== null && fecha >= inicio && fecha <= fin;
    }

    function irASemanaActual() {
        const semestre = semestreParaFechaActual();

        if (!semestre) {
            alertify.warning('La semana actual no está dentro de los semestres disponibles.');
            return;
        }

        document.getElementById('semestre').value = String(semestre.codPeriodo);
        onCambioSemestre();
    }

    function moverSemana(direccion) {
        if (!inicioSemanaSeleccionada) return;

        inicioSemanaSeleccionada = sumarDias(inicioSemanaSeleccionada, direccion * 7);
        renderizarHorario();
        actualizarNavegacionSemana();
    }

    function fechaDiaHorario(codigo) {
        const dias = ['LU', 'MA', 'MI', 'JU', 'VI', 'SA', 'DO'];
        const indice = dias.indexOf(codigo);

        return indice === -1 || !inicioSemanaSeleccionada ? null : sumarDias(inicioSemanaSeleccionada, indice);
    }

    function dentroDelSemestre(fecha) {
        const semestre = semestreSeleccionadoData();
        const inicio = fechaLocal(semestre?.fecInicio);
        const fin = fechaLocal(semestre?.fecFinal);

        if (!inicio || !fin) return true;

        return fecha !== null && fecha >= inicio && fecha <= fin;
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

        renderizarListaHorario(data);

        if (data.length === 0) {
            document.getElementById('horarioBody').innerHTML =
                '<tr><td colspan="8" class="text-center text-muted py-4">' +
                '<i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>' +
                'No existen horarios disponibles para el semestre seleccionado.' +
                '</td></tr>';
            return;
        }

        data.forEach(function(horario) {
            const fechaHorario = fechaDiaHorario(horario.dia);
            if (semestreSeleccionadoData() && !dentroDelSemestre(fechaHorario)) return;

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

    function renderizarListaHorario(data) {
        const contenedor = document.getElementById('listaHorario');
        if (!contenedor) return;

        const vacio = '<div class="alert alert-light border text-center text-muted mb-0">' +
            '<i class="fas fa-calendar-times fa-2x mb-2 d-block"></i>' +
            'No existen horarios disponibles para el semestre seleccionado.' +
            '</div>';

        if (data.length === 0) {
            contenedor.innerHTML = vacio;
            return;
        }

        const dias = ['LU', 'MA', 'MI', 'JU', 'VI', 'SA', 'DO'];
        const ordenados = data.slice().sort(function(a, b) {
            const diferenciaDia = dias.indexOf(a.dia) - dias.indexOf(b.dia);
            return diferenciaDia !== 0 ? diferenciaDia : parseInt(a.hora) - parseInt(b.hora);
        });

        let html = '';
        ordenados.forEach(function(horario) {
            const fecha = fechaDiaHorario(horario.dia);
            if (semestreSeleccionadoData() && !dentroDelSemestre(fecha)) return;

            const partes = horario.hora.split('-');
            const dia = DIAS_LABELS[horario.dia] || horario.dia;
            const fechaTexto = fecha ? ' ' + fecha.toLocaleDateString('es-PE', { day: '2-digit', month: '2-digit' }) : '';
            const esPractica = horario.teopra === 'P';
            const badgeClass = esPractica ? 'bg-warning text-dark' : 'bg-primary';
            const tipoLabel = esPractica ? 'Práctica' : 'Teoría';

            html +=
                '<button type="button" class="list-group-item list-group-item-action item-horario-curso w-100 rounded border mb-2" ' +
                    'data-codcurso="' + escaparHtml(horario.codCurso) + '" ' +
                    'data-seccurso="' + escaparHtml(horario.secCurso) + '" ' +
                    'data-semestre="' + escaparHtml(horario.semestre) + '">' +
                    '<div class="d-flex justify-content-between align-items-start gap-2">' +
                        '<div>' +
                            '<div class="fw-semibold">' + escaparHtml(dia) + fechaTexto + '</div>' +
                            '<div class="small text-muted">' + escaparHtml(partes[0]) + ':00 - ' + escaparHtml(partes[1]) + ':00 · Aula ' + escaparHtml(horario.codAula) + '</div>' +
                        '</div>' +
                        '<span class="badge ' + badgeClass + '">' + tipoLabel + '</span>' +
                    '</div>' +
                    '<div class="d-flex justify-content-between align-items-center mt-2">' +
                        '<strong>' + escaparHtml(horario.codCurso) + '-' + escaparHtml(horario.secCurso) + '</strong>' +
                        '<span class="small text-primary"><i class="fas fa-users me-1"></i>Ver alumnos</span>' +
                    '</div>' +
                '</button>';
        });

        contenedor.innerHTML = html || vacio;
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
        const celda = e.target.closest('.celda-horario.celda-curso, .item-horario-curso');
        if (!celda || !celda.dataset.codcurso) return;
        abrirModalAlumnos(celda.dataset.codcurso, celda.dataset.seccurso, celda.dataset.semestre);
    });
</script>
@endpush
