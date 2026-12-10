<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Inventario</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 10px; color: #333; padding: 15px; }
        .header { text-align: center; margin-bottom: 15px; border-bottom: 2px solid #333; padding-bottom: 8px; }
        .header h1 { font-size: 16px; margin-bottom: 3px; }
        .header p { font-size: 9px; color: #666; }
        .summary { margin-bottom: 15px; }
        .summary-grid { display: table; width: 100%; }
        .summary-cell { display: table-cell; padding: 5px; border: 1px solid #ddd; text-align: center; }
        .summary-cell .label { font-size: 8px; color: #888; text-transform: uppercase; }
        .summary-cell .value { font-size: 13px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f0f0f0; border-bottom: 1px solid #ccc; padding: 3px 5px; text-align: left; font-size: 8px; text-transform: uppercase; }
        td { padding: 3px 5px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .bajo-stock { background: #fee2e2; }
        .sin-stock { background: #fef2f2; }
        .footer { margin-top: 15px; text-align: center; font-size: 8px; color: #aaa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Inventario</h1>
        <p>Restaurante CamTorSoft | {{ date('d/m/Y') }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-cell">
                <div class="label">Total Ingredientes</div>
                <div class="value">{{ $reporte['total_ingredientes'] }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Valor Total</div>
                <div class="value">Bs. {{ number_format($reporte['valor_total_inventario'], 2) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Bajo Stock</div>
                <div class="value">{{ $reporte['bajo_stock']->count() }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Sin Stock</div>
                <div class="value">{{ $reporte['sin_stock']->count() }}</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Ingrediente</th>
                <th>Unidad</th>
                <th class="text-right">Stock Actual</th>
                <th class="text-right">Stock Min.</th>
                <th class="text-right">Precio Unit.</th>
                <th class="text-right">Valor Total</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reporte['ingredientes'] as $ing)
                <tr class="{{ $ing->stock_actual == 0 ? 'sin-stock' : ($ing->estaBajoStock() ? 'bajo-stock' : '') }}">
                    <td>{{ $ing->nombre }}</td>
                    <td>{{ $ing->unidad_medida }}</td>
                    <td class="text-right">{{ number_format($ing->stock_actual, 3) }}</td>
                    <td class="text-right">{{ number_format($ing->stock_minimo, 3) }}</td>
                    <td class="text-right">Bs. {{ number_format($ing->precio_unitario, 2) }}</td>
                    <td class="text-right">Bs. {{ number_format($ing->stock_actual * $ing->precio_unitario, 2) }}</td>
                    <td>{{ $ing->stock_actual == 0 ? 'SIN STOCK' : ($ing->estaBajoStock() ? 'BAJO STOCK' : 'OK') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} | Sistema de Restaurante CamTorSoft
    </div>
</body>
</html>