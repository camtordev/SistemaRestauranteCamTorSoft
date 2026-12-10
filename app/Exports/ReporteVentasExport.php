<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReporteVentasExport implements FromCollection, WithHeadings, WithStyles
{
    private array $reporte;

    public function __construct(array $reporte)
    {
        $this->reporte = $reporte;
    }

    public function collection(): \Illuminate\Support\Collection
    {
        $rows = collect();

        foreach ($this->reporte['facturas'] as $factura) {
            $rows->push([
                $factura->numero_factura,
                $factura->fecha->format('d/m/Y H:i'),
                $factura->pedido->mesa->numero ?? '-',
                $factura->pedido->user->name ?? '-',
                $factura->metodo_pago,
                number_format($factura->subtotal, 2),
                number_format($factura->impuesto, 2),
                number_format($factura->total, 2),
            ]);
        }

        $rows->push(['', '', '', '', '', '', '', '']);
        $rows->push(['TOTAL', '', '', '', '', number_format($this->reporte['total_subtotal'], 2), number_format($this->reporte['total_impuesto'], 2), number_format($this->reporte['total_ventas'], 2)]);

        return $rows;
    }

    public function headings(): array
    {
        return ['Factura', 'Fecha', 'Mesa', 'Mozo', 'Metodo Pago', 'Subtotal (Bs.)', 'IVA (Bs.)', 'Total (Bs.)'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}