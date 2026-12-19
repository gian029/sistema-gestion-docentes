<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acta de Asistencia - {{ $curso['codigo'] }} {{ $curso['seccion'] }}</title>
    <style>
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 10px; color: #333; }
        .institucion { text-align: center; margin-bottom: 2px; }
        .institucion .nombre { font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .institucion .dependencia { font-size: 9.5px; color: #555; }
        .titulo {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            padding: 6px 0;
            margin: 8px 0;
        }
        table { width: 100%; border-collapse: collapse; }
        .datos td { border: 1px solid #bbb; padding: 4px 5px; font-size: 9.5px; vertical-align: top; }
        .datos .etiqueta { background: #f0f0f0; font-weight: bold; width: 95px; }
        .alumnos { margin-top: 10px; }
        .alumnos th, .alumnos td { border: 1px solid #999; padding: 4px 5px; font-size: 9px; }
        .alumnos th { background: #e8e8e8; font-weight: bold; text-align: center; }
        .alumnos td.n { width: 25px; text-align: center; }
        .alumnos td.cod { width: 65px; text-align: center; }
        .alumnos td.estado { width: 40px; text-align: center; font-weight: bold; }
        .alumnos td.firma { width: 130px; }
        .alumnos tr:nth-child(even) td { background: #fafafa; }
        .firmas { margin-top: 10px; width: 100%; }
        .firmas td { width: 50%; text-align: center; vertical-align: top; }
        .linea-firma { border-top: 1px solid #333; margin: 0 8px 3px; padding-top: 3px; font-size: 9px; }
        .obs { margin-top: 8px; font-size: 8.5px; color: #555; border-top: 1px solid #ddd; padding-top: 5px; }
        .footer { position: fixed; bottom: 0; width: 100%; border-top: 1px solid #ddd; padding-top: 5px; font-size: 8px; color: #888; }
        .footer .num { float: right; }
    </style>
</head>
<body>
    <div class="institucion">
        <div class="nombre">{{ $institucion }}</div>
        <div class="dependencia">{{ $facultad }} — {{ $departamento }}</div>
    </div>

    <div class="titulo">Acta de Asistencia de Alumnos</div>

    <table class="datos">
        <tr>
            <td class="etiqueta">Curso</td>
            <td>{{ $curso['codigo'] }} - {{ $curso['nombre'] }}</td>
            <td class="etiqueta">Sección</td>
            <td>{{ $curso['seccion'] }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Aula</td>
            <td>{{ $curso['aula'] }}</td>
            <td class="etiqueta">Tipo</td>
            <td>{{ $curso['tipo'] }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Semestre</td>
            <td>{{ $curso['semestre'] }}</td>
            <td class="etiqueta">Modalidad</td>
            <td>{{ $sesion['modalidad'] }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Docente</td>
            <td>{{ $docente }}</td>
            <td class="etiqueta">Hora</td>
            <td>{{ $curso['hora'] }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Fecha</td>
            <td colspan="3">{{ $sesion['fechaTexto'] ?? $sesion['fecha'] }} — Sesión N° {{ $sesion['numero'] }}</td>
        </tr>
        <tr>
            <td class="etiqueta">Tema</td>
            <td colspan="3">{{ $tema }}</td>
        </tr>
    </table>

    <table class="alumnos">
        <thead>
            <tr>
                <th>N°</th>
                <th>CÓDIGO</th>
                <th>APELLIDOS Y NOMBRES</th>
                <th>P/F</th>
                <th>FIRMA</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($alumnos as $i => $alumno)
                <tr>
                    <td class="n">{{ $i + 1 }}</td>
                    <td class="cod">{{ $alumno['cod'] }}</td>
                    <td>{{ $alumno['nombres'] }}</td>
                    <td class="estado">{{ $alumno['estado'] }}</td>
                    <td class="firma"></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center;">No hay alumnos matriculados en esta sección.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="obs">
        <strong>Leyenda:</strong> P = Presente &nbsp;|&nbsp; F = Falta.
        El docente declara que la asistencia registrada corresponde a la sesión de clase indicada.<br>
        El sistema conserva el estado actual por alumno, no un histórico por sesión; en sesiones pasadas, P/F puede no representar el estado original.
    </div>

    <table class="firmas">
        <tr>
            <td>
                <div style="height: 40px;"></div>
                <div class="linea-firma">Firma del Docente</div>
            </td>
            <td>
                <div style="height: 40px;"></div>
                <div class="linea-firma">Firma del Director de Departamento</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        Generado por <strong>Sistema Académico</strong> — Entrenamiento Docente ·
        {{ now()->timezone('America/Lima')->format('d/m/Y H:i') }}
        <span class="num">Página <script type="text/php">if (isset($pdf)) { echo $pdf->get_page_info(true)['page_num'] . ' de ' . $pdf->get_page_info(true)['total_pages']; }</script></span>
    </div>
</body>
</html>