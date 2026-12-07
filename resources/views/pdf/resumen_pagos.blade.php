<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #222; }
        .header { background-color: #1f4e78; color: white; padding: 12px; text-align: center; }
        .resumen { margin: 12px 0; padding: 8px; background: #f3f4f6; border: 1px solid #ccc; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background-color: #2f5597; color: white; padding: 6px; border: 1px solid #888; }
        td { padding: 5px; border: 1px solid #888; text-align: center; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SISTEMA PAGOS - REPORTE DE {{ strtoupper($categoria) }}</h2>
        <p>Período: {{ $mes ?? 'Todos los meses' }} / {{ $anio ?? '2007 - 2035' }}</p>
    </div>

    <div class="resumen">
        <strong>Total Pagado:</strong> $ {{ number_format($totalPagado, 0, ',', '.') }}   |  
        <strong>Total Pendiente:</strong> $ {{ number_format($totalPendiente, 0, ',', '.') }}   |  
        <strong>Fecha Emisión:</strong> {{ now()->format('d-m-Y H:i') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>{{ $categoria === 'Credito Hipotecario' ? 'N° Dividendo' : 'Servicio' }}</th>
                <th>Fec. Vencimiento</th>
                <th>Fec. Actual</th>
                <th>Mes</th>
                <th>Año</th>
                <th>Monto ($)</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($registros as $reg)
            <tr>
                <td>{{ $categoria === 'Credito Hipotecario' ? $reg->numero_dividendo : $reg->servicio }}</td>
                <td>{{ $reg->fecha_vencimiento->format('d-m-Y') }}</td>
                <td>{{ $reg->fecha_actual ? $reg->fecha_actual->format('d-m-Y') : '-' }}</td>
                <td>{{ $reg->mes_pago }}</td>
                <td>{{ $reg->anio_pago }}</td>
                <td class="right">$ {{ number_format($reg->monto_pagado, 0, ',', '.') }}</td>
                <td>{{ $reg->estado }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>