@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Horario Docente</h4>
        <button class="btn btn-danger btn-sm">
            <i class="fas fa-file-pdf me-1"></i>Descargar PDF
        </button>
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
                        <button class="btn btn-danger btn-sm me-2">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </button>
                        <button class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel me-1"></i>EXCEL
                        </button>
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
                                <th>Email</th>
                                <th style="width: 50px;">
                                    <input type="checkbox" id="selectAllAlumnos" class="form-check-input">
                                </th>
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

@push('scripts')
<script>
    const HORA_INICIO = 7;
    const HORA_FIN = 23;
    const DIAS = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
    const DIAS_LABELS = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];

    let semestresData = [];
    let horariosData = [];

    // Inicializar Select2
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            language: {
                noResults: function() {
                    return "No se encontraron resultados";
                }
            }
        });

        cargarSemestres();
        generarTablaHorario();

        $('#semestre').on('change', function() {
            const semestre = $(this).val();
            if (semestre) {
                cargarHorarios(semestre);
            }
        });

        $('#selectAllAlumnos').on('change', function() {
            const checked = $(this).prop('checked');
            $('#alumnosBody input[type="checkbox"]').prop('checked', checked);
        });
    });

    async function cargarSemestres() {
        try {
            const response = await fetch('/json/semestres.json');
            if (!response.ok) throw new Error('Error al cargar semestres');
            semestresData = await response.json();

            const select = $('#semestre');
            select.append('<option value="">Seleccionar semestre</option>');
            semestresData.forEach(sem => {
                select.append(`<option value="${sem.codigo}">${sem.nombre}</option>`);
            });

            if (semestresData.length > 0) {
                select.val(semestresData[0].codigo).trigger('change');
            }
        } catch (error) {
            console.error('Error:', error);
            alertify.error('Error al cargar semestres');
        }
    }

    async function cargarHorarios(semestre) {
        try {
            const response = await fetch(`/horario/docente/data?semestre=${semestre}`);
            if (!response.ok) throw new Error('Error al cargar horarios');
            horariosData = await response.json();
            renderizarHorario();
            calcularCargaHoraria();
        } catch (error) {
            console.error('Error:', error);
            alertify.error('Error al cargar horarios');
            horariosData = [];
            renderizarHorario();
        }
    }

    function generarTablaHorario() {
        const tbody = $('#horarioBody');
        tbody.empty();

        for (let hora = HORA_INICIO; hora < HORA_FIN; hora++) {
            const horaInicio = String(hora).padStart(2, '0') + ':00';
            const horaFin = String(hora + 1).padStart(2, '0') + ':00';
            const labelHora = `${horaInicio} - ${horaFin}`;

            let row = `<tr>`;
            row += `<td class="text-center align-middle"><small>${labelHora}</small></td>`;

            DIAS.forEach(dia => {
                row += `<td class="celda-horario p-1" data-hora="${hora}" data-dia="${dia}"></td>`;
            });

            row += `</tr>`;
            tbody.append(row);
        }
    }

    function renderizarHorario() {
        $('.celda-horario').empty().removeClass('table-info');

        horariosData.forEach(horario => {
            const horaInicio = parseInt(horario.horaInicio.split(':')[0]);
            const horaFin = parseInt(horario.horaFin.split(':')[0]);
            const dia = horario.dia.toLowerCase();

            for (let hora = horaInicio; hora < horaFin; hora++) {
                const celda = $(`.celda-horario[data-hora="${hora}"][data-dia="${dia}"]`);
                if (celda.length) {
                    if (hora === horaInicio) {
                        celda.addClass('table-info');
                        celda.html(`
                            <div class="text-center small cursor-pointer" 
                                 data-codcurso="${horario.codCurso}" 
                                 data-seccurso="${horario.secCurso}"
                                 data-semestre="${$('#semestre').val()}">
                                <strong>${horario.codCurso}</strong><br>
                                <small>${horario.codAula}</small>
                            </div>
                        `);
                    } else {
                        celda.addClass('table-info');
                    }
                }
            }
        });

        // Evento click en celdas con clase
        $('.celda-horario .cursor-pointer').on('click', function() {
            const codCurso = $(this).data('codcurso');
            const secCurso = $(this).data('seccurso');
            const semestre = $(this).data('semestre');
            abrirModalAlumnos(codCurso, secCurso, semestre);
        });
    }

    function calcularCargaHoraria() {
        let totalHoras = 0;
        horariosData.forEach(h => {
            const inicio = parseInt(h.horaInicio.split(':')[0]);
            const fin = parseInt(h.horaFin.split(':')[0]);
            totalHoras += (fin - inicio);
        });
        $('#cargaHoraria').text(`${totalHoras} HRS`);
    }

    async function abrirModalAlumnos(codCurso, secCurso, semestre) {
        try {
            const response = await fetch(`/horario/docente/alumnos?codCurso=${codCurso}&secCurso=${secCurso}&semestre=${semestre}`);
            if (!response.ok) throw new Error('Error al cargar alumnos');
            const data = await response.json();

            $('#modalAlumnosLabel').text(`${codCurso} - ${secCurso} | ${semestre}`);
            $('#cantidadAlumnos').text(data.alumnos.length);

            const tbody = $('#alumnosBody');
            tbody.empty();

            data.alumnos.forEach((alumno, index) => {
                tbody.append(`
                    <tr>
                        <td class="text-center">${index + 1}</td>
                        <td>${alumno.apellidos} ${alumno.nombres}</td>
                        <td class="text-center">${alumno.condicion}</td>
                        <td class="text-center">${alumno.especialidad}</td>
                        <td>${alumno.codigo}</td>
                        <td>${alumno.email}</td>
                        <td class="text-center">
                            <input type="checkbox" class="form-check-input alumno-check">
                        </td>
                    </tr>
                `);
            });

            const modal = new bootstrap.Modal(document.getElementById('modalAlumnos'));
            modal.show();
        } catch (error) {
            console.error('Error:', error);
            alertify.error('Error al cargar alumnos');
        }
    }
</script>
@endpush
