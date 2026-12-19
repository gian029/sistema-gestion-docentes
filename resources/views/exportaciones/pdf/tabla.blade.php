<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $titulo }}</title>
    <style>
        * { font-family: Helvetica, Arial, sans-serif; }
        body { font-size: 11px; color: #333; }
        .header { border-bottom: 3px solid #0d6efd; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { font-size: 18px; margin: 0; color: #0d6efd; }
        .header p { margin: 2px 0 0; color: #666; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { border: 1px solid #ccc; padding: 5px 6px; text-align: left; word-break: break-word; }
        th { background: #0d6efd; color: #fff; font-weight: bold; font-size: 9.5px; }
        tr:nth-child(even) td { background: #f4f6fb; }
        .footer { position: fixed; bottom: 0; width: 100%; border-top: 1px solid #ddd; padding-top: 6px; font-size: 9px; color: #888; }
        .footer .num { float: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $titulo }}</h1>
        <p>{{ $subtitulo }}</p>
    </div>

    <table>
        <thead>
            <tr>
                @foreach ($cabeceras as $col)
                    <th scope="col">{{ $col }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($filas as $fila)
                <tr>
                    @foreach ($fila as $celda)
                        <td>{{ $celda }}</td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($cabeceras) }}">Sin registros para exportar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Generado por <strong>Sistema Académico</strong> — Entrenamiento Docente ·
        {{ now()->timezone('America/Lima')->format('d/m/Y H:i') }}
        <span class="num">Página <script type="text/php">if (isset($pdf)) { echo $pdf->get_page_info(true)['page_num'] . ' de ' . $pdf->get_page_info(true)['total_pages']; }</script></span>
    </div>
</body>
</html>
