<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReporteProductosExport implements FromCollection, WithHeadings, WithStyles
{
    private array $reporte;

    public function __construct(array $reporte)
    {
        $this->reporte = $reporte;
    }

    public function collection(): \Illuminate\Support\Collection
    {
        $rows = collect();

        foreach ($this->reporte['productos'] as $item) {
            $rows->push([
                $item['producto']->nombre ?? 'Producto',
                $item['producto']->categoria->nombre ?? '-',
                $item['cantidad_vendida'],
                $item['numero_pedidos'],
                number_format($item['ventas_totales'], 2),
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Producto', 'Categoria', 'Cantidad Vendida', 'Numero Pedidos', 'Ventas Totales (Bs.)'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}