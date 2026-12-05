@extends('layouts.app')

@section('title', 'Nuevo mensaje')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="fas fa-pen me-2 text-primary"></i>Nuevo mensaje</h4>
    <a href="{{ route('mensajes.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver a la bandeja
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div class="fw-semibold mb-1">
                            <i class="fas fa-exclamation-circle me-1"></i>Revisa el formulario:
                        </div>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('mensajes.store') }}" enctype="multipart/form-data" id="formMensaje" novalidate>
                    @csrf

                    <div class="mb-3 position-relative">
                        <label for="buscadorDestinatarios" class="form-label">Para <span class="text-danger">*</span></label>
                        <input type="search"
                               class="form-control @error('destinatarios') is-invalid @enderror"
                               id="buscadorDestinatarios"
                               autocomplete="off"
                               placeholder="Busca por nombre, correo o código"
                               data-seleccionados="{{ base64_encode(json_encode($seleccionados ?? [])) }}">
                        <div class="form-text">Escribe para buscar cuentas activas. Puedes seleccionar varios destinatarios.</div>
                        <div class="list-group position-absolute w-100 shadow-sm d-none mensaje-destinatarios-resultados" id="resultadosDestinatarios"></div>
                        <div class="d-flex flex-wrap gap-2 mt-2" id="destinatariosSeleccionados"></div>
                        <div id="destinatariosOcultos"></div>
                        @error('destinatarios')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @foreach ($errors->get('destinatarios.*') as $erroresDestinatario)
                            @foreach ($erroresDestinatario as $errorDestinatario)
                                <div class="invalid-feedback d-block">{{ $errorDestinatario }}</div>
                            @endforeach
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <label for="asunto" class="form-label">Asunto <span class="text-muted small">(opcional)</span></label>
                        <input type="text"
                               class="form-control @error('asunto') is-invalid @enderror"
                               id="asunto"
                               name="asunto"
                               value="{{ old('asunto') }}"
                               maxlength="{{ \App\Models\Mensaje::ASUNTO_MAXIMO }}">
                        @error('asunto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Máximo {{ \App\Models\Mensaje::ASUNTO_MAXIMO }} caracteres.</div>
                    </div>

                    <div class="mb-3">
                        <label for="cuerpo" class="form-label">Mensaje <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('cuerpo') is-invalid @enderror"
                                  id="cuerpo"
                                  name="cuerpo"
                                  rows="8"
                                  maxlength="{{ \App\Models\Mensaje::CUERPO_MAXIMO }}"
                                  required>{{ old('cuerpo') }}</textarea>
                        @error('cuerpo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Máximo {{ \App\Models\Mensaje::CUERPO_MAXIMO }} caracteres.</div>
                    </div>

                    <div class="mb-3">
                        <label for="adjuntos" class="form-label">Adjuntos</label>
                        <input type="file"
                               class="form-control @error('adjuntos') is-invalid @enderror @error('adjuntos.*') is-invalid @enderror"
                               id="adjuntos"
                               name="adjuntos[]"
                               accept=".{{ implode(',.', \App\Models\Mensaje::EXTENSIONES) }}"
                               multiple>
                        @error('adjuntos')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        @foreach ($errors->get('adjuntos.*') as $erroresArchivo)
                            @foreach ($erroresArchivo as $errorArchivo)
                                <div class="invalid-feedback d-block">{{ $errorArchivo }}</div>
                            @endforeach
                        @endforeach
                        <div class="form-text">
                            Hasta {{ \App\Models\Mensaje::ADJUNTOS_MAXIMOS }} imágenes {{ \App\Models\Mensaje::extensionesLegibles() }}.
                            Máximo {{ \App\Models\Mensaje::PESO_ARCHIVO_KB / 1024 }} MB por archivo y
                            {{ \App\Models\Mensaje::PESO_TOTAL_MB }} MB en total.
                        </div>
                        <div class="alert alert-danger d-none mt-2 mb-0" id="errorAdjuntos" role="alert"></div>
                        <ul class="list-unstyled small text-muted mt-2 mb-0" id="listaAdjuntos"></ul>
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <a href="{{ route('mensajes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>Enviar mensaje
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const formulario = document.getElementById('formMensaje');
    const buscador = document.getElementById('buscadorDestinatarios');
    const resultados = document.getElementById('resultadosDestinatarios');
    const seleccionados = document.getElementById('destinatariosSeleccionados');
    const ocultos = document.getElementById('destinatariosOcultos');
    const entrada = document.getElementById('adjuntos');
    const cajaError = document.getElementById('errorAdjuntos');
    const lista = document.getElementById('listaAdjuntos');

    if (!formulario || !buscador || !resultados || !seleccionados || !ocultos || !entrada || !cajaError || !lista) {
        return;
    }

    const elegidos = new Map();
    let temporizadorBusqueda;

    function escaparHtml(valor) {
        return String(valor ?? '').replace(/[&<>'"]/g, function (caracter) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                "'": '&#039;',
                '"': '&quot;'
            }[caracter];
        });
    }

    try {
        const iniciales = JSON.parse(atob(buscador.dataset.seleccionados || 'W10='));
        iniciales.forEach(function (cuenta) { elegidos.set(cuenta.codigo, cuenta); });
        pintarSeleccionados();
    } catch (error) {
        console.error('No se pudieron cargar los destinatarios anteriores.', error);
    }

    function avatar(cuenta) {
        if (cuenta.foto) {
            return '<img src="' + escaparHtml(cuenta.foto) + '" alt="" class="mensaje-avatar mensaje-avatar-foto">';
        }

        const iniciales = cuenta.nombre.split(/\s+/).slice(0, 2).map(function (parte) {
            return parte.charAt(0);
        }).join('').toUpperCase();

        return '<span class="mensaje-avatar">' + escaparHtml(iniciales) + '</span>';
    }

    function pintarSeleccionados() {
        seleccionados.innerHTML = '';
        ocultos.innerHTML = '';

        elegidos.forEach(function (cuenta) {
            const etiqueta = document.createElement('span');
            etiqueta.className = 'badge rounded-pill bg-light text-dark border d-inline-flex align-items-center gap-1 p-2';
            etiqueta.innerHTML = avatar(cuenta) + '<span>' + escaparHtml(cuenta.nombre) + '</span>';

            const quitar = document.createElement('button');
            quitar.type = 'button';
            quitar.className = 'btn-close ms-1';
            quitar.setAttribute('aria-label', 'Quitar ' + cuenta.nombre);
            quitar.addEventListener('click', function () {
                elegidos.delete(cuenta.codigo);
                pintarSeleccionados();
            });
            etiqueta.appendChild(quitar);
            seleccionados.appendChild(etiqueta);

            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'destinatarios[]';
            input.value = cuenta.codigo;
            ocultos.appendChild(input);
        });
    }

    function buscarDestinatarios() {
        const termino = buscador.value.trim();
        resultados.innerHTML = '';
        resultados.classList.add('d-none');

        if (termino === '') {
            return;
        }

        fetch('{{ route('mensajes.destinatarios.buscar') }}?q=' + encodeURIComponent(termino), {
            headers: { 'Accept': 'application/json' }
        })
            .then(function (respuesta) { return respuesta.json(); })
            .then(function (respuesta) {
                resultados.innerHTML = '';
                respuesta.data.forEach(function (cuenta) {
                    if (elegidos.has(cuenta.codigo)) {
                        return;
                    }

                    const opcion = document.createElement('button');
                    opcion.type = 'button';
                    opcion.className = 'list-group-item list-group-item-action d-flex align-items-center gap-2';
                    opcion.innerHTML = avatar(cuenta) + '<span class="flex-grow-1 text-start"><strong>' + escaparHtml(cuenta.nombre) + '</strong><small class="d-block text-muted">' + escaparHtml(cuenta.email || cuenta.codigo) + '</small></span><small class="text-muted">' + escaparHtml(cuenta.rol) + '</small>';
                    opcion.addEventListener('click', function () {
                        elegidos.set(cuenta.codigo, cuenta);
                        pintarSeleccionados();
                        buscador.value = '';
                        resultados.classList.add('d-none');
                    });
                    resultados.appendChild(opcion);
                });

                if (respuesta.ocultos > 0) {
                    const aviso = document.createElement('div');
                    aviso.className = 'list-group-item small text-muted';
                    aviso.textContent = respuesta.ocultos + ' destinatarios no se muestran. Busca por nombre para encontrar una cuenta específica.';
                    resultados.appendChild(aviso);
                }

                resultados.classList.toggle('d-none', resultados.children.length === 0);
            });
    }

    buscador.addEventListener('input', function () {
        clearTimeout(temporizadorBusqueda);
        temporizadorBusqueda = setTimeout(buscarDestinatarios, 250);
    });

    document.addEventListener('click', function (evento) {
        if (!resultados.contains(evento.target) && evento.target !== buscador) {
            resultados.classList.add('d-none');
        }
    });

    formulario.addEventListener('submit', function (evento) {
        if (elegidos.size === 0) {
            evento.preventDefault();
            buscador.classList.add('is-invalid');
            buscador.focus();
        }
    });

    const MAX_ARCHIVOS = {{ \App\Models\Mensaje::ADJUNTOS_MAXIMOS }};
    const MAX_ARCHIVO = {{ \App\Models\Mensaje::PESO_ARCHIVO_KB }} * 1024;
    const MAX_TOTAL = {{ \App\Models\Mensaje::PESO_TOTAL_MB }} * 1024 * 1024;
    const MAX_ARCHIVO_MB = {{ \App\Models\Mensaje::PESO_ARCHIVO_KB / 1024 }};
    const MAX_TOTAL_MB = {{ \App\Models\Mensaje::PESO_TOTAL_MB }};
    const EXTENSIONES = @json(\App\Models\Mensaje::EXTENSIONES);
    const EXTENSIONES_TEXTO = @json(\App\Models\Mensaje::extensionesLegibles());
    const PATRON_IMAGEN = new RegExp('\\.(' + EXTENSIONES.map(function (extension) {
        return extension === 'jpeg' ? 'jpe?g' : extension;
    }).join('|') + ')$', 'i');

    function formatoPeso(bytes) {
        if (bytes >= 1024 * 1024) {
            return (bytes / (1024 * 1024)).toFixed(1).replace('.', ',') + ' MB';
        }

        return Math.ceil(bytes / 1024) + ' KB';
    }

    function revisarAdjuntos() {
        const archivos = Array.from(entrada.files || []);
        const errores = [];
        let total = 0;

        if (archivos.length > MAX_ARCHIVOS) {
            errores.push('Puedes adjuntar como máximo ' + MAX_ARCHIVOS + ' archivos.');
        }

        archivos.forEach(function (archivo) {
            total += archivo.size;

            if (archivo.size > MAX_ARCHIVO) {
                errores.push('"' + archivo.name + '" supera los ' + MAX_ARCHIVO_MB + ' MB.');
            }

            if (!PATRON_IMAGEN.test(archivo.name)) {
                errores.push('"' + archivo.name + '" no es ' + EXTENSIONES_TEXTO + '.');
            }
        });

        if (total > MAX_TOTAL) {
            errores.push('Los archivos superan los ' + MAX_TOTAL_MB + ' MB en total.');
        }

        cajaError.innerHTML = '';
        cajaError.classList.toggle('d-none', errores.length === 0);

        if (errores.length > 0) {
            const titulo = document.createElement('div');
            titulo.className = 'fw-semibold mb-1';
            titulo.textContent = 'Revisa los adjuntos:';
            cajaError.appendChild(titulo);

            const ul = document.createElement('ul');
            ul.className = 'mb-0 ps-3';

            errores.forEach(function (texto) {
                const li = document.createElement('li');
                li.textContent = texto;
                ul.appendChild(li);
            });

            cajaError.appendChild(ul);
        }

        lista.innerHTML = '';

        archivos.forEach(function (archivo) {
            const li = document.createElement('li');
            li.textContent = archivo.name + ' (' + formatoPeso(archivo.size) + ')';
            lista.appendChild(li);
        });

        return errores.length === 0;
    }

    entrada.addEventListener('change', revisarAdjuntos);

    formulario.addEventListener('submit', function (evento) {
        if (!revisarAdjuntos()) {
            evento.preventDefault();
            cajaError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
});
</script>
@endsection
