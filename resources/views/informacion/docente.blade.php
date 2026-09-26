@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Encabezado: Foto + Nombre/DNI + Botones -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="bg-light rounded d-flex align-items-center justify-content-center border position-relative overflow-hidden"
                         style="width: 120px; height: 120px; cursor: pointer;"
                         id="fotoDocenteBox" title="Haz clic para agregar foto">
                        <i class="fas fa-user fa-4x text-muted" id="fotoDocentePlaceholder"></i>
                        <img id="fotoDocenteImg" src="#" alt="Foto del docente"
                             style="width: 100%; height: 100%; object-fit: cover; display: none;">
                        <span class="badge bg-dark position-absolute bottom-0 end-0 m-1">
                            <i class="fas fa-camera"></i>
                        </span>
                    </div>
                    <input type="file" id="fotoDocenteInput" accept="image/*" class="d-none">
                </div>
                <div class="col">
                    <h4 class="mb-1" id="docenteNombre">-</h4>
                    <p class="text-muted mb-2">DNI: <strong id="docenteDni">-</strong></p>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="btn btn-primary btn-sm" id="btnActualizar">
                            <i class="fas fa-sync-alt me-1"></i>Actualizar
                        </button>
                        <a href="{{ route('export.informacion.pdf') }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf me-1"></i>Generar PDF
                        </a>
                        <a href="{{ route('export.informacion.excel') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel me-1"></i>Excel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pestañas -->
    <ul class="nav nav-tabs" id="infoTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#primer" type="button" role="tab">1er</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#segundo" type="button" role="tab">2do</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tercer" type="button" role="tab">3er</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#cuarto" type="button" role="tab">4to</button>
        </li>
    </ul>

    <div class="tab-content border border-top-0 rounded-bottom p-3" id="infoTabsContent">

        <!-- Pestaña 1er: DATOS PERSONALES -->
        <div class="tab-pane fade show active" id="primer" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-user me-2"></i>DATOS PERSONALES</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Sexo</label>
                            <select class="form-select" id="sexo">
                                <option value="">Seleccionar</option>
                                <option value="M">Masculino</option>
                                <option value="F">Femenino</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Nacimiento <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="fechaNacimiento">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">DNI <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="dni" maxlength="8">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Teléfono Fijo</label>
                            <input type="text" class="form-control" id="telefonoFijo">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Celular <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="celular" maxlength="9">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">RUC</label>
                            <input type="text" class="form-control" id="ruc" maxlength="11">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Lib. Militar</label>
                            <input type="text" class="form-control" id="libMilitar">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Brevete</label>
                            <input type="text" class="form-control" id="brevete">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Categoría</label>
                            <select class="form-select" id="categoria">
                                <option value="">Seleccionar</option>
                                <option value="PRINCIPAL">Principal</option>
                                <option value="ASOCIADO">Asociado</option>
                                <option value="AUXILIAR">Auxiliar</option>
                                <option value="SIN_CATEGORIA">Sin Categoría</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">¿Cuenta con vehículo?</label>
                            <div class="d-flex gap-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tieneVehiculo" id="vehiculoSi" value="S">
                                    <label class="form-check-label" for="vehiculoSi">Sí</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tieneVehiculo" id="vehiculoNo" value="N" checked>
                                    <label class="form-check-label" for="vehiculoNo">No</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 div-vehiculo" style="display: none;">
                            <label class="form-label">Modelo</label>
                            <input type="text" class="form-control" id="vehiculoModelo">
                        </div>
                        <div class="col-md-3 div-vehiculo" style="display: none;">
                            <label class="form-label">Placa</label>
                            <input type="text" class="form-control" id="vehiculoPlaca">
                        </div>
                        <div class="col-md-2 div-vehiculo" style="display: none;">
                            <label class="form-label">Año</label>
                            <input type="number" class="form-control" id="vehiculoAnio" min="1900" max="2099">
                        </div>
                        <div class="col-md-2 div-vehiculo" style="display: none;">
                            <label class="form-label">Color</label>
                            <input type="text" class="form-control" id="vehiculoColor">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Estado Civil</label>
                            <select class="form-select" id="estadoCivil">
                                <option value="">Seleccionar</option>
                                <option value="S">Soltero(a)</option>
                                <option value="C">Casado(a)</option>
                                <option value="D">Divorciado(a)</option>
                                <option value="V">Viudo(a)</option>
                                <option value="U">Unión Libre</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Fecha Matrimonio</label>
                            <input type="date" class="form-control" id="fechaMatrimonio">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Grupo Sanguíneo</label>
                            <select class="form-select" id="grupoSanguineo">
                                <option value="">Seleccionar</option>
                                <option value="A+">A+</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B-">B-</option>
                                <option value="AB+">AB+</option>
                                <option value="AB-">AB-</option>
                                <option value="O+">O+</option>
                                <option value="O-">O-</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña 2do: LUGAR DE NACIMIENTO + DOMICILIO -->
        <div class="tab-pane fade" id="segundo" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>LUGAR DE NACIMIENTO</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">País</label>
                            <select class="form-select" id="paisNacimiento">
                                <option value="">Seleccionar</option>
                                <option value="PERU">Perú</option>
                                <option value="COLOMBIA">Colombia</option>
                                <option value="CHILE">Chile</option>
                                <option value="ARGENTINA">Argentina</option>
                                <option value="BRASIL">Brasil</option>
                                <option value="OTRO">Otro</option>
                            </select>
                        </div>
                        <div class="col-md-3 div-departamento">
                            <label class="form-label">Departamento</label>
                            <select class="form-select" id="departamentoNacimiento">
                                <option value="">Seleccionar</option>
                            </select>
                        </div>
                        <div class="col-md-3 div-provincia">
                            <label class="form-label">Provincia</label>
                            <select class="form-select" id="provinciaNacimiento">
                                <option value="">Seleccionar</option>
                            </select>
                        </div>
                        <div class="col-md-3 div-distrito">
                            <label class="form-label">Distrito</label>
                            <select class="form-select" id="distritoNacimiento">
                                <option value="">Seleccionar</option>
                            </select>
                        </div>
                        <div class="col-md-12 div-direccion-extranjera" style="display: none;">
                            <label class="form-label">Dirección Extranjera</label>
                            <input type="text" class="form-control" id="direccionExtranjeraNacimiento">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-home me-2"></i>DOMICILIO</h6>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalDomicilio">
                        <i class="fas fa-plus me-1"></i>AÑADIR REGISTRO
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0" id="tablaDomicilio">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">Orden</th>
                                    <th>País</th>
                                    <th>Dir. Extranjera</th>
                                    <th>Departamento</th>
                                    <th>Provincia</th>
                                    <th>Distrito</th>
                                    <th>Tipo Vía</th>
                                    <th>Nombre Vía</th>
                                    <th>Tipo</th>
                                    <th>Nº Inmueble</th>
                                    <th style="width: 80px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody id="domicilioBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña 3er: FORMACIÓN PROFESIONAL -->
        <div class="tab-pane fade" id="tercer" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>FORMACIÓN PROFESIONAL</h6>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalFormacion">
                        <i class="fas fa-plus me-1"></i>AÑADIR REGISTRO
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0" id="tablaFormacion">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">Orden</th>
                                    <th>Formación Profesional</th>
                                    <th>País</th>
                                    <th>Universidad</th>
                                    <th>Especialidad</th>
                                    <th>F. Inicio</th>
                                    <th>F. Final</th>
                                    <th>Grado Obtenido</th>
                                    <th>Documento</th>
                                    <th>Observación</th>
                                    <th style="width: 80px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody id="formacionBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pestaña 4to: FAMILIARES -->
        <div class="tab-pane fade" id="cuarto" role="tabpanel">
            <div class="card mb-4">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-users me-2"></i>FAMILIARES</h6>
                    <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalFamiliar">
                        <i class="fas fa-plus me-1"></i>AGREGAR FAMILIAR
                    </button>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0" id="tablaFamiliares">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Apellidos y Nombres</th>
                                    <th>Parentesco</th>
                                    <th>F. Nacimiento</th>
                                    <th>Est. Civil</th>
                                    <th>Nivel Estudios</th>
                                    <th>Ocupación</th>
                                    <th>Depende</th>
                                    <th style="width: 100px;">Opciones</th>
                                </tr>
                            </thead>
                            <tbody id="familiaresBody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Formación Profesional -->
<div class="modal fade" id="modalFormacion" tabindex="-1" aria-labelledby="modalFormacionLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalFormacionLabel">Agregar Formación Profesional</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Formación Profesional</label>
                        <select class="form-select" id="tipoFormacion">
                            <option value="">Seleccionar</option>
                            <option value="PROFESIONAL">Profesional</option>
                            <option value="TECNICO">Técnico</option>
                            <option value="TECNOLOGO">Tecnólogo</option>
                            <option value="BACHILLER">Bachiller</option>
                            <option value="POSTGRADO">Postgrado</option>
                            <option value="TECNICA">Técnico Superior</option>
                            <option value="CURSO">Curso</option>
                            <option value="DIPLOMADO">Diplomado</option>
                            <option value="MAESTRIA">Maestría</option>
                            <option value="DOCTORADO">Doctorado</option>
                            <option value="OTRO">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">País</label>
                        <select class="form-select" id="paisFormacion">
                            <option value="">Seleccionar</option>
                            <option value="PERU">Perú</option>
                            <option value="COLOMBIA">Colombia</option>
                            <option value="CHILE">Chile</option>
                            <option value="ARGENTINA">Argentina</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Universidad</label>
                        <input type="text" class="form-control" id="universidad">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Especialidad</label>
                        <input type="text" class="form-control" id="especialidad">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control" id="fechaInicioFormacion">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha Final</label>
                        <input type="date" class="form-control" id="fechaFinalFormacion">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Grado Obtenido</label>
                        <input type="text" class="form-control" id="gradoObtenido">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Documento Sustentatorio</label>
                        <input type="file" class="form-control" id="documentoFormacion" accept=".pdf">
                        <small class="text-muted">Solo archivos PDF (1 archivo)</small>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Observación</label>
                        <textarea class="form-control" id="observacionFormacion" rows="2"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCELAR</button>
                <button type="button" class="btn btn-primary" id="guardarFormacion">GUARDAR</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Domicilio -->
<div class="modal fade" id="modalDomicilio" tabindex="-1" aria-labelledby="modalDomicilioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalDomicilioLabel">Agregar Domicilio</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">País</label>
                        <select class="form-select" id="paisDomicilio">
                            <option value="">Seleccionar</option>
                            <option value="PERU">Perú</option>
                            <option value="OTRO">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4 div-departamento-dom">
                        <label class="form-label">Departamento</label>
                        <select class="form-select" id="departamentoDomicilio">
                            <option value="">Seleccionar</option>
                        </select>
                    </div>
                    <div class="col-md-4 div-provincia-dom">
                        <label class="form-label">Provincia</label>
                        <select class="form-select" id="provinciaDomicilio">
                            <option value="">Seleccionar</option>
                        </select>
                    </div>
                    <div class="col-md-4 div-distrito-dom">
                        <label class="form-label">Distrito</label>
                        <select class="form-select" id="distritoDomicilio">
                            <option value="">Seleccionar</option>
                        </select>
                    </div>
                    <div class="col-md-8 div-dir-extranjera-dom" style="display: none;">
                        <label class="form-label">Dirección Extranjera</label>
                        <input type="text" class="form-control" id="direccionExtranjeraDomicilio">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tipo de Vía</label>
                        <select class="form-select" id="tipoVia">
                            <option value="">Seleccionar</option>
                            <option value="AV">Avenida</option>
                            <option value="C">Calle</option>
                            <option value="J">Jirón</option>
                            <option value="PS">Pasaje</option>
                            <option value="OT">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nombre de la Vía</label>
                        <input type="text" class="form-control" id="nombreVia">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tipo</label>
                        <select class="form-select" id="tipoInmueble">
                            <option value="">-</option>
                            <option value="C">Casa</option>
                            <option value="D">Departamento</option>
                            <option value="P">Piso</option>
                            <option value="O">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nº Inmueble</label>
                        <input type="text" class="form-control" id="numeroInmueble">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCELAR</button>
                <button type="button" class="btn btn-success" id="guardarDomicilio">GUARDAR</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Familiar -->
<div class="modal fade" id="modalFamiliar" tabindex="-1" aria-labelledby="modalFamiliarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modalFamiliarLabel">Agregar Familiar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Apellidos y Nombres</label>
                        <input type="text" class="form-control" id="nombreFamiliar">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Parentesco</label>
                        <select class="form-select" id="parentesco">
                            <option value="">Seleccionar</option>
                            <option value="PADRE">Padre</option>
                            <option value="MADRE">Madre</option>
                            <option value="CONYUGE">Cónyuge</option>
                            <option value="HIJO">Hijo(a)</option>
                            <option value="HERMANO">Hermano(a)</option>
                            <option value="OTRO">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Fecha Nacimiento</label>
                        <input type="date" class="form-control" id="fechaNacFamiliar">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Est. Civil</label>
                        <select class="form-select" id="estadoCivilFamiliar">
                            <option value="">Seleccionar</option>
                            <option value="S">Soltero(a)</option>
                            <option value="C">Casado(a)</option>
                            <option value="D">Divorciado(a)</option>
                            <option value="V">Viudo(a)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Nivel Estudios</label>
                        <select class="form-select" id="nivelEstudios">
                            <option value="">Seleccionar</option>
                            <option value="PRIMARIA">Primaria</option>
                            <option value="SECUNDARIA">Secundaria</option>
                            <option value="TECNICO">Técnico</option>
                            <option value="UNIVERSITARIO">Universitario</option>
                            <option value="POSGRADO">Posgrado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Ocupación</label>
                        <select class="form-select" id="ocupacion">
                            <option value="">Seleccionar</option>
                            <option value="DOCENTE">Docente</option>
                            <option value="ESTUDIANTE">Estudiante</option>
                            <option value="EMPLEADO">Empleado</option>
                            <option value="INDEPENDIENTE">Independiente</option>
                            <option value="HOGAR">Hogar</option>
                            <option value="OTRO">Otro</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">¿Depende económicamente?</label>
                        <div class="d-flex gap-3 mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="depende" id="dependeSi" value="S">
                                <label class="form-check-label" for="dependeSi">Sí</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="depende" id="dependeNo" value="N" checked>
                                <label class="form-check-label" for="dependeNo">No</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCELAR</button>
                <button type="button" class="btn btn-warning" id="guardarFamiliar">GUARDAR</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle Familiar -->
<div class="modal fade" id="modalDetalleFamiliar" tabindex="-1" aria-labelledby="modalDetalleFamiliarLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="modalDetalleFamiliarLabel">Detalle del Familiar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-sm mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 40%;">ID</th>
                            <td id="detFamiliaId">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Apellidos y Nombres</th>
                            <td id="detFamiliaNombre">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Parentesco</th>
                            <td id="detFamiliaParentesco">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Fecha de Nacimiento</th>
                            <td id="detFamiliaFechaNac">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Estado Civil</th>
                            <td id="detFamiliaEstCivil">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nivel de Estudios</th>
                            <td id="detFamiliaNivelEst">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Ocupación</th>
                            <td id="detFamiliaOcupacion">-</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Depende Económicamente</th>
                            <td id="detFamiliaDepende">-</td>
                        </tr>
                    </tbody>
                </table>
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
    const ubigeo = {
        'LIMA': {
            departamentos: ['LIMA', 'CAJATAMBO', 'HUARAL', 'HUAROCHIRI', 'KAÑARIS', 'OYÓN', 'YAUYOS'],
            provincias: {
                'LIMA': ['LIMA', 'ANCON', 'ATE', 'BARRANCO', 'BREÑA', 'CARABAYLLO', 'CHACLACAYO', 'CHORRILLOS', 'CIENEGUILLA', 'COMAS', 'EL AGUSTINO', 'INDEPENDENCIA', 'JESUS MARIA', 'JOCKEY PLAZA', 'JSAN ISIDRO', 'JSAN MARTIN DE PORRES', 'SAN MIGUEL', 'SANTA MARIA DEL MAR', 'SANTA ROSA', 'SANTIAGO DE SURCO', 'SURQUILLO', 'VILLA EL SALVADOR', 'VILLA MARIA DEL TRIUNFO'],
                'CAJATAMBO': ['CAJATAMBO', 'COPA', 'GORGOR', 'HUANCAPON', 'MANAS'],
                'HUARAL': ['HUARAL', 'APANCALLA', 'CALADO', 'CARAMPOMA', 'CHICLA', 'CUENCA', 'HUACHUPA', 'HUARICHI', 'HUAYLLAY', 'NINACACA', 'PALLANCUPA', 'QUICLLO', 'SAN CRISTOBAL DE RAJAN', 'SAN PEDRO DE CHANCAY', 'SANTA CRUZ DE ANDAMARCA', 'SUMBILCA', 'VEINTISIETE DE NOVIEMBRE']
            },
            distritos: {
                'LIMA': ['ANCON', 'ATE', 'BARRANCO', 'BREÑA', 'CARABAYLLO', 'CHACLACAYO', 'CHORRILLOS', 'CIENEGUILLA', 'COMAS', 'EL AGUSTINO', 'INDEPENDENCIA', 'JESUS MARIA', 'JSAN ISIDRO', 'JSAN MARTIN DE PORRES', 'SAN MIGUEL', 'SANTA MARIA DEL MAR', 'SANTA ROSA', 'SANTIAGO DE SURCO', 'SURQUILLO', 'VILLA EL SALVADOR', 'VILLA MARIA DEL TRIUNFO']
            }
        },
        'ANCASH': {
            departamentos: ['ANCASH'],
            provincias: {
                'ANCASH': ['HUARAZ', 'AIJA', 'ANTONIO RAYMONDI', 'ASUNCION', 'BOLOGNESI', 'CARHUAZ', 'CARLOS FERMIN FITZCARRALD', 'CASMA', 'CORONGO', 'HUARI', 'HUARMEY', 'HUAYLA', 'OCROS', 'PALLASCA', 'POMABAMBA', 'RECUAY', 'SANTA', 'SIHUAS', 'YUNGAY'],
                'HUARI': ['HUARI', 'CAJAY', 'CHAVIN DE HUANTAR', 'HUACACHI', 'HUACCHIS', 'HUACHIS', 'HUANTAR', 'MASIN', 'PAJAN', 'POMABAMBA', 'QUEROPALCA', 'RONDOS', 'SAN PEDRO DE CHANA', 'UCO']
            },
            distritos: {
                'HUARAZ': ['HUARAZ', 'COCHABAMBA', 'COLCABAMBA', 'JESUS', 'JOSE MANUEL QUIROZ', 'LA LIBERTAD', 'OLAN', 'PIRA', 'SAN FRANCISCO DE SIRA', 'SAN RAFAEL', 'SANTA ROSA', 'SANTOS']
            }
        }
    };

    let contadorDomicilio = 0;
    let contadorFamiliar = 0;
    let contadorFormacion = 0;
    let datosFamiliares = [];

    $(document).ready(function() {
        cargarInformacion();

        $('#fotoDocenteBox').on('click', function() {
            $('#fotoDocenteInput').trigger('click');
        });

        $('#fotoDocenteInput').on('change', function() {
            const file = this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                $('#fotoDocenteImg').attr('src', e.target.result).show();
                $('#fotoDocentePlaceholder').hide();
                try {
                    localStorage.setItem('fotoDocente', e.target.result);
                } catch (err) {
                    console.warn('No se pudo guardar la foto en localStorage:', err);
                }
                alertify.success('Foto del docente actualizada');
            };
            reader.readAsDataURL(file);
            this.value = '';
        });

        $('input[name="tieneVehiculo"]').on('change', function() {
            if ($(this).val() === 'S') {
                $('.div-vehiculo').show();
            } else {
                $('.div-vehiculo').hide();
            }
        });

        $('#paisNacimiento').on('change', function() {
            const pais = $(this).val();
            if (pais === 'PERU') {
                $('.div-departamento, .div-provincia, .div-distrito').show();
                $('.div-direccion-extranjera').hide();
                cargarDepartamentos('departamentoNacimiento', pais);
            } else {
                $('.div-departamento, .div-provincia, .div-distrito').hide();
                $('.div-direccion-extranjera').show();
            }
        });

        $('#departamentoNacimiento').on('change', function() {
            cargarProvincias('provinciaNacimiento', $(this).val());
        });

        $('#provinciaNacimiento').on('change', function() {
            cargarDistritos('distritoNacimiento', $(this).val());
        });

        $('#paisDomicilio').on('change', function() {
            const pais = $(this).val();
            if (pais === 'PERU') {
                $('.div-departamento-dom, .div-provincia-dom, .div-distrito-dom').show();
                $('.div-dir-extranjera-dom').hide();
                cargarDepartamentos('departamentoDomicilio', pais);
            } else {
                $('.div-departamento-dom, .div-provincia-dom, .div-distrito-dom').hide();
                $('.div-dir-extranjera-dom').show();
            }
        });

        $('#departamentoDomicilio').on('change', function() {
            cargarProvincias('provinciaDomicilio', $(this).val());
        });

        $('#provinciaDomicilio').on('change', function() {
            cargarDistritos('distritoDomicilio', $(this).val());
        });

        $('#btnActualizar').on('click', function() {
            const payload = {
                sexo: $('#sexo').val(),
                fechaNacimiento: $('#fechaNacimiento').val(),
                dni: $('#dni').val(),
                telefonoFijo: $('#telefonoFijo').val(),
                celular: $('#celular').val(),
                ruc: $('#ruc').val(),
                libMilitar: $('#libMilitar').val(),
                brevete: $('#brevete').val(),
                categoria: $('#categoria').val(),
                tieneVehiculo: $('input[name="tieneVehiculo"]:checked').val() || 'N',
                vehiculo: {
                    modelo: $('#vehiculoModelo').val(),
                    placa: $('#vehiculoPlaca').val(),
                    anio: $('#vehiculoAnio').val(),
                    color: $('#vehiculoColor').val()
                },
                estadoCivil: $('#estadoCivil').val(),
                fechaMatrimonio: $('#fechaMatrimonio').val(),
                grupoSanguineo: $('#grupoSanguineo').val(),
                email: $('#email').val(),
                lugarNacimiento: {
                    pais: $('#paisNacimiento').val(),
                    departamento: $('#departamentoNacimiento').val(),
                    provincia: $('#provinciaNacimiento').val(),
                    distrito: $('#distritoNacimiento').val(),
                    direccionExtranjera: $('#direccionExtranjeraNacimiento').val()
                }
            };

            fetch('{{ route('informacion.datos.update') }}', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify(payload)
            })
            .then(async function(response) {
                const data = await response.json();
                if (response.status === 422) {
                    const mensajes = Object.values(data.errors || {}).flat();
                    mensajes.forEach(function(msg) { alertify.error(msg); });
                    return;
                }
                if (!response.ok) {
                    alertify.error('Error al actualizar datos: ' + (data.message || 'Error desconocido'));
                    return;
                }
                alertify.success(data.message || 'Datos actualizados correctamente');
                cargarInformacion();
            })
            .catch(function(error) {
                alertify.error('Error de red: ' + error.message);
            });
        });

        $('#guardarDomicilio').on('click', function() {
            const payload = {
                pais: $('#paisDomicilio').val(),
                dirExtranjera: $('#direccionExtranjeraDomicilio').val(),
                departamento: $('#departamentoDomicilio').val(),
                provincia: $('#provinciaDomicilio').val(),
                distrito: $('#distritoDomicilio').val(),
                tipoVia: $('#tipoVia').val(),
                nombreVia: $('#nombreVia').val(),
                tipo: $('#tipoInmueble').val(),
                numeroInmueble: $('#numeroInmueble').val()
            };

            fetch('{{ route('informacion.domicilio.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify(payload)
            })
            .then(async function(response) {
                const data = await response.json();
                if (response.status === 422) {
                    const mensajes = Object.values(data.errors || {}).flat();
                    mensajes.forEach(function(msg) { alertify.error(msg); });
                    return;
                }
                if (!response.ok) {
                    alertify.error('Error al guardar el domicilio: ' + (data.message || 'Error desconocido'));
                    return;
                }
                bootstrap.Modal.getInstance(document.getElementById('modalDomicilio')).hide();
                $('#modalDomicilio input, #modalDomicilio select').val('');
                alertify.success('Domicilio agregado correctamente');
                cargarInformacion();
            })
            .catch(function(error) {
                alertify.error('Error de red: ' + error.message);
            });
        });

        $('#guardarFormacion').on('click', function() {
            const payload = {
                tipo: $('#tipoFormacion').val(),
                pais: $('#paisFormacion').val(),
                universidad: $('#universidad').val(),
                especialidad: $('#especialidad').val(),
                fechaInicio: $('#fechaInicioFormacion').val(),
                fechaFinal: $('#fechaFinalFormacion').val(),
                grado: $('#gradoObtenido').val(),
                documento: $('#documentoFormacion')[0].files[0] ? $('#documentoFormacion')[0].files[0].name : '',
                observacion: $('#observacionFormacion').val()
            };

            fetch('{{ route('informacion.formacion.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify(payload)
            })
            .then(async function(response) {
                const data = await response.json();
                if (response.status === 422) {
                    const mensajes = Object.values(data.errors || {}).flat();
                    mensajes.forEach(function(msg) { alertify.error(msg); });
                    return;
                }
                if (!response.ok) {
                    alertify.error('Error al guardar la formación: ' + (data.message || 'Error desconocido'));
                    return;
                }
                bootstrap.Modal.getInstance(document.getElementById('modalFormacion')).hide();
                $('#modalFormacion input, #modalFormacion select, #modalFormacion textarea').val('');
                alertify.success('Formación agregada correctamente');
                cargarInformacion();
            })
            .catch(function(error) {
                alertify.error('Error de red: ' + error.message);
            });
        });

        $('#guardarFamiliar').on('click', function() {
            const payload = {
                nombre: $('#nombreFamiliar').val(),
                parentesco: $('#parentesco').val(),
                fechaNacimiento: $('#fechaNacFamiliar').val(),
                estadoCivil: $('#estadoCivilFamiliar').val(),
                nivelEstudios: $('#nivelEstudios').val(),
                ocupacion: $('#ocupacion').val(),
                depende: $('input[name="depende"]:checked').val() || ''
            };

            fetch('{{ route('informacion.familiar.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                body: JSON.stringify(payload)
            })
            .then(async function(response) {
                const data = await response.json();

                if (response.status === 422) {
                    const errores = data.errors || {};
                    const mensajes = Object.values(errores).flat();
                    mensajes.forEach(function(msg) {
                        alertify.error(msg);
                    });
                    if (mensajes.length === 0) {
                        alertify.error('No se pudo validar el familiar.');
                    }
                    return;
                }

                if (!response.ok) {
                    alertify.error('Error al guardar el familiar: ' + (data.message || 'Error desconocido'));
                    return;
                }

                bootstrap.Modal.getInstance(document.getElementById('modalFamiliar')).hide();
                $('#modalFamiliar input, #modalFamiliar select').val('');
                alertify.success('Familiar agregado correctamente');
                cargarInformacion();
            })
            .catch(function(error) {
                alertify.error('Error de red: ' + error.message);
            });
        });

        $(document).on('click', '.btn-eliminar-domicilio', function() {
            const fila = $(this).closest('tr');
            const id = fila.data('id');
            confirmarAccion(
                'Eliminar domicilio',
                '¿Deseas eliminar este domicilio? Esta acción no se puede deshacer.',
                function() {
                    eliminarRegistro('{{ route('informacion.domicilio.destroy', '_ID_') }}', id, fila, 'Domicilio eliminado correctamente');
                },
                function() {
                    alertify.error('Acción cancelada');
                }
            );
        });

        $(document).on('click', '.btn-eliminar-formacion', function() {
            const fila = $(this).closest('tr');
            const id = fila.data('id');
            confirmarAccion(
                'Eliminar formación',
                '¿Deseas eliminar esta formación profesional? Esta acción no se puede deshacer.',
                function() {
                    eliminarRegistro('{{ route('informacion.formacion.destroy', '_ID_') }}', id, fila, 'Formación eliminada correctamente');
                },
                function() {
                    alertify.error('Acción cancelada');
                }
            );
        });

        $(document).on('click', '.btn-eliminar-familiar', function() {
            const fila = $(this).closest('tr');
            const id = fila.data('id');
            confirmarAccion(
                'Eliminar familiar',
                '¿Deseas eliminar este familiar? Esta acción no se puede deshacer.',
                function() {
                    eliminarRegistro('{{ route('informacion.familiar.destroy', '_ID_') }}', id, fila, 'Familiar eliminado correctamente');
                },
                function() {
                    alertify.error('Acción cancelada');
                }
            );
        });

        function eliminarRegistro(urlBase, id, fila, mensajeExito) {
            if (!id) {
                fila.remove();
                alertify.success(mensajeExito);
                return;
            }
            fetch(urlBase.replace('_ID_', id), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            })
            .then(async function(response) {
                const data = await response.json();
                if (!response.ok) {
                    alertify.error('Error al eliminar: ' + (data.message || 'Error desconocido'));
                    return;
                }
                fila.remove();
                alertify.success(mensajeExito);
            })
            .catch(function(error) {
                alertify.error('Error de red: ' + error.message);
            });
        }

        $(document).on('click', '.btn-ver-familiar', function() {
            const id = parseInt($(this).data('id'));
            const familiar = datosFamiliares.find(function(f) {
                return f.id === id;
            });
            if (familiar) {
                abrirDetalleFamiliar(familiar);
            } else {
                alertify.warning('No se encontró el familiar con id ' + id);
            }
        });
    });

    function cargarInformacion() {
        const fotoGuardada = localStorage.getItem('fotoDocente');
        if (fotoGuardada) {
            $('#fotoDocenteImg').attr('src', fotoGuardada).show();
            $('#fotoDocentePlaceholder').hide();
        }
        fetch('{{ route('informacion.api') }}')
            .then(function(response) {
                if (!response.ok) {
                    throw new Error('Error HTTP ' + response.status + ': ' + response.statusText);
                }
                return response.json();
            })
            .then(function(data) {
                datosFamiliares = data.familiares || [];
                renderizarEncabezado(data.datosPersonales || {});
                renderizarDatosPersonales(data.datosPersonales || {});
                renderizarDomicilio(data.domicilios || []);
                renderizarFormacion(data.formacion || []);
                renderizarFamiliares(datosFamiliares);
            })
            .catch(function(error) {
                console.error('Error al cargar informacion.json:', error);
                alertify.error('Error al cargar datos: ' + error.message);
            });
    }

    function renderizarEncabezado(dp) {
        if (!dp) return;
        $('#docenteNombre').text(dp.nombre || '-');
        $('#docenteDni').text(dp.dni || '-');
    }

    function renderizarDatosPersonales(dp) {
        if (!dp || Object.keys(dp).length === 0) return;

        $('#sexo').val(dp.sexo || '');
        $('#fechaNacimiento').val(dp.fechaNacimiento || '');
        $('#dni').val(dp.dni || '');
        $('#telefonoFijo').val(dp.telefonoFijo || '');
        $('#celular').val(dp.celular || '');
        $('#ruc').val(dp.ruc || '');
        $('#libMilitar').val(dp.libMilitar || '');
        $('#brevete').val(dp.brevete || '');
        $('#categoria').val(dp.categoria || '');
        $('#estadoCivil').val(dp.estadoCivil || '');
        $('#fechaMatrimonio').val(dp.fechaMatrimonio || '');
        $('#grupoSanguineo').val(dp.grupoSanguineo || '');
        $('#email').val(dp.email || '');

        if (dp.tieneVehiculo === 'S') {
            $('input[name="tieneVehiculo"][value="S"]').prop('checked', true).trigger('change');
            if (dp.vehiculo) {
                $('#vehiculoModelo').val(dp.vehiculo.modelo || '');
                $('#vehiculoPlaca').val(dp.vehiculo.placa || '');
                $('#vehiculoAnio').val(dp.vehiculo.anio || '');
                $('#vehiculoColor').val(dp.vehiculo.color || '');
            }
        }

        if (dp.lugarNacimiento) {
            var ln = dp.lugarNacimiento;
            $('#paisNacimiento').val(ln.pais || '').trigger('change');

            setTimeout(function() {
                $('#departamentoNacimiento').val(ln.departamento || '').trigger('change');

                setTimeout(function() {
                    $('#provinciaNacimiento').val(ln.provincia || '').trigger('change');

                    setTimeout(function() {
                        $('#distritoNacimiento').val(ln.distrito || '').trigger('change');
                    }, 100);
                }, 100);
            }, 100);
        }
    }

    function renderizarDomicilio(domicilios) {
        var tbody = $('#domicilioBody');
        tbody.empty();

        if (!domicilios || domicilios.length === 0) {
            tbody.html(
                '<tr><td colspan="11" class="text-center text-muted py-3">' +
                '<i class="fas fa-home fa-2x mb-2 d-block"></i>' +
                'No hay registros de domicilio.' +
                '</td></tr>'
            );
            return;
        }

        domicilios.forEach(function(d) {
            var row = '<tr data-id="' + d.id + '">' +
                '<td class="text-center">' + d.orden + '</td>' +
                '<td>' + d.pais + '</td>' +
                '<td>' + d.dirExtranjera + '</td>' +
                '<td>' + d.departamento + '</td>' +
                '<td>' + d.provincia + '</td>' +
                '<td>' + d.distrito + '</td>' +
                '<td>' + d.tipoVia + '</td>' +
                '<td>' + d.nombreVia + '</td>' +
                '<td>' + d.tipo + '</td>' +
                '<td>' + d.numeroInmueble + '</td>' +
                '<td><button class="btn btn-danger btn-sm btn-eliminar-domicilio"><i class="fas fa-trash"></i></button></td>' +
                '</tr>';
            tbody.append(row);
        });

        contadorDomicilio = domicilios.reduce(function(max, d) {
            return d.orden > max ? d.orden : max;
        }, 0);
    }

    const TIPOS_FORMACION = {
        'PROFESIONAL': 'Profesional', 'TECNICO': 'Técnico', 'TECNOLOGO': 'Tecnólogo',
        'BACHILLER': 'Bachiller', 'POSTGRADO': 'Postgrado', 'TECNICA': 'Técnico Superior',
        'CURSO': 'Curso', 'DIPLOMADO': 'Diplomado', 'MAESTRIA': 'Maestría',
        'DOCTORADO': 'Doctorado', 'OTRO': 'Otro'
    };

    function renderizarFormacion(formacion) {
        var tbody = $('#formacionBody');
        tbody.empty();

        if (!formacion || formacion.length === 0) {
            tbody.html(
                '<tr><td colspan="11" class="text-center text-muted py-3">' +
                '<i class="fas fa-graduation-cap fa-2x mb-2 d-block"></i>' +
                'No hay formacion profesional registrada.' +
                '</td></tr>'
            );
            return;
        }

        formacion.forEach(function(f) {
            var row = '<tr data-id="' + f.id + '">' +
                '<td class="text-center">' + f.id + '</td>' +
                '<td>' + (TIPOS_FORMACION[f.tipo] || f.tipo) + '</td>' +
                '<td>' + f.pais + '</td>' +
                '<td>' + f.universidad + '</td>' +
                '<td>' + f.especialidad + '</td>' +
                '<td>' + f.fechaInicio + '</td>' +
                '<td>' + f.fechaFinal + '</td>' +
                '<td>' + f.grado + '</td>' +
                '<td>' + f.documento + '</td>' +
                '<td>' + f.observacion + '</td>' +
                '<td><button class="btn btn-danger btn-sm btn-eliminar-formacion"><i class="fas fa-trash"></i></button></td>' +
                '</tr>';
            tbody.append(row);
        });

        contadorFormacion = formacion.reduce(function(max, f) {
            return f.id > max ? f.id : max;
        }, 0);
    }

    function renderizarFamiliares(familiares) {
        var tbody = $('#familiaresBody');
        tbody.empty();

        if (!familiares || familiares.length === 0) {
            tbody.html(
                '<tr><td colspan="9" class="text-center text-muted py-3">' +
                '<i class="fas fa-users fa-2x mb-2 d-block"></i>' +
                'No hay familiares registrados.' +
                '</td></tr>'
            );
            return;
        }

        familiares.forEach(function(f) {
            var depende = f.depende === 'S' ? 'Si' : 'No';
            var row = '<tr data-id="' + f.id + '">' +
                '<td class="text-center">' + f.id + '</td>' +
                '<td>' + f.nombre + '</td>' +
                '<td>' + f.parentesco + '</td>' +
                '<td>' + f.fechaNacimiento + '</td>' +
                '<td>' + f.estadoCivil + '</td>' +
                '<td>' + f.nivelEstudios + '</td>' +
                '<td>' + f.ocupacion + '</td>' +
                '<td class="text-center">' + depende + '</td>' +
                '<td class="text-center">' +
                    '<button class="btn btn-primary btn-sm btn-ver-familiar me-1" data-id="' + f.id + '" title="Ver detalle">' +
                        '<i class="fas fa-eye"></i>' +
                    '</button>' +
                    '<button class="btn btn-danger btn-sm btn-eliminar-familiar"><i class="fas fa-trash"></i></button>' +
                '</td>' +
                '</tr>';
            tbody.append(row);
        });

        contadorFamiliar = familiares.reduce(function(max, f) {
            return f.id > max ? f.id : max;
        }, 0);
    }

    function abrirDetalleFamiliar(familiar) {
        $('#detFamiliaId').text(familiar.id);
        $('#detFamiliaNombre').text(familiar.nombre);
        $('#detFamiliaParentesco').text(familiar.parentesco);
        $('#detFamiliaFechaNac').text(familiar.fechaNacimiento);
        $('#detFamiliaEstCivil').text(familiar.estadoCivil);
        $('#detFamiliaNivelEst').text(familiar.nivelEstudios);
        $('#detFamiliaOcupacion').text(familiar.ocupacion);
        $('#detFamiliaDepende').text(familiar.depende === 'S' ? 'Sí' : 'No');

        const modal = new bootstrap.Modal(document.getElementById('modalDetalleFamiliar'));
        modal.show();
    }

    function cargarDepartamentos(selectId, pais) {
        var select = $('#' + selectId);
        select.empty().append('<option value="">Seleccionar</option>');
        if (ubigeo[pais]) {
            ubigeo[pais].departamentos.forEach(function(depto) {
                select.append('<option value="' + depto + '">' + depto + '</option>');
            });
        }
    }

    function cargarProvincias(selectId, depto) {
        var select = $('#' + selectId);
        select.empty().append('<option value="">Seleccionar</option>');
        Object.keys(ubigeo).forEach(function(pais) {
            if (ubigeo[pais].provincias[depto]) {
                ubigeo[pais].provincias[depto].forEach(function(prov) {
                    select.append('<option value="' + prov + '">' + prov + '</option>');
                });
            }
        });
    }

    function cargarDistritos(selectId, prov) {
        var select = $('#' + selectId);
        select.empty().append('<option value="">Seleccionar</option>');
        Object.keys(ubigeo).forEach(function(pais) {
            if (ubigeo[pais].distritos[prov]) {
                ubigeo[pais].distritos[prov].forEach(function(dist) {
                    select.append('<option value="' + dist + '">' + dist + '</option>');
                });
            }
        });
    }
</script>
@endpush
