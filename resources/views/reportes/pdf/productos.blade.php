<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Productos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #333; padding: 15px; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #333; padding-bottom: 8px; }
        .header h1 { font-size: 16px; margin-bottom: 3px; }
        .header p { font-size: 9px; color: #666; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f0f0; border-bottom: 1px solid #ccc; padding: 3px 5px; text-align: left; font-size: 8px; text-transform: uppercase; }
        td { padding: 3px 5px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .footer { margin-top: 15px; text-align: center; font-size: 8px; color: #aaa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Productos Mas Vendidos</h1>
        <p>Restaurante CamTorSoft | {{ $reporte['fecha_inicio'] ?? 'Todos' }} a {{ $reporte['fecha_fin'] ?? 'Todos' }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Producto</th>
                <th>Cantidad Vendida</th>
                <th>Num. Pedidos</th>
                <th class="text-right">Ventas Totales</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reporte['productos'] as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item['producto']->nombre ?? 'Producto' }}</td>
                    <td>{{ $item['cantidad_vendida'] }}</td>
                    <td>{{ $item['numero_pedidos'] }}</td>
                    <td class="text-right">Bs. {{ number_format($item['ventas_totales'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} | Sistema de Restaurante CamTorSoft
    </div>
</body>
</html>