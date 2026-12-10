<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Ventas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 11px; color: #333; padding: 15px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { font-size: 18px; margin-bottom: 3px; }
        .header p { font-size: 9px; color: #666; }
        .summary { margin-bottom: 15px; }
        .summary-grid { display: table; width: 100%; }
        .summary-cell { display: table-cell; padding: 5px; border: 1px solid #ddd; text-align: center; }
        .summary-cell .label { font-size: 9px; color: #888; text-transform: uppercase; }
        .summary-cell .value { font-size: 14px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #f0f0f0; border-bottom: 1px solid #ccc; padding: 4px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { padding: 3px 6px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .total-row { font-weight: bold; background: #f9f9f9; }
        .footer { margin-top: 20px; text-align: center; font-size: 8px; color: #aaa; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Ventas</h1>
        <p>Restaurante CamTorSoft | {{ $reporte['fecha_inicio'] ?? 'Inicio' }} a {{ $reporte['fecha_fin'] ?? 'Fin' }}</p>
    </div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-cell">
                <div class="label">Total Ventas</div>
                <div class="value">Bs. {{ number_format($reporte['total_ventas'], 2) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Subtotal</div>
                <div class="value">Bs. {{ number_format($reporte['total_subtotal'], 2) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">IVA (13%)</div>
                <div class="value">Bs. {{ number_format($reporte['total_impuesto'], 2) }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Facturas</div>
                <div class="value">{{ $reporte['numero_facturas'] }}</div>
            </div>
            <div class="summary-cell">
                <div class="label">Promedio</div>
                <div class="value">Bs. {{ $reporte['numero_facturas'] > 0 ? number_format($reporte['total_ventas'] / $reporte['numero_facturas'], 2) : '0.00' }}</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Factura</th>
                <th>Fecha</th>
                <th>Mesa</th>
                <th>Mozo</th>
                <th>Metodo</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">IVA</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reporte['facturas'] as $factura)
                <tr>
                    <td>{{ $factura->numero_factura }}</td>
                    <td>{{ $factura->fecha->format('d/m/Y H:i') }}</td>
                    <td>Mesa {{ $factura->pedido->mesa->numero ?? '-' }}</td>
                    <td>{{ $factura->pedido->user->name ?? '-' }}</td>
                    <td>{{ ucfirst($factura->metodo_pago) }}</td>
                    <td class="text-right">Bs. {{ number_format($factura->subtotal, 2) }}</td>
                    <td class="text-right">Bs. {{ number_format($factura->impuesto, 2) }}</td>
                    <td class="text-right">Bs. {{ number_format($factura->total, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="5"></td>
                <td class="text-right">Bs. {{ number_format($reporte['total_subtotal'], 2) }}</td>
                <td class="text-right">Bs. {{ number_format($reporte['total_impuesto'], 2) }}</td>
                <td class="text-right">Bs. {{ number_format($reporte['total_ventas'], 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Generado el {{ now()->format('d/m/Y H:i') }} | Sistema de Restaurante CamTorSoft
    </div>
</body>
</html>