<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Información Docente - {{ $nombre }}</title>
    <style>
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 9px; color: #333; }
        .header { border-bottom: 3px solid #0d6efd; padding-bottom: 8px; margin-bottom: 12px; }
        .header h1 { font-size: 17px; margin: 0; color: #0d6efd; }
        .header p { margin: 3px 0 0; color: #555; font-size: 10px; }
        h2 { font-size: 11px; color: #0d6efd; border-bottom: 1px solid #b8c7d9; padding-bottom: 4px; margin: 12px 0 5px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-bottom: 8px; }
        thead { display: table-header-group; }
        th, td { border: 1px solid #c8c8c8; padding: 4px 5px; text-align: left; vertical-align: top; overflow-wrap: break-word; }
        th { background: #e8eef8; font-weight: bold; }
        tbody tr:nth-child(even) td { background: #f7f8fa; }
        .campo { width: 22%; font-weight: bold; background: #f3f5f8; }
        .sin-registros { text-align: center; color: #666; }
        .nota { font-size: 8px; color: #666; margin-top: 3px; }
        .footer { position: fixed; bottom: 0; width: 100%; border-top: 1px solid #ddd; padding-top: 5px; font-size: 8px; color: #888; }
        .footer .num { float: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Información Docente</h1>
        <p>{{ $nombre }} · Generado {{ now()->timezone('America/Lima')->format('d/m/Y H:i') }}</p>
    </div>

    <section>
        <h2>Datos personales</h2>
        <table>
            <thead>
                <tr><th scope="col" class="campo">Dato</th><th scope="col">Información</th></tr>
            </thead>
            <tbody>
                @forelse ($personales as [$campo, $valor])
                    <tr><th scope="row" class="campo">{{ $campo }}</th><td>{{ $valor }}</td></tr>
                @empty
                    <tr><td colspan="2" class="sin-registros">No hay datos personales registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2>Domicilios</h2>
        <table>
            <thead>
                <tr>
                    <th scope="col">Orden</th><th scope="col">País</th><th scope="col">Dirección extranjera</th>
                    <th scope="col">Departamento</th><th scope="col">Provincia</th><th scope="col">Distrito</th>
                    <th scope="col">Tipo vía</th><th scope="col">Nombre vía</th><th scope="col">Tipo</th><th scope="col">Número</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($domicilios as $fila)
                    <tr>@foreach ($fila as $celda)<td>{{ $celda }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="10" class="sin-registros">No hay domicilios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2>Familiares</h2>
        <table>
            <thead>
                <tr>
                    <th scope="col">Nombre</th><th scope="col">Parentesco</th><th scope="col">Fecha de nacimiento</th>
                    <th scope="col">Estado civil</th><th scope="col">Nivel de estudios</th><th scope="col">Ocupación</th><th scope="col">Depende</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($familiares as $fila)
                    <tr>@foreach ($fila as $celda)<td>{{ $celda }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="7" class="sin-registros">No hay familiares registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section>
        <h2>Formación profesional</h2>
        <table>
            <thead>
                <tr>
                    <th scope="col">Tipo</th><th scope="col">País</th><th scope="col">Universidad</th>
                    <th scope="col">Especialidad</th><th scope="col">Inicio</th><th scope="col">Fin</th>
                    <th scope="col">Grado</th><th scope="col">Documento</th><th scope="col">Observación</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($formaciones as $fila)
                    <tr>@foreach ($fila as $celda)<td>{{ $celda }}</td>@endforeach</tr>
                @empty
                    <tr><td colspan="9" class="sin-registros">No hay formación registrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <div class="footer">
        Sistema de Entrenamiento — Información del docente
        <span class="num">Página <script type="text/php">if (isset($pdf)) { echo $pdf->get_page_info(true)['page_num'] . ' de ' . $pdf->get_page_info(true)['total_pages']; }</script></span>
    </div>
</body>
</html>
