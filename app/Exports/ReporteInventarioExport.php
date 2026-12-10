<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ReporteInventarioExport implements FromCollection, WithHeadings, WithStyles
{
    private array $reporte;

    public function __construct(array $reporte)
    {
        $this->reporte = $reporte;
    }

    public function collection(): \Illuminate\Support\Collection
    {
        $rows = collect();

        foreach ($this->reporte['ingredientes'] as $ing) {
            $rows->push([
                $ing->nombre,
                $ing->unidad_medida,
                number_format($ing->stock_actual, 3),
                number_format($ing->stock_minimo, 3),
                number_format($ing->precio_unitario, 2),
                number_format($ing->stock_actual * $ing->precio_unitario, 2),
                $ing->estaBajoStock() ? 'BAJO STOCK' : 'OK',
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Ingrediente', 'Unidad', 'Stock Actual', 'Stock Minimo', 'Precio Unit.', 'Valor Total', 'Estado'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}