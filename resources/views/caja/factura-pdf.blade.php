<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Factura {{ $factura->numero_factura }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 15px; }
        .header h1 { font-size: 22px; margin-bottom: 5px; }
        .header p { font-size: 10px; color: #666; }
        .info-grid { width: 100%; margin-bottom: 20px; }
        .info-grid td { vertical-align: top; padding: 5px; }
        .info-grid .label { font-weight: bold; color: #666; font-size: 10px; }
        .factura-title { font-size: 16px; font-weight: bold; text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #f0f0f0; border-bottom: 1px solid #ccc; padding: 6px 8px; text-align: left; font-size: 10px; text-transform: uppercase; }
        td { padding: 5px 8px; border-bottom: 1px solid #eee; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .totals { margin-top: 10px; }
        .totals tr td { border: none; padding: 3px 8px; }
        .totals .grand-total { font-size: 14px; font-weight: bold; color: #1a1a1a; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #888; border-top: 1px solid #ddd; padding-top: 10px; }
        .anulada { color: #cc0000; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Restaurante CamTorSoft</h1>
        <p>Av. Principal #123, Ciudad</p>
        <p>RIF: J-12345678-9 | Telf: 0212-1234567</p>
    </div>

    <table class="info-grid">
        <tr>
            <td style="width: 50%;">
                <div class="label">FACTURA</div>
                <div class="factura-title">{{ $factura->numero_factura }}</div>
            </td>
            <td style="width: 50%; text-align: right;">
                <div><span class="label">Fecha:</span> {{ $factura->fecha->format('d/m/Y H:i') }}</div>
                <div><span class="label">Pedido:</span> #{{ $factura->pedido_id }}</div>
                <div><span class="label">Mesa:</span> {{ $factura->pedido->mesa->numero ?? '-' }}</div>
                <div><span class="label">Mozo:</span> {{ $factura->pedido->user->name ?? '-' }}</div>
            </td>
        </tr>
    </table>

    @if($factura->estado === 'anulada')
        <div class="anulada" style="text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 15px; text-transform: uppercase;">
            ANULADA
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Producto</th>
                <th style="width: 10%;" class="text-center">Cant.</th>
                <th style="width: 20%;" class="text-right">Precio Unit.</th>
                <th style="width: 20%;" class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($factura->pedido->detalles as $detalle)
                <tr>
                    <td>
                        {{ $detalle->producto->nombre ?? 'Producto' }}
                        @if($detalle->observaciones)
                            <br><span style="color: #888; font-size: 10px;">Nota: {{ $detalle->observaciones }}</span>
                        @endif
                    </td>
                    <td class="text-center">{{ $detalle->cantidad }}</td>
                    <td class="text-right">Bs. {{ number_format($detalle->precio_unit, 2) }}</td>
                    <td class="text-right">Bs. {{ number_format($detalle->cantidad * $detalle->precio_unit, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr>
            <td style="width: 70%;" class="text-right">Subtotal:</td>
            <td class="text-right">Bs. {{ number_format($factura->subtotal, 2) }}</td>
        </tr>
        <tr>
            <td class="text-right">IVA (13%):</td>
            <td class="text-right">Bs. {{ number_format($factura->impuesto, 2) }}</td>
        </tr>
        <tr>
            <td class="text-right grand-total">TOTAL (Bs.):</td>
            <td class="text-right grand-total">Bs. {{ number_format($factura->total, 2) }}</td>
        </tr>
    </table>

    <div style="margin-top: 15px; font-size: 11px;">
        <strong>Metodo de pago:</strong> {{ ucfirst($factura->metodo_pago) }}
    </div>

    @if($factura->observaciones)
        <div style="margin-top: 8px; font-size: 11px; color: #666;">
            <strong>Observaciones:</strong> {{ $factura->observaciones }}
        </div>
    @endif

    <div class="footer">
        Gracias por su visita | Sistema de Restaurante CamTorSoft
    </div>

</body>
</html>